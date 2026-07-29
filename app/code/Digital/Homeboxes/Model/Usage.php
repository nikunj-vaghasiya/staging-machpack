<?php

namespace Digital\Homeboxes\Model;

class Usage
{
    /**#@+
     * Status values
     */
    public const STATUS_IMAGE = 1;

    public const STATUS_VIDEO_URL = 2;

    public const STATUS_VIMEO_URL = 3;

    /**
     * Retrieve option array
     *
     * @return string[]
     */
    public function getOptionArray()
    {
        return [self::STATUS_IMAGE => __('Image'), self::STATUS_VIDEO_URL => __('Video Url'),
            self::STATUS_VIMEO_URL => __('Vimeo Url')];
    }

    /**
     * Retrieve option array with empty value
     *
     * @return string[]
     */
    public function getAllOptions()
    {
        $result = [];

        foreach (self::getOptionArray() as $index => $value) {
            $result[] = ['value' => $index, 'label' => $value];
        }

        return $result;
    }

    /**
     * Retrieve option text by option value
     *
     * @param string $optionId
     * @return string
     */
    public function getOptionText($optionId)
    {
        $options = self::getOptionArray();

        return isset($options[$optionId]) ? $options[$optionId] : null;
    }
}
