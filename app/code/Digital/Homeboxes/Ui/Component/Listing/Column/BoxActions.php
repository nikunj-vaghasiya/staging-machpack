<?php

namespace Digital\Homeboxes\Ui\Component\Listing\Column;

class BoxActions extends \Magento\Ui\Component\Listing\Columns\Column
{
    protected $urlBuilder;

    public const URL_DELETE_PATH = 'homeboxes/index/delete';
    public const URL_PATH_EDIT = 'homeboxes/index/edit';

    public function __construct(
        \Magento\Framework\UrlInterface $urlBuilder,
        \Magento\Framework\View\Element\UiComponent\ContextInterface $context,
        \Magento\Framework\View\Element\UiComponentFactory $uiComponentFactory,
        array $components = [],
        array $data = []
    ) {
        $this->urlBuilder = $urlBuilder;
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as &$item) {
                if (isset($item['homeboxes_id'])) {
                    $item[$this->getData('name')] = [
                        'edit' => [
                            'href' => $this->urlBuilder->getUrl(
                                static::URL_PATH_EDIT,
                                [
                                    'homeboxes_id' => $item['homeboxes_id'],
                                ]
                            ),
                            'label' => __('Edit'),
                        ],
                        'delete' => [
                            'href' => $this->urlBuilder->getUrl(
                                static::URL_DELETE_PATH,
                                [
                                    "homeboxes_id" => $item['homeboxes_id'],
                                ]
                            ),
                            'label' => __('Delete'),
                            'confirm' => [
                                'title' => __('Delete'),
                                'message' => __('Are you sure you want to delete this?'),
                            ],
                        ],
                    ];
                }
            }
        }
        return $dataSource;
    }
}
