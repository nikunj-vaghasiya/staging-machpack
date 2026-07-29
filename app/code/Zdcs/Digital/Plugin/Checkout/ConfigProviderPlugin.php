<?php
namespace Zdcs\Digital\Plugin\Checkout;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Quote\Api\CartItemRepositoryInterface as QuoteItemRepository;

class ConfigProviderPlugin extends \Magento\Framework\Model\AbstractModel
{
    private $checkoutSession;
    private $quoteItemRepository;
    protected $scopeConfig;

    public function __construct(
        CheckoutSession $checkoutSession,
        QuoteItemRepository $quoteItemRepository,
        \Magento\Catalog\Model\Product $productModel,
        \Magento\Catalog\Model\ProductFactory $productFactory,
        \Zdcs\Digital\Helper\Data $_helper,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
    ) {
        $this->_scopeConfig = $scopeConfig;
        $this->checkoutSession = $checkoutSession;
        $this->quoteItemRepository = $quoteItemRepository;
        $this->productModel = $productModel;
        $this->productFactory = $productFactory;
        $this->_helper = $_helper;
    }

    public function afterGetConfig(\Magento\Checkout\Model\DefaultConfigProvider $subject, array $result)
    {
        $quoteId = $this->checkoutSession->getQuote()->getId();
        if ($quoteId) {
            $itemOptionCount = count($result['totalsData']['items']);
            $quoteItems = $this->quoteItemRepository->getList($quoteId);
            $isbnOptions = [];
            foreach ($quoteItems as $index => $quoteItem) {
                $quoteItemId = $quoteItem['item_id'];
                $isbnOptions[$quoteItemId] = $quoteItem['isbn'];
            }

            for ($i = 0; $i < $itemOptionCount; $i++) {
                /*@codingStandardsIgnoreStart*/
                /*$quoteParentId = $result['totalsData']['items'][$i]['item_id'];*/
                /*@codingStandardsIgnoreEnd*/
                $productId = $result['quoteItemData'][$i]['product']['entity_id'];
                $productObj = $this->productFactory->create()->load($productId);
                $isBulkyItem = $productObj->getBulkyItem();
                if ($productObj && $productObj->getTypeId() == 'grouped') {
                    $isBulkyItem = $this->_helper->getBulkyItemFromChild($productObj);
                }

                $result['quoteItemData'][$i]['is_bulky_item'] = $isBulkyItem;
                json_encode($result);
            }
        }
        return $result;
    }
}
