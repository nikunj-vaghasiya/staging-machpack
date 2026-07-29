<?php
/**
 * AdvancedBreadcrumbs
 *
 * @package     Ulmod_AdvancedBreadcrumbs
 * @author      Ulmod <support@ulmod.com>
 * @copyright   Copyright (c) 2016 Ulmod (http://www.ulmod.com/)
 * @license     http://www.ulmod.com/license-agreement.html
 */

namespace Ulmod\AdvancedBreadcrumbs\Model\ResourceModel\Breadcrumbs\Category\Grid;

use Magento\Catalog\Model\ResourceModel\Category\Collection as BreadcrumbsCategoryCollection;
use Magento\Framework\Api\Search\SearchResultInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Psr\Log\LoggerInterface;
use Magento\Framework\Data\Collection\Db\FetchStrategyInterface;
use Magento\Framework\Event\ManagerInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Search\AggregationInterface;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Eav\Model\EntityFactory as EavEntityFactory;
use Magento\Eav\Model\ResourceModel\Helper as ResourceHelper;
use Magento\Framework\App\ResourceConnection as AppResourceConnection;
use Magento\Framework\Validator\UniversalFactory;
use Ulmod\AdvancedBreadcrumbs\Model\Category as ModelCategory;
use Magento\Framework\Data\Collection\EntityFactory as DataEntityFactory;
use Ulmod\AdvancedBreadcrumbs\Model\Config as ModelConfig;

class Collection extends BreadcrumbsCategoryCollection implements SearchResultInterface
{
    /**
     * @var ModelCategory
     */
    protected $modelCategory;
    
    /**
     * @var RequestInterface
     */
    protected $request;
    
    /**
     * @var AggregationInterface
     */
    protected $aggregations;

    /**
     * @param ModelCategory $modelCategory
     * @param EavEntityFactory $eavEntityFactory
     * @param ResourceHelper $resourceHelper
     * @param AppResourceConnection $resource
     * @param UniversalFactory $universalFactory
     * @param DataEntityFactory $entityFactory
     * @param LoggerInterface $logger
     * @param FetchStrategyInterface $fetchStrategy
     * @param ManagerInterface $eventManager
     * @param StoreManagerInterface $storeManager
     * @param RequestInterface $request
     * @param EavConfig $eavConfig
     * @param $eventObject
     * @param $resourceModel
     * @param $mainTable
     * @param $eventPrefix
     * @param string $model
     * @param null $connection
     */
    public function __construct(
        ModelCategory $modelCategory,
        EavEntityFactory $eavEntityFactory,
        ResourceHelper $resourceHelper,
        AppResourceConnection $resource,
        UniversalFactory $universalFactory,
        DataEntityFactory $entityFactory,
        LoggerInterface $logger,
        FetchStrategyInterface $fetchStrategy,
        ManagerInterface $eventManager,
        StoreManagerInterface $storeManager,
        RequestInterface $request,
        EavConfig $eavConfig,
        $eventObject,
        $resourceModel,
        $mainTable,
        $eventPrefix,
        $model = \Magento\Framework\View\Element\UiComponent\DataProvider\Document::class,
        \Magento\Framework\DB\Adapter\AdapterInterface $connection = null
    ) {
        $this->modelCategory = $modelCategory;
        $this->request = $request;
        parent::__construct(
            $entityFactory,
            $logger,
            $fetchStrategy,
            $eventManager,
            $eavConfig,
            $resource,
            $eavEntityFactory,
            $resourceHelper,
            $universalFactory,
            $storeManager,
            $connection
        );
        $this->_eventPrefix = $eventPrefix;
        $this->_eventObject = $eventObject;
        $this->_init($model, $resourceModel);
        $this->prepareCollection();
    }
 
    /**
     * Prepare collection
     *
     * @return $this
     */
    protected function prepareCollection()
    {
        $this->addAttributeToSelect(
            'name',
            'left'
        );
        $this->addAttributeToSelect(
            'is_active',
            'left'
        );
        $this->addAttributeToSelect(
            ModelConfig::BREADCRUMBS_PRIORITY_CODE,
            'left'
        );
        $this->addFieldToFilter(
            'entity_id',
            ['nin' => $this->modelCategory->getRootAndDefaultIds()]
        );
        
        return $this;
    }
    
    /**
     * Set items list.
     *
     * @param \Magento\Framework\Api\ExtensibleDataInterface[] $items
     * @return $this
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function setItems(array $items = null)
    {
        return $this;
    }
    
    /**
     * Retrieve all ids for collection
     *
     * @param null|int|string $limit
     * @param null|int|string $offset
     * @return array
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function getAllIds($limit = null, $offset = null)
    {
        return $this->getConnection()
            ->fetchCol(
                $this->_getAllIdsSelect($limit, $offset),
                $this->_bindParams
            );
    }
    
    /**
     *
     * @param AggregationInterface $aggregations
     * @return $this
     */
    public function setAggregations($aggregations)
    {
        $this->aggregations = $aggregations;
    }

    /**
     *
     * @return AggregationInterface
     */
    public function getAggregations()
    {
        return $this->aggregations;
    }

    /**
     * Get search criteria.
     *
     * @return \Magento\Framework\Api\SearchCriteriaInterface|null
     */
    public function getSearchCriteria()
    {
        return null;
    }
    
    /**
     * Set search criteria.
     *
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return $this
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function setSearchCriteria(
        SearchCriteriaInterface $searchCriteria = null
    ) {
    
        return $this;
    }

    /**
     * Set total count.
     *
     * @param int $totalCount
     * @return $this
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function setTotalCount($totalCount)
    {
        return $this;
    }

    /**
     * Get total count.
     *
     * @return int
     */
    public function getTotalCount()
    {
        return $this->getSize();
    }
}
