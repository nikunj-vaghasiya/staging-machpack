<?php

declare(strict_types=1);

namespace Digital\SeoCompatible\Helper;

use Magento\Cms\Model\Page;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\Request\Http;

class Canonical extends AbstractHelper
{
    /**
     * @var Page
     */
    protected $cmsPage;

    /**
     * Canonical constructor.
     * @param Context $context
     * @param Page    $cmsPage
     */
    public function __construct(
        Context $context,
        Page $cmsPage,
        Http $http,
        \Mageplaza\Blog\Helper\Data $blogHelper
    ) {
        $this->cmsPage = $cmsPage;
        $this->http = $http;
        $this->blogHelper = $blogHelper;
        parent::__construct($context);
    }

    /**
     * This method is used in XML layout.
     * @return string
     */
    public function getCanonicalForAllCmsPages(): string
    {
        if($this->scopeConfig->getValue('catalog/seo/cms_canonical_tag')){
            if ($this->cmsPage->getId() && !in_array($this->cmsPage->getIdentifier(), ['home'])) {
                return $this->createLink(
                    $this->scopeConfig->getValue('web/secure/base_url') . $this->cmsPage->getIdentifier()."/"
                );
            } elseif($this->cmsPage->getId() && $this->cmsPage->getIdentifier() == 'home') {
                return $this->createLink(
                    $this->scopeConfig->getValue('web/secure/base_url')
                );
            }
        }

        return '';
    }

    public function getCanonicalForCustomModules(): string
    {
        if(in_array($this->http->getModuleName(),['contact-us','faqs','bookservice','brochure'])) {
            return $this->createLink(
                $this->scopeConfig->getValue('web/secure/base_url') . $this->http->getFrontName()."/"
            );
        } elseif ($this->http->getFullActionName() == 'mpblog_post_index') {
            return $this->createLink(
                $this->getBlogUrl()
            );
        } elseif ($this->http->getFullActionName() == 'mpblog_tag_view') {
            return $this->createLink(
                $this->getBlogUrl(true)
            );
        }

        return '';
    }

    /**
     * @param $url
     * @return string
     */
    protected function createLink($url): string
    {
        return '<link rel="canonical" href="' . $url . '" />';
    }

    public function getBlogUrl($isCategoryPage = false): string
    {
        if($isCategoryPage) {
            $catId = $this->http->getParam('id',false);
            if($catId) {
                $category = $this->blogHelper->getObjectByParam($catId,null,\Mageplaza\Blog\Helper\Data::TYPE_TAG);
                if($category 
                    && $category->getId()
                    && $category->getUrlKey()
                ) {
                       return $this->blogHelper->getBlogUrl($category->getUrlKey(),\Mageplaza\Blog\Helper\Data::TYPE_TAG);
                } else {
                    return '';
                }
            }
        }

        return $this->blogHelper->getBlogUrl();
    }
}