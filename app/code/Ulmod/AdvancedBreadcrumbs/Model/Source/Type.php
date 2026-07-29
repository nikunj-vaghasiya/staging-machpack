<?php
/**
 * AdvancedBreadcrumbs
 *
 * @package     Ulmod_AdvancedBreadcrumbs
 * @author      Ulmod <support@ulmod.com>
 * @copyright   Copyright (c) 2016 Ulmod (http://www.ulmod.com/)
 * @license     http://www.ulmod.com/license-agreement.html
 */

namespace Ulmod\AdvancedBreadcrumbs\Model\Source;

use Ulmod\AdvancedBreadcrumbs\Model\Source;

/**
 * Used in creating options for default destination config value selection
 *
 */
class Type extends Source
{
    public const BREADCRUMBS_TYPE_DEFAULT   = 0;
    public const BREADCRUMBS_TYPE_SHORTEST  = 1;
    public const BREADCRUMBS_TYPE_LONGEST   = 2;

    /**
     * Return array of options as value-label pairs
     *
     * @return array Format: array(array('value' => '<value>', 'label' => '<label>'), ...)
     */
    public function toOptionArray()
    {
        return [
            ['value' => self::BREADCRUMBS_TYPE_DEFAULT,  'label' => __('Default')],
            ['value' => self::BREADCRUMBS_TYPE_SHORTEST, 'label' => __('Use Shortest')],
            ['value' => self::BREADCRUMBS_TYPE_LONGEST,  'label' => __('Use Longest')]
        ];
    }
}
