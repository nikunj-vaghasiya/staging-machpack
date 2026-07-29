<?php
   
namespace Zdcs\Digital\Plugin\Product\View;

/**
 * Detailed Product Reviews to set Pagination
 *
 */
class ListView extends \Magento\Review\Block\Product\View\ListView
{
    protected function _beforeToHtml()
    {
        $this->getReviewsCollection()->setPageSize(3)
            ->load()
            ->addRateVotes();
        return parent::_beforeToHtml();
    }
}