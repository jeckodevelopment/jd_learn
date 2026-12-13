<?php

declare(strict_types=1);

namespace Jlms\Plugin\System\Jlmsmenu\Service;

use Jlms\Plugin\System\Jlmsmenu\Model\CourseAwareTagModel;
use Joomla\CMS\Extension\Service\Provider\MVCFactory as JoomlaFactoryProvider;
use Joomla\CMS\MVC\Factory\MVCFactory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;

/** Leave native Tagged Items routing, layouts, other models and services in place. */
final class TaggedItemsFactory extends JoomlaFactoryProvider
{
    protected function createMVCFactory(): MVCFactoryInterface
    {
        return new class ($this->getNamespace()) extends MVCFactory {
            protected function getClassName(string $suffix, string $prefix)
            {
                if (strcasecmp($prefix, 'site') === 0 && $suffix === 'Model\\TagModel') {
                    return CourseAwareTagModel::class;
                }
                return parent::getClassName($suffix, $prefix);
            }
        };
    }
}
