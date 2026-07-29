<?php
/**
 * AdvancedBreadcrumbs
 *
 * @package     Ulmod_AdvancedBreadcrumbs
 * @author      Ulmod <support@ulmod.com>
 * @copyright   Copyright (c) 2016 Ulmod (http://www.ulmod.com/)
 * @license     http://www.ulmod.com/license-agreement.html
 */

namespace Ulmod\AdvancedBreadcrumbs\Model;

use Ulmod\AdvancedBreadcrumbs\Model\Source\Type;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;

class Config
{
    public const BREADCRUMBS_PRIORITY_CODE = 'breadcrumbs_priority';

    /**
     * Breadcrumbs enabled path
     */
    public const XML_PATH_BREADCRUMBS_ENABLED = 'umseo_advancedbreadcrumbs/breadcrumbs/enabled';

    /**
     * Breadcrumbs type path
     */
    public const XML_PATH_BREADCRUMBS_TYPE = 'umseo_advancedbreadcrumbs/breadcrumbs/type';

    /**
     * Breadcrumbs category priority path
     */
    public const XML_PATH_BREADCRUMBS_BY_CATEGORY = 'umseo_advancedbreadcrumbs/breadcrumbs/by_category_priority';

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;
    
    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig
    ) {
        $this->scopeConfig = $scopeConfig;
    }
    
    /**
     * Is SEO Breadcrumbs enabled
     *
     * @param int|null $storeId
     * @return boolean
     */
    public function isSeoBreadcrumbsEnabled($storeId = null)
    {
        $httpReferer = (isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : null;
        $httpRefererArr = explode('/', $httpReferer ?? "");
        if (in_array('products', $httpRefererArr)) {
            return 0;
        } else {
            return $this->scopeConfig->isSetFlag(
                self::XML_PATH_BREADCRUMBS_ENABLED,
                ScopeInterface::SCOPE_STORE,
                $storeId
            );
        }
    }

    /**
     * Get SEO Breadcrumbs type
     *
     * @param int|null $storeId
     * @return int
     */
    public function getSeoBreadcrumbsType($storeId = null)
    {
        return (int)$this->scopeConfig->getValue(
            self::XML_PATH_BREADCRUMBS_TYPE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Is SEO Breadcrumbs by category breadcrumbs priority enabled
     *
     * @param int|null $storeId
     * @return boolean
     */
    public function isUseCategoryBreadcrumbsPriority($storeId = null)
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_BREADCRUMBS_BY_CATEGORY,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Is default breadcrumbs mode
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isDefaultMode($storeId = null)
    {
        return $this->getSeoBreadcrumbsType($storeId) == Type::BREADCRUMBS_TYPE_DEFAULT;
    }
    
    /**
     * Is short breadcrumbs mode
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isShortMode($storeId = null)
    {
        return $this->getSeoBreadcrumbsType($storeId) == Type::BREADCRUMBS_TYPE_SHORTEST;
    }

    /**
     * Is long breadcrumbs mode
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isLongMode($storeId = null)
    {
        return $this->getSeoBreadcrumbsType($storeId) == Type::BREADCRUMBS_TYPE_LONGEST;
    }
}
