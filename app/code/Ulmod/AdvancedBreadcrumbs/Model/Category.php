<?php
/**
 * AdvancedBreadcrumbs
 *
 * @package     Ulmod_AdvancedBreadcrumbs
 * @author      Ulmod <support@ulmod.com>
 * @copyright   Copyright (c) 2016 Ulmod (http://www.ulmod.com/)
 * @license     http://www.ulmod.com/license-agreement.html
 */
 
namespace Ulmod\AdvancedBreadcrumbs\Model;

class Category
{
    /**
     * For Magento 2.0.x compatibility we hardcoded the default category ID
     *
     * @return array
     */
    public function getRootAndDefaultIds()
    {
        return [
              \Magento\Catalog\Model\Category::TREE_ROOT_ID,
              2
        ];
    }
}
