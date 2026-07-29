<?php
/**
 * AdvancedBreadcrumbs
 *
 * @package     Ulmod_AdvancedBreadcrumbs
 * @author      Ulmod <support@ulmod.com>
 * @copyright   Copyright (c) 2016 Ulmod (http://www.ulmod.com/)
 * @license     http://www.ulmod.com/license-agreement.html
 */
 
namespace Ulmod\AdvancedBreadcrumbs\Controller\Adminhtml;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Registry;
use Magento\Catalog\Model\CategoryFactory;

abstract class Category extends Action
{

    /**
     * @var Registry
     */
    protected $coreRegistry;
    
    /**
     * @var CategoryFactory
     */
    protected $categoryFactory;

    /**
     * @param Context $context
     * @param Registry $registry
     * @param CategoryFactory $categoryFactory
     */
    public function __construct(
        Context $context,
        Registry $registry,
        CategoryFactory $categoryFactory
    ) {
        $this->coreRegistry = $registry;
        $this->categoryFactory = $categoryFactory;
        parent::__construct($context);
    }

    /**
     *
     * @return \Magento\Catalog\Model\Category
     */
    protected function initCategory()
    {
        $categoryId = $this->getRequest()
           ->getParam('category_id');

        $category = $this->categoryFactory->create();
        if ($category) {
            $category->load($categoryId);
        }
        
        $this->coreRegistry->register('ulmod_advancedbreadcrumbs_category', $category);
        
        return $category;
    }

    /**
     * Filter dates
     *
     * @param array $data
     * @return array
     */
    public function filterData($data)
    {
        $breadcrumbsPriority = \Ulmod\AdvancedBreadcrumbs\Model\Config::BREADCRUMBS_PRIORITY_CODE;

        $data[$breadcrumbsPriority] = (int)$data[$breadcrumbsPriority];
        return $data;
    }

    /**
     * Check if user has permissions to access section
     *
     * @return bool
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Ulmod_AdvancedBreadcrumbs::category');
    }
}
