<?php

namespace Digital\Faq\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Ajaxcoll extends Action
{
    protected $resultPageFactory;
    protected $_faq;

    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        \Digital\Faq\Model\Faq $faq,
        array $data = []
    ) {
        $this->_faq = $faq;
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    public function execute()
    {
        /*@codingStandardsIgnoreStart*/
        ob_start();
        /*@codingStandardsIgnoreEnd*/
        $id = $this->getRequest()->getParam('id');
        $faqCollection = $this->_faq->getCollection()
            ->addFieldToSelect('*')
            ->addFieldToFilter('status', 1)
            ->setOrder('rank', 'ASC');
        if ($id != 0) {
            $faqCollection->addFieldToFilter('category_id', $id);
        } else {
            $faqCollection->addFieldToFilter('category_id', null);
        }

        $filter = \Magento\Framework\App\ObjectManager::getInstance();
        /*@codingStandardsIgnoreStart*/
        $html = "<div class=\"category-faqs\" data-mage-init='{\"accordion\":{\"openedState\": \"active\", \"collapsible\": true,  \"active\": false,\"multipleCollapsible\": false,\"animate\": true}}'>";
        /*@codingStandardsIgnoreEnd*/
        $countCollection = $faqCollection->count();
        if ($countCollection > 0) {
            foreach ($faqCollection as $faq) {
                $faqAnswer = $faq->getAnswer();
                /*@codingStandardsIgnoreStart*/
                $filterAnswer = $filter->get(\Magento\Cms\Model\Template\FilterProvider::class)->getPageFilter()->filter($faqAnswer);
                $html .= "<div data-role=\"collapsible\"><div data-role=\"trigger\"><span>" . $faq->getQuestion() . "</span></div></div>";
                $html .= "<div data-role=\"content\">" . $filterAnswer . "</div>";
                /*@codingStandardsIgnoreEnd*/
            }
        } else {
            $html .= "<span class='no-record'>" . __("Coming soon") . "</span>";
        }
        $html .= "</div>";
        /*@codingStandardsIgnoreStart*/
        echo $html;
        /*@codingStandardsIgnoreEnd*/
    }
}
