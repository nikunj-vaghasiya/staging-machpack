<?php
namespace Digital\Faq\Block;

use Magento\Framework\View\Element\Template;

class Faq extends Template
{
    protected $_faqs;
    protected $_resource;
    protected $_filterProvider;
    protected $_faqCollection = null;
    protected $_jsonHelper;

    /**
     *
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Digital\Faq\Model\Faq $faqs
     * @param \Magento\Framework\App\ResourceConnection $resource
     * @param \Digital\Faq\Model\Category $category
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     * @param \Digital\Faq\Helper\Data $faqHelper
     * @param \Magento\Framework\Json\Helper\Data $jsonHelper
     * @param \Magento\Cms\Model\Template\FilterProvider $filterProvider
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Digital\Faq\Model\Faq $faqs,
        \Magento\Framework\App\ResourceConnection $resource,
        \Digital\Faq\Model\Category $category,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Digital\Faq\Helper\Data $faqHelper,
        \Magento\Framework\Json\Helper\Data $jsonHelper,
        \Magento\Cms\Model\Template\FilterProvider $filterProvider,
        array $data = []
    ) {
        $this->_faqs = $faqs;
        $this->_resource = $resource;
        $this->_category = $category;
        $this->_faqHelper = $faqHelper;
        $this->_jsonHelper = $jsonHelper;
        $this->_filterProvider = $filterProvider;
        $this->_storeManager = $storeManager;

        parent::__construct(
            $context,
            $data
        );
    }

    protected function _getFaqCollection()
    {
        if ($this->_faqCollection === null) {
            $faqCollection = $this->_faqs->getCollection()
                ->addFieldToSelect('*');
            $this->_faqCollection = $faqCollection;
        }
        return $this->_faqCollection;
    }

    public function getLoadedFaqCollection()
    {
        return $this->_getFaqCollection();
    }

    public function getFaqCollectionByCategory($category_id)
    {
        if (!$category_id) {
            return $this;
        }
        $category = $this->_category->load((int) $category_id);

        if ($category && $category->getId()) {
            $faqCollection = $this->_faqs->getCollection()
                ->addFieldToSelect('*')
                ->addFieldToFilter('category_id', $category->getId())
                ->addFieldToFilter('status', 1)
                ->setOrder('main_table.rank', 'ASC');

            return $faqCollection;
        }
        return $this;
    }

    public function _getCategoryCollection()
    {
        $categoriesCollection = $this->_category->getCollection()
            ->addFieldToSelect('*')
            ->addFieldToFilter('status', 1)
            ->setOrder('main_table.rank', 'ASC');
        $this->_categoriesCollection = $categoriesCollection;

        return $this->_categoriesCollection;
    }

    public function getLoadedFaqCategoryCollection()
    {
        return $this->_getCategoryCollection();
    }

    public function isEnabled()
    {
        return $this->_faqHelper->isEnabled();
    }

    public function getCmsFilterContent($value = '')
    {
        $html = $this->_filterProvider->getPageFilter()->filter($value);
        return $html;
    }
}
