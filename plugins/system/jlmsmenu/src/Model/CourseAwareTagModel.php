<?php

declare(strict_types=1);

namespace Jlms\Plugin\System\Jlmsmenu\Model;

use Joomla\CMS\Factory;
use Joomla\Component\Tags\Site\Model\TagModel;
use Joomla\Database\Query\QueryElement;

/** Native Tagged Items with an additional live restriction for JD Learn courses. */
final class CourseAwareTagModel extends TagModel
{
    // Joomla infers these defaults from the class namespace unless set explicitly.
    protected $option = 'com_tags';
    protected $name = 'tag';

    public function getItems()
    {
        $items = parent::getItems();
        foreach ($items as $item) {
            if ($item->type_alias === 'com_jlms.course') {
                $item->core_state = 1; // The current catalogue query requires a live published version.
            }
        }

        return $items;
    }

    protected function getListQuery()
    {
        $query = parent::getListQuery();
        $app = Factory::getApplication();
        // UCM is a cached row captured when a tag was saved. For JD Learn
        // only, the live catalogue governs publication, access and ancestry.
        $eligible = $app->bootComponent('com_jlms')->getCatalogService()
            ->query($app->getIdentity(), $app->getLanguage()->getTag())
            ->clear('select')->select('c.id');
        $bindings = $eligible->getBounded();
        $placeholders = [];
        $targetBindings = &$query->getBounded();
        foreach ($bindings as $name => $binding) {
            $placeholder = ':jlmsTagCourse_' . ltrim((string) $name, ':');
            $placeholders[$name] = $placeholder;
            $targetBindings[$placeholder] = $binding;
        }
        $sql = preg_replace_callback(
            '/:[A-Za-z_][A-Za-z_0-9]*/',
            static fn (array $match): string => $placeholders[$match[0]] ?? $match[0],
            (string) $eligible
        );
        // Keep Joomla's original checks for other types, as well as native tag
        // selection, type filtering, ordering and pagination for all items.
        $where = $query->where;
        $projectionFields = $this->getDatabase()->quoteName([
            'c.core_state', 'c.core_access', 'c.core_catid', 'c.core_publish_up', 'c.core_publish_down',
        ]);
        $clauses = $this->keepOtherTypesProjections($where, $projectionFields);
        $query->clear('where')->where($clauses, trim($where->getGlue()));
        $query->extendWhere('AND', "(m.type_alias <> 'com_jlms.course' OR m.content_item_id IN (" . $sql . '))');

        return $query;
    }

    /**
     * Walk nested native WHERE groups without removing tag or type clauses.
     *
     * @param list<string> $fields
     * @return list<string|QueryElement>
     */
    private function keepOtherTypesProjections(QueryElement $where, array $fields): array
    {
        $clauses = [];
        foreach ($where->getElements() as $clause) {
            if ($clause instanceof QueryElement) {
                $clauses[] = new QueryElement(
                    $clause->getName(),
                    $this->keepOtherTypesProjections($clause, $fields),
                    $clause->getGlue()
                );
                continue;
            }

            foreach ($fields as $field) {
                if (str_starts_with($clause, $field . ' ')) {
                    $clause = "(m.type_alias = 'com_jlms.course' OR (" . $clause . '))';
                    break;
                }
            }
            $clauses[] = $clause;
        }

        return $clauses;
    }
}
