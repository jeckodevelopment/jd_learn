<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Field;

use Joomla\CMS\Form\Field\AccesslevelField;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

/** Native viewing levels with an explicit unselected state for a rejected reference. */
final class PromotionalaccesslevelField extends AccesslevelField
{
    protected $type = 'Promotionalaccesslevel';

    protected function getInput()
    {
        $data = $this->collectLayoutData();
        $options = $this->getOptions();
        $selected = (int) $data['value'];
        foreach ($options as $option) {
            if ((int) $option->value === $selected) {
                $data['options'] = $options;
                return $this->getRenderer($this->layout)->render($data);
            }
        }

        // A disabled, empty placeholder makes the required field invalid until a
        // real choice is made. The persisted reference is not changed here.
        array_unshift($options, HTMLHelper::_(
            'select.option',
            '',
            Text::sprintf('COM_JLMS_CATALOG_ACCESS_UNAVAILABLE', $selected),
            'value',
            'text',
            true
        ));
        $data['value'] = '';
        $data['options'] = $options;
        return $this->getRenderer($this->layout)->render($data);
    }
}
