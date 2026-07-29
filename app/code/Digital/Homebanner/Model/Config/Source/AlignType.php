<?php
namespace Digital\Homebanner\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class AlignType implements OptionSourceInterface
{
    public function toOptionArray()
    {
        $options = [
            0 => [
                'label' => 'Center',
                'value' => '0'
            ],
            1 => [
                'label' => 'Left',
                'value' => '1'
            ],
            2 => [
                'label' => 'Right',
                'value' => '2'
            ],
        ];
        return $options;
    }
}
