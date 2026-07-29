<?php
namespace Digital\Brochure\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class BrochureUse implements OptionSourceInterface
{
    public function toOptionArray()
    {
        $options = [
            [
                'label' => 'File',
                'value' => '0',
            ],
            [
                'label' => 'Video',
                'value' => '1',
            ],
        ];
        return $options;
    }
}
