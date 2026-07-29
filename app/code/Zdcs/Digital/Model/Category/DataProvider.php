<?php
namespace Zdcs\Digital\Model\Category;
 
class DataProvider extends \Magento\Catalog\Model\Category\DataProvider
{

    protected function getFieldsMap()
    {
        $fields = parent::getFieldsMap();
        $fields['content'][] = 'submenu_image';
        
        return $fields;
    }
}
