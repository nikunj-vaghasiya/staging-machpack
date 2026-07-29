<?php
namespace Digital\Brochure\Model\Brochure;

use Digital\Brochure\Model\ResourceModel\Brochure\CollectionFactory;
use Magento\Framework\App\Request\DataPersistorInterface;

class DataProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    /**
     * @var \Magento\Cms\Model\ResourceModel\Block\Collection
     */
    protected $collection;

    /**
     * @var DataPersistorInterface
     */
    protected $dataPersistor;

    /**
     * @var array
     */
    public $_storeManager;

    protected $loadedData;

    /**
     * Constructor
     *
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $helloworldCollectionFactory
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     * @param DataPersistorInterface $dataPersistor
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $helloworldCollectionFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        DataPersistorInterface $dataPersistor,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $helloworldCollectionFactory->create();
        $this->dataPersistor = $dataPersistor;
        $this->_storeManager = $storeManager;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * Get data
     *
     * @return array
     */
    public function getData()
    {
        $baseurl = $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }
        $items = $this->collection->getItems();
        /** @var \Magento\Cms\Model\Block $block */
        foreach ($items as $helloworld) {
            $temp = $helloworld->getData();
            if ($temp['image']):
                $img = [];
                $img[0]['image'] = $temp['image'];
                $img[0]['url'] = $baseurl . 'test/' . $temp['image'];
                $temp['icon_img'] = $img;
            endif;

            $data = $this->dataPersistor->get('brochure');
            if (!empty($data)) {
                $helloworld = $this->collection->getNewEmptyItem();
                $helloworld > setData($data);
                $this->loadedData[$helloworld->getLabelId()] = $helloworld->getData();
                $this->dataPersistor->clear('brochure');
            } else {
                if ($items):
                    if ($helloworld->getData('image') != null) {

                        $t2[$helloworld > getId()] = $temp;

                        return $t2;
                    } else {

                        return $this->loadedData;

                    }
                endif;
            }

            return $this->loadedData;
        }
    }
}
