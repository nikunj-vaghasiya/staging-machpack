<?php
namespace Digital\Homebanner\Model;
 
use Digital\Homebanner\Model\ResourceModel\Homebanner\CollectionFactory;
use Magento\Store\Model\StoreManagerInterface;
 
class DataProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    /**
     *
     * @var array
     */
    protected $loadedData;

    // @codingStandardsIgnoreStart
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $WebPushNotificationCollection,
		StoreManagerInterface $storeManager,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $WebPushNotificationCollection->create();
		$this->storeManager = $storeManager;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }
    // @codingStandardsIgnoreEnd

    public function getData()
    {
        $items = $this->collection->getItems();
        foreach ($items as $model) {
            $this->loadedData[$model->getId()] = $model->getData();
            if ($model->getImage()) {
                $m['image'][0]['name'] = $model->getImage();
                $m['image'][0]['url'] = $this->getMediaUrl() . $model->getImage();
                $fullData = $this->loadedData;
				//@codingStandardsIgnoreStart
                $this->loadedData[$model->getId()] = array_merge($fullData[$model->getId()], $m);
				//@codingStandardsIgnoreEnd
            }
            if ($model->getMobileImage()) {
                $m['mobile_image'][0]['name'] = $model->getMobileImage();
                $m['mobile_image'][0]['url'] = $this->getMediaUrl() . $model->getMobileImage();
                $fullData = $this->loadedData;
                //@codingStandardsIgnoreStart
                $this->loadedData[$model->getId()] = array_merge($fullData[$model->getId()], $m);
                //@codingStandardsIgnoreEnd
            }
            if ($model->getTabletImage()) {
                $m['tablet_image'][0]['name'] = $model->getTabletImage();
                $m['tablet_image'][0]['url'] = $this->getMediaUrl() . $model->getTabletImage();
                $fullData = $this->loadedData;
                //@codingStandardsIgnoreStart
                $this->loadedData[$model->getId()] = array_merge($fullData[$model->getId()], $m);
                //@codingStandardsIgnoreEnd
            }
        }
        return $this->loadedData;
    }
    public function getMediaUrl()
    {
        $mediaUrl = $this->storeManager->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . 'homebanner/';
        return $mediaUrl;
    }
}
