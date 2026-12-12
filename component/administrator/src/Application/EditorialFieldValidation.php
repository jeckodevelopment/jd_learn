<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Application;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\FormFactoryInterface;
use Joomla\CMS\User\User;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;
use Joomla\Registry\Registry;

/** Reuse native Joomla field rules for explicit model/service writes. */
final class EditorialFieldValidation
{
    public static function submitted(
        string $context,
        object $subject,
        User $actor,
        mixed $values,
        bool $strict = false,
        bool $preserveEmptyRequired = false
    ): array {
        if (!is_array($values)) {
            throw new \DomainException('COM_JLMS_INVALID_INPUT');
        }

        if ($values === []) {
            return [];
        }

        // Field rules and visibility can change within a request (including CLI batches).
        FieldsHelper::clearFieldsCache();
        $form = Factory::getContainer()->get(FormFactoryInterface::class)
            ->createForm($context . '.native_validation', ['control' => 'jform']);
        $form->setCurrentUser($actor);
        $form->load('<form />');
        FieldsHelper::prepareForm($context, $form, $subject);
        $definitions = [];
        foreach (FieldsHelper::getFields($context, $subject) as $definition) {
            $definitions[(string) $definition->name] = $definition;
        }

        $result = [];
        $levels = array_map('intval', $actor->getAuthorisedViewLevels());
        $input = new Registry(array_replace((array) $subject, ['com_fields' => $values]));
        foreach ($values as $name => $value) {
            $definition = is_string($name) ? ($definitions[$name] ?? null) : null;
            // A historical revision may contain a field that is no longer
            // available. Do not write its old value into the current item.
            if (
                !$definition || !in_array((int) $definition->access, $levels, true)
                || !$actor->authorise('core.edit.value', 'com_jlms.field.' . (int) $definition->id)
            ) {
                if ($strict) {
                    throw new \DomainException('JERROR_ALERTNOAUTHOR');
                }
                continue;
            }

            $field = $form->getField($name, 'com_fields');
            if (!$field || in_array((string) $field->getAttribute('disabled'), ['true', 'disabled'], true)) {
                if ($strict) {
                    throw new \DomainException('COM_JLMS_INVALID_INPUT');
                }
                continue;
            }

            // Joomla's Fields plugin uses false as an explicit clear sentinel.
            // Treat an empty multiple-value submission as empty for required fields.
            $candidate = $value === false || $value === [] ? null : $value;
            // A historical snapshot can predate today's required-field rules.
            // Leave the current value intact rather than restoring an invalid empty value.
            if (
                $preserveEmptyRequired && !empty($definition->required)
                && ($candidate === '' || $candidate === null)
            ) {
                continue;
            }
            $filtered = $field->filter($candidate, 'com_fields', $input);
            $input->set('com_fields.' . $name, $filtered);
            if ($field->validate($filtered === [] ? null : $filtered, 'com_fields', $input) !== true) {
                throw new \DomainException('COM_JLMS_INVALID_INPUT');
            }
            $result[$name] = $filtered === null ? '' : $filtered;
        }

        return $result;
    }
}
