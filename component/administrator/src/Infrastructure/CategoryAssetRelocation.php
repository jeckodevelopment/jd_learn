<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/** Move an existing native ACL subtree within the caller's authoring transaction. */
final class CategoryAssetRelocation
{
    public static function move(
        DatabaseInterface $db,
        int $assetId,
        string $sourceName,
        int $targetAssetId,
        string $targetName
    ): void {
        $query = $db->createQuery()->select('id, name, parent_id, lft, rgt, level')
            ->from('#__assets')->where('id IN (:asset, :target)')
            ->bind(':asset', $assetId, ParameterType::INTEGER)
            ->bind(':target', $targetAssetId, ParameterType::INTEGER);
        $query->setQuery((string) $query . ' FOR UPDATE');
        $rows = $db->setQuery($query)->loadObjectList('id');
        $source = $rows[$assetId] ?? null;
        $target = $rows[$targetAssetId] ?? null;
        if (
            !$source || !$target || $source->name !== $sourceName
            || $target->name !== $targetName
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
}
