<?php

namespace Digital\Checkout\Model;

use Magento\Quote\Model\QuoteRepository as QuoteRepository;
use Digital\Checkout\Api\AdditionalFieldsManagementInterface;
use Digital\Checkout\Api\Data\AdditionalFieldsInterface;
use Digital\Checkout\Model\AdditionalFieldsFactory;

class AdditionalFieldsManagement implements AdditionalFieldsManagementInterface
{
    /**
     * @var QuoteRepository
     */
    private $quoteRepository;

    /**
     * @var AdditionalFieldsFactory
     */
    private $fieldsFactory;

    public function __construct(
        QuoteRepository $quoteRepository,
        AdditionalFieldsFactory $fieldsFactory
    ) {
        $this->quoteRepository = $quoteRepository;
        $this->fieldsFactory = $fieldsFactory;
    }

    /**
     * @inheritdoc
     */
    public function save($cartId, $fields)
    {
        $newsletterSubscribe = $fields->getData('is_subscribe') ? 1 : 0;
        $quote = $this->getByQuoteId($cartId);
        if($quote) {
            $quote->setNewsletterSubscribe($newsletterSubscribe);
            $this->quoteRepository->save($quote);
        }

        return true;
    }

    /**
     * @param int $quoteId
     *
     * @return AdditionalFields
     */
    public function getByQuoteId($quoteId)
    {
        $quote = $this->quoteRepository->getActive($quoteId);
        if($quote && $quote->getId()) {
            return $quote;
        }

        return false;
    }
}
