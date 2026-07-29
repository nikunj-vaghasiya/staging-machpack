<?php
namespace Digital\Brochure\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Status implements OptionSourceInterface
{
    public function toOptionArray()
    {
        $options = [
            0 => [
                'label' => 'Disabled',
                'value' => '0',
            ],
            1 => [
                'label' => 'Enabled',
                'value' => '1',
            ],
        ];
        return $options;
    }
}
