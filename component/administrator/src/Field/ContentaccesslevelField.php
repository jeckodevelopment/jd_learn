<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Field;

/** Native viewing levels with explicit repair for a deleted learning access level. */
final class ContentaccesslevelField extends PromotionalaccesslevelField
{
    protected const UNAVAILABLE = 'COM_JLMS_CONTENT_ACCESS_UNAVAILABLE';

    protected $type = 'Contentaccesslevel';
}
