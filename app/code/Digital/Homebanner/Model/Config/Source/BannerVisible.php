<?php
namespace Digital\Homebanner\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class BannerVisible implements OptionSourceInterface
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
