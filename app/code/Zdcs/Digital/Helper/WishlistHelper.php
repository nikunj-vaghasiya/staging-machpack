<?php
namespace Zdcs\Digital\Helper;

class WishlistHelper extends \Magento\Framework\App\Helper\AbstractHelper
{

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Wishlist\Model\Wishlist $_wishlist,
        \Magento\Customer\Model\Session $customerSession
    ) {
        parent::__construct($context);
        $this->_wishlist = $_wishlist;
        $this->_customerSession = $customerSession;
    }
   
    public function getCustomerId()
    {
        $_customer = $this->_customerSession->getCustomer();
        return $_customer?$_customer->getId():0;
    }
    
    public function getWishlistIds()
    {
        $customer_id = $this->getCustomerId();
        $wishlistIds = [];
        if ($customer_id) {
            $wishlist_collection = $this->_wishlist->loadByCustomerId($customer_id, true)->getItemCollection();
            if ($wishlist_collection && $wishlist_collection->getSize()) {
                foreach ($wishlist_collection as $wishlist_item) {
                    $wishlistIds[] = $wishlist_item->getProductId();
                }
            }
        }
        return $wishlistIds;
    }
}
