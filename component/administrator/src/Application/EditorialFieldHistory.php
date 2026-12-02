<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\Database\DatabaseInterface;
use Joomla\CMS\User\User;

/**
 * Captures native custom-field values that the current editor is allowed to restore.
 */
final class EditorialFieldHistory
{
    /**
     * Read the persisted Joomla field values after the owning model has saved.
     *
     * @return array<string, mixed>
     */
    public static function snapshot(
        DatabaseInterface $db,
        string $context,
        int $itemId,
        User $actor
    ): array {
        if ($itemId < 1) {
            return [];
        }

        $item = (string) $itemId;
        $query = $db->createQuery()
            ->select(['f.id', 'f.name', 'f.access', 'f.fieldparams', 'v.value'])
            ->from('#__fields AS f')
            ->leftJoin('#__fields_values AS v ON v.field_id = f.id AND v.item_id = :item')
            ->where('f.context = :context')
            ->bind(':context', $context)
            ->bind(':item', $item);

        $query->order('f.id, v.value');
        $viewLevels = $actor->getAuthorisedViewLevels();
        $values = [];
        $multipleFields = [];

        foreach ($db->setQuery($query)->loadObjectList() as $fieldValue) {
            $fieldId = (int) $fieldValue->id;
            if (
                !$actor->authorise('core.edit.value', 'com_jlms.field.' . $fieldId)
                || !in_array((int) $fieldValue->access, $viewLevels, true)
            ) {
                continue;
            }

            $name = (string) $fieldValue->name;
            $values[$name][] = $fieldValue->value ?? '';
            $fieldParameters = json_decode((string) $fieldValue->fieldparams, true);
            $multipleFields[$name] = is_array($fieldParameters)
                && filter_var($fieldParameters['multiple'] ?? false, FILTER_VALIDATE_BOOLEAN);
        }

        // Joomla stores repeatable field values as multiple rows for one item.
        // Keep the historical scalar shape for ordinary fields, but preserve
        // every row for fields whose value is an array when Content History
        // restores the revision through the native Fields plugin.
        foreach ($values as $name => $fieldValues) {
            if (count($fieldValues) === 1 && empty($multipleFields[$name])) {
                $values[$name] = $fieldValues[0];
            }
        }

        return $values;
    }
}
