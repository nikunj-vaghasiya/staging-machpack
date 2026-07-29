<?php

namespace Digital\Checkout\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Newsletter\Model\Subscriber as Subscriber;

/**
 * Class EventSalesModelServiceQuoteSubmitSuccess
 * @package Digital\Checkout\\Observer
 */
class EventSalesModelServiceQuoteSubmitSuccess implements ObserverInterface
{
    /**
     * @var Subscriber
     */
    private $subscriber;

    /**
     * @var \Psr\Log\LoggerInterface
     */
    private $logger;

    /**
     * EventSalesModelServiceQuoteSubmitSuccess constructor.
     * @param Subscriber $subscriber
     * @param \Psr\Log\LoggerInterface $logger
     */
    public function __construct(
        Subscriber $subscriber,
        \Psr\Log\LoggerInterface $logger
    ) {
        $this->subscriber = $subscriber;
        $this->logger = $logger;
    }

    /**
     * Subscribe to newsletters if customer checked the checkbox
     *
     * @param \Magento\Framework\Event\Observer $observer
     * @return boolean|$this
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $quote = $observer->getQuote();

        /* Get newsletter subscription flag from quote */
        if ($quote->getNewsletterSubscribe()) {
            try {
                $email = $quote->getCustomerEmail();
                $this->subscriber->subscribe($email);
            } catch (\Exception $e) {
                $this->logger->error($e->getMessage());
            }
        }

        return $this;
    }
}
