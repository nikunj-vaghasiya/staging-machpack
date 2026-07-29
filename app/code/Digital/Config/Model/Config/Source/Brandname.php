<?php

namespace Digital\Config\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;

class Brandname implements ArrayInterface
{
    protected $options;
    protected $helper;

    public function __construct(
        \Digital\Config\Helper\Data $helper
    ) {
        $this->helper = $helper;
    }
    public function toOptionArray()
    {
        $options = $this->helper->fetchAttributeOptions('brand');
        return $options;
    }
}
