<?php
namespace Digital\Homeboxes\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Usage implements OptionSourceInterface
{
    public function toOptionArray()
    {
        $options = [
            0 => [
                'label' => 'Image',
                'value' => '0'
            ],
            1 => [
                'label' => 'Youtube URL',
                'value' => '1'
            ],
            2 => [
                'label' => 'Vimeo URL',
                'value' => '2'
            ],
        ];
        return $options;
    }
}
