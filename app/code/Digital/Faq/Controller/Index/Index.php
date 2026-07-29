<?php

namespace Digital\Faq\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Digital\Faq\Helper\Data;
 
class Index extends Action
{
    protected $resultPageFactory;
    protected $faqHelper;

    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        Data $faqHelper
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->faqHelper = $faqHelper;
    }

    public function execute()
    {
        //return $this->resultPageFactory->create();
        $resultPage = $this->resultPageFactory->create();
        if (!$this->faqHelper->isEnabled()) {
            $this->_redirect('noRoute');
        }

        $resultPage->getConfig()->getTitle()->set(__("FAQs"));
        return $resultPage;
    }
}
