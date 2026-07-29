<?php
namespace Digital\Homeboxes\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class BoxVisible implements OptionSourceInterface
{
    public function toOptionArray()
    {
        $options = [
            [
                'label' => 'Disabled',
                'value' => '0',
            ],
            [
                'label' => 'Enabled',
                'value' => '1',
            ],
        ];
        return $options;
    }
}
