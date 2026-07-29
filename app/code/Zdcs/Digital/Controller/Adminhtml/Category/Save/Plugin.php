<?php
namespace Zdcs\Digital\Controller\Adminhtml\Category\Save;

class Plugin
{
    protected $_storeManager;
    public function __construct(
        \Magento\Store\Model\StoreManagerInterface $storeManager
    ) {
            $this->_storeManager = $storeManager;
    }

    public function afterImagePreprocessing(\Magento\Catalog\Controller\Adminhtml\Category\Save $subject, $data)
    {
        if (isset($data['submenu_image']) && is_array($data['submenu_image'])) {
            if (!empty($data['submenu_image']['delete'])) {
                $data['submenu_image'] = null;
            } else {
                if (isset($data['submenu_image'][0]['name']) && isset($data['submenu_image'][0]['tmp_name'])) {
                    $data['submenu_image'] = $data['submenu_image'][0]['name'];
                } else {
                    unset($data['submenu_image']);
                }
            }
        } else {
            $data['submenu_image'] = null;
        }
        return $data;
    }
}
