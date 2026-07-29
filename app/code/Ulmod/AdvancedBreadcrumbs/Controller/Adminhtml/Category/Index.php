<?php
/**
 * AdvancedBreadcrumbs
 *
 * @package     Ulmod_AdvancedBreadcrumbs
 * @author      Ulmod <support@ulmod.com>
 * @copyright   Copyright (c) 2016 Ulmod (http://www.ulmod.com/)
 * @license     http://www.ulmod.com/license-agreement.html
 */
 
namespace Ulmod\AdvancedBreadcrumbs\Controller\Adminhtml\Category;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;
    
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var \Magento\Backend\Model\View\Result\Page
     */
    protected $resultPage;

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        StoreManagerInterface $storeManager
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->storeManager = $storeManager;
    }

    /**
     * Index action
     *
     * @return \Magento\Backend\Model\View\Result\Page
     */
    public function execute()
    {
        $params = $this->_request->getParams();
        if (!array_key_exists('store', $params)) {
            return $this->_redirect(
                '*/*/*',
                [
                    'store' => $this->storeManager
                        ->getStore()
                        ->getId()
                   ]
            );
        }

        $this->setPageData();
        
        return $this->getResultPage();
    }

    /**
     * Set page data
     *
     * @return $this
     */
    protected function setPageData()
    {
        $resultPage = $this->getResultPage();
        $resultPage->setActiveMenu(
            'Ulmod_AdvancedBreadcrumbs::category'
        );
        $resultPage->getConfig()
            ->getTitle()
            ->set((
                __('Breadcrumbs priority for categories')
            ));
        
        return $this;
    }

    /**
     * Get result page
     *
     * @return \Magento\Backend\Model\View\Result\Page
     * |\Magento\Framework\View\Result\Page
     */
    public function getResultPage()
    {
        if ($this->resultPage === null) {
            $this->resultPage = $this->resultPageFactory
                ->create();
        }
        
        return $this->resultPage;
    }
    
    /**
     * Check if user has permissions to access section
     *
     * @return bool
     */
    protected function _isAllowed()
    {
        return $this->_authorization
            ->isAllowed('Ulmod_AdvancedBreadcrumbs::category');
    }
}
