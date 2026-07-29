<?php
namespace Zdcs\Digital\Helper\Product;

class Data extends \Magento\Catalog\Helper\Product
{
    
    public function setSkipSaleableCheck($skipSaleableCheck = false)
    {
        $skipSaleableCheck = false;
        $this->_skipSaleableCheck = $skipSaleableCheck;
        return $this;
    }
    
    public function getSkipSaleableCheck()
    {
        return $this->_skipSaleableCheck =  false;
    }
}
