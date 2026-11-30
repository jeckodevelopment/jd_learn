<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Table;

use Joomla\CMS\Factory;
use Joomla\CMS\Table\Table;
use Joomla\CMS\Tag\TaggableTableInterface;
use Joomla\CMS\Tag\TaggableTableTrait;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

final class PathwayTable extends Table implements TaggableTableInterface
{
    use PathwayTableAssetMethods {
        assetName as protected _getAssetName;
        assetTitle as protected _getAssetTitle;
        assetParentId as protected _getAssetParentId;
    }

    use TaggableTableTrait;

    public $typeAlias = 'com_jlms.pathway';

    public function getTypeAlias(): string
    {
        return $this->typeAlias;
    }

    private int $preparedAsset = 0;

    public function __construct(DatabaseInterface $db)
    {
        parent::__construct('#__jlms_pathways', 'id', $db);
        $this->setColumnAlias('published', 'state');
    }

    public function usePreparedAsset(int $assetId): void
    {
        $this->preparedAsset = $assetId;
    }

    public function check(): bool
    {
        $this->title = trim((string) $this->title);
        $this->alias = \Joomla\CMS\Application\ApplicationHelper::stringURLSafe((string) ($this->alias ?: $this
            ->title));
        $this->description = (string) ($this->description ?? '');
        $this->language = (string) ($this->language ?? '*');
        $this->params_json = (string) ($this->params_json ?: '{}');

        if (
            $this->title === '' || mb_strlen($this->title) > 255 || preg_match('//u', $this->title) !== 1
            || $this->alias === '' || strlen($this->alias) > 180 || strlen($this->description) > 65535
            || preg_match('//u', $this->description) !== 1 || !in_array((int) $this->state, [-2, 0, 1, 2], true)
        ) {
            $this->setError('COM_JLMS_PATHWAY_INVALID');
            return false;
        }

        $db = $this->getDatabase();
        $categoryId = (int) $this->catid;
        $category = $db->createQuery()->select('cat.id')->from('#__categories AS cat')
            ->where("cat.extension='com_jlms.pathway' AND cat.published <> -2")
            ->where('cat.id = :category')
            ->where('NOT EXISTS (SELECT 1 FROM #__categories AS ancestor'
                . ' WHERE ancestor.lft <= cat.lft AND ancestor.rgt >= cat.rgt AND ancestor.published = -2)')
            ->bind(':category', $categoryId, ParameterType::INTEGER);
        if (!$db->setQuery($category)->loadResult()) {
            $this->setError('COM_JLMS_PATHWAY_INVALID');
            return false;
        }

        $accessId = (int) $this->access;
        $access = $db->createQuery()->select('id')->from('#__viewlevels')
            ->where('id = :access')->bind(':access', $accessId, ParameterType::INTEGER);
        if (!$db->setQuery($access)->loadResult()) {
            $this->setError('COM_JLMS_INVALID_ACCESS');
            return false;
        }

        if ($this->language !== '*') {
            $languageCode = $this->language;
            $language = $db->createQuery()->select('lang_id')->from('#__languages')
                ->where('lang_code = :language')->bind(':language', $languageCode);
            if (!$db->setQuery($language)->loadResult()) {
                $this->setError('COM_JLMS_PATHWAY_INVALID');
                return false;
            }
        }

        return parent::check();
    }

    /**
     * Reparent the existing ACL asset inside the model's authoring transaction.
     * Native Nested::store uses table locks which implicitly commit on MySQL.
     * Preserve the asset ID, rules and descendants, and move its nested-set
     * interval without leaving the transaction or replacing the asset.
     */
    public function moveCategoryAsset(int $targetAssetId): void
    {
        $db = $this->getDatabase();
        $assetId = (int) $this->asset_id;
        $query = $db->createQuery()->select('id, name, parent_id, lft, rgt, level')
            ->from('#__assets')->where('id IN (:asset, :target)')
            ->bind(':asset', $assetId, ParameterType::INTEGER)
            ->bind(':target', $targetAssetId, ParameterType::INTEGER);
        $query->setQuery((string) $query . ' FOR UPDATE');
        $rows = $db->setQuery($query)->loadObjectList('id');
        $source = $rows[$assetId] ?? null;
        $target = $rows[$targetAssetId] ?? null;
        if (
            !$source || !$target || $source->name !== $this->_getAssetName()
            || $target->name !== 'com_jlms.pathway.category.' . (int) $this->catid
        ) {
            throw new \RuntimeException('COM_JLMS_SAVE_FAILED');
        }
        if ((int) $source->parent_id === $targetAssetId) {
            return;
        }

        $left = (int) $source->lft;
        $right = (int) $source->rgt;
        $destination = (int) $target->rgt;
        if ($left < 1 || $right <= $left || ($destination >= $left && $destination <= $right)) {
            throw new \RuntimeException('COM_JLMS_SAVE_FAILED');
        }
        $width = $right - $left + 1;
        $movingRight = $destination > $right;
        $newLeft = $movingRight ? $destination - $width : $destination;
        $delta = $newLeft - $left;
        $shift = $movingRight ? -$width : $width;
        $shiftLeft = $movingRight ? $right + 1 : $destination;
        $shiftRight = $movingRight ? $destination - 1 : $left - 1;
        $rangeStart = min($left, $destination);
        $rangeEnd = max($right, $destination - 1);
        $levelDelta = (int) $target->level + 1 - (int) $source->level;

        // Update depth while the original subtree coordinates still exist.
        $query = $db->createQuery()->update('#__assets')
            ->set('level = level + :levelDelta')
            ->where('lft >= :left')->where('rgt <= :right')
            ->bind(':levelDelta', $levelDelta, ParameterType::INTEGER)
            ->bind(':left', $left, ParameterType::INTEGER)
            ->bind(':right', $right, ParameterType::INTEGER);
        $db->setQuery($query)->execute();

        // Each coordinate is transformed independently. The intervening
        // interval closes the old gap and opens the new one in the same move.
        foreach (['lft', 'rgt'] as $coordinate) {
            $column = $db->quoteName($coordinate);
            $query = $db->createQuery()->update('#__assets')
                ->set($column . ' = CASE WHEN ' . $column . ' BETWEEN :sourceLeft AND :sourceRight'
                    . ' THEN ' . $column . ' + :delta WHEN ' . $column . ' BETWEEN :shiftLeft AND :shiftRight'
                    . ' THEN ' . $column . ' + :shift ELSE ' . $column . ' END')
                ->where($column . ' BETWEEN :rangeStart AND :rangeEnd')
                ->bind(':sourceLeft', $left, ParameterType::INTEGER)
                ->bind(':sourceRight', $right, ParameterType::INTEGER)
                ->bind(':delta', $delta, ParameterType::INTEGER)
                ->bind(':shiftLeft', $shiftLeft, ParameterType::INTEGER)
                ->bind(':shiftRight', $shiftRight, ParameterType::INTEGER)
                ->bind(':shift', $shift, ParameterType::INTEGER)
                ->bind(':rangeStart', $rangeStart, ParameterType::INTEGER)
                ->bind(':rangeEnd', $rangeEnd, ParameterType::INTEGER);
            $db->setQuery($query)->execute();
        }
        $assetParentUpdate = (object) ['id' => $assetId, 'parent_id' => $targetAssetId];
        $db->updateObject('#__assets', $assetParentUpdate, 'id');
    }

    public function store($updateNulls = true)
    {
        $asset = new \Joomla\CMS\Table\Asset($this->getDatabase());
        $stable = $this->id && $asset->loadByName($this->_getAssetName())
            && (int) $asset->id === (int) $this->asset_id
            && (int) $asset->parent_id === (int) $this->_getAssetParentId()
            && $this->_rules === null;
        $prepared = !$this->id && $this->preparedAsset > 0 && $asset->load($this->preparedAsset)
            && str_starts_with((string) $asset->name, 'com_jlms.pathway.tmp.')
            && (int) $asset->parent_id === (int) $this->_getAssetParentId();
        if ($this->preparedAsset && !$prepared) {
            throw new \DomainException('COM_JLMS_SAVE_FAILED');
        }
        if ($prepared) {
            $this->asset_id = $this->preparedAsset;
        }

        $now = Factory::getDate()->toSql();
        $actor = (int) Factory::getApplication()->getIdentity()->id;
        if (!$this->id) {
            $this->revision = 1;
            $this->created_at = $now;
            $this->created_by = $actor;
        } else {
            $this->revision = (int) $this->revision + 1;
        }
        $this->modified_at = $now;
        $this->modified_by = $actor;

        $tracking = $this->_trackAssets;
        if ($stable || $prepared) {
            $this->_trackAssets = false;
            $assetTitleUpdate = (object) [
                'id' => (int) $asset->id,
                'title' => \Joomla\String\StringHelper::substr((string) $this->title, 0, 100),
            ];
            $this->getDatabase()->updateObject('#__assets', $assetTitleUpdate, 'id');
        }
        try {
            $success = parent::store($updateNulls);
            if ($success && $prepared) {
                $assetNameUpdate = (object) [
                    'id' => $this->preparedAsset,
                    'name' => $this->_getAssetName(),
                ];
                $this->getDatabase()->updateObject('#__assets', $assetNameUpdate, 'id');
            }
            return $success;
        } finally {
            $this->_trackAssets = $tracking;
        }
    }
}
