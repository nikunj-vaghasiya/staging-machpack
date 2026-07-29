<?php

namespace Digital\Brochure\Block;

use Magento\Framework\ObjectManagerInterface;

/**
 * Brochure content block
 */
class View extends \Magento\Framework\View\Element\Template
{
    protected $brochureFactory;

    public function __construct(
        \Digital\Brochure\Model\BrochureFactory $brochureFactory,
        ObjectManagerInterface $objectManager,
        \Magento\Framework\View\Element\Template\Context $context
    ) {
        $this->brochureFactory = $brochureFactory;
        $this->objectManager = $objectManager;
        parent::__construct($context);
    }
}
