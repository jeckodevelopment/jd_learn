<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

$fields = [];
foreach ($this->item['lesson']->custom_fields ?? [] as $field) {
    $values = array_filter($field['values'], static fn(string $value): bool => trim($value) !== '');
    if ($values !== []) {
        $fields[] = [
            'label' => $field['label'],
            'editor' => ($field['type'] ?? '') === 'editor',
            'values' => $values,
        ];
    }
}

if ($fields === []) {
    return;
}
?>
<dl id="jlms-lesson-custom-fields" class="jlms-custom-fields">
    <?php foreach ($fields as $field) : ?>
        <dt><?= $this->escape($field['label']) ?></dt>
        <dd><?= $field['editor']
            ? implode('', $field['values'])
            : $this->escape(implode(', ', $field['values'])) ?></dd>
    <?php endforeach; ?>
</dl>
