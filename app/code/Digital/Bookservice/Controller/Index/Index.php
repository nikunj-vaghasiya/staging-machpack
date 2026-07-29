<?php

namespace Digital\Bookservice\Controller\Index;

use Magento\Framework\View\Result\PageFactory;

class Index extends \Magento\Framework\App\Action\Action
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;
    protected $_helper;

    /**
     * @param \Magento\Framework\App\Action\Context $context
     * @param \Digital\Bookservice\Helper\Data $_helper
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Digital\Bookservice\Helper\Data $_helper,
        PageFactory $resultPageFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->_helper = $_helper;
        parent::__construct($context);
    }

    /**
     * Default Bookservice Index page
     *
     * @return void
     */
    public function execute()
    {
        if (!$this->_helper->isEnabled()) {
            $this->_redirect('noRoute');
            return;
        } else {
            $this->_view->loadLayout();
         /** @var \Magento\Framework\View\Result\Page $resultPage */
            $resultPage = $this->resultPageFactory->create();
            return $resultPage;
        }
    }
}
