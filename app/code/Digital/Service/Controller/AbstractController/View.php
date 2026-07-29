<?php

namespace Digital\Service\Controller\AbstractController;

use Magento\Framework\App\Action;
use Magento\Framework\View\Result\PageFactory;

abstract class View extends Action\Action
{
    /**
     * @var \Digital\Service\Controller\AbstractController\ServiceLoaderInterface
     */
    protected $serviceLoader;

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @param Action\Context $context
     * @param OrderLoaderInterface $orderLoader
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Action\Context $context,
        ServiceLoaderInterface $serviceLoader,
        PageFactory $resultPageFactory
    ) {
        $this->serviceLoader = $serviceLoader;
        $this->resultPageFactory = $resultPageFactory;
        parent::__construct($context);
    }

    /**
     * Service view page
     *
     * @return void
     */
    public function execute()
    {
        if (!$this->serviceLoader->load($this->_request, $this->_response)) {
            return;
        }

        /** @var \Magento\Framework\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        return $resultPage;
    }
}
