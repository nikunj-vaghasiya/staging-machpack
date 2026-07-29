<?php
namespace Zdcs\Digital\Block\Theme\Html;

use Magento\Catalog\Model\CategoryFactory;
use Magento\Framework\Data\TreeFactory;
use Magento\Framework\Data\Tree\Node;
use Magento\Framework\Data\Tree\NodeFactory;
use Magento\Framework\View\Element\Template;

class Topmenu extends \Magento\Theme\Block\Html\Topmenu
{
    protected $_categoryFactory;
    protected $_storeManager;
    protected $_productsCount;
    protected $helper;
    protected $categoryRepository;
    protected $_cattegoryFactory;

    public function __construct(
        Template\Context $context,
        NodeFactory $nodeFactory,
        TreeFactory $treeFactory,
        \Magento\Catalog\Model\ResourceModel\Category\CollectionFactory $collecionFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Catalog\Model\Category $_productsCount,
        \Zdcs\Digital\Helper\Data $helper,
        \Magento\Catalog\Model\CategoryRepository $categoryRepository,
        CategoryFactory $cattegoryFactory,
        array $data = []
    ) {
        parent::__construct($context, $nodeFactory, $treeFactory, $data);
        $this->_categoryFactory = $collecionFactory;
        $this->_storeManager = $storeManager;
        $this->_productsCount = $_productsCount;
        $this->helper = $helper;
        $this->categoryRepository = $categoryRepository;
        $this->_cattegoryFactory = $cattegoryFactory;
    }

    protected function _getHtml(
        \Magento\Framework\Data\Tree\Node $menuTree,
        $childrenWrapClass,
        $limit,
        array $colBrakes = []
    ) {
        $html = '';

        $children = $menuTree->getChildren();
        $parentLevel = $menuTree->getLevel();
        $childLevel = $parentLevel === null ? 0 : $parentLevel + 1;

        $counter = 1;
        $itemPosition = 1;
        $childrenCount = $children->count();
        /*echo $childrenCount; exit;*/

        $parentPositionClass = $menuTree->getPositionClass();
        $itemPositionClassPrefix = $parentPositionClass ? $parentPositionClass . '-' : 'nav-';

        /** @var \Magento\Framework\Data\Tree\Node $child */

        foreach ($children as $child) {
            if ($childLevel === 0 && $child->getData('is_parent_active') === false) {
                continue;
            }
            $child->setLevel($childLevel);
            $child->setIsFirst($counter == 1);
            $child->setIsLast($counter == $childrenCount);
            $child->setPositionClass($itemPositionClassPrefix . $counter);

            $outermostClassCode = '';
            $outermostClass = $menuTree->getOutermostClass();

            if ($childLevel == 0 && $outermostClass) {
                $outermostClassCode = ' class="' . $outermostClass . '" ';
                $currentClass = $child->getClass();

                if (empty($currentClass)) {
                    $child->setClass($outermostClass);
                } else {
                    $child->setClass($currentClass . ' ' . $outermostClass);
                }
            }

            if (is_array($colBrakes) && count($colBrakes) && $colBrakes[$counter]['colbrake']) {
                $html .= '</ul></li><li class="column"><ul>';
            }

            $html .= '<li ' . $this->_getRenderedMenuItemAttributes($child) . '>';

            $childnodeId = $child->getId();
            /*@codingStandardsIgnoreStart*/
            $categoryId = intval(preg_replace('/[^0-9]+/', '', $childnodeId), 10);
            /*@codingStandardsIgnoreEnd*/
            $categoryData = $this->getCategoryData($categoryId);
            $subchildren = $categoryData->getChildrenCount();
            $parent_category_id = $categoryData->getEntityId();
            $defaultLazyImage = $this->getViewFileUrl('images/loader.png');
            if ($subchildren == 1) {
                $categoryObj = $this->categoryRepository->get($parent_category_id);
                $subcategories = $categoryObj->getChildrenCategories();
                foreach ($subcategories as $subcategorie) {
                    $subchildurl = $subcategorie->getUrl();
                    $html .= '<a href="' . $subchildurl . '" ' . $outermostClassCode . '>';
                }
            } else {
                $html .= '<a href="' . $child->getUrl() . '" ' . $outermostClassCode . '>';
            }
            /*@codingStandardsIgnoreStart*/
            $html .= '<span class="ui-menu-icon ui-icon ui-icon-carat-1-e"></span>';
            $html .= (($childLevel == 1) && $subimage = $this->getSubImageUrl($child->getId())) ? '<span class="menu-icon-left">' . '<img class="lazyload" data-src="' . $subimage . '" alt="' . $this->escapeHtml($this->getCategoryName($child->getId())) . '">' . '</span><span>' : '';
            $html .= $this->escapeHtml($child->getName());
            $html .= (($childLevel == 2) || ($childLevel == 3)) ? '<span class="product-count">' . $this->getProductCount($child->getId()) . '</span>' : '';
            $html .= '</span></span></a>' . $this->_addSubMenu(
                $child,
                $childLevel,
                $childrenWrapClass,
                $limit
            ) . '</li>';
            $itemPosition++;
            $counter++;
        }
        if ($childLevel > 0) {
            $html .= '<li class="level' . $childLevel . ' view-all">';
            $html .= '<a class="level' . $childLevel . '" href="' . $child->getParent()->getUrl() . '">';
            $html .= 'View All ' . $child->getParent()->getName();
            $html .= '</a>';
        }

        if (is_array($colBrakes) && count($colBrakes) && $limit) {
            $html = '<li class="column"><ul>' . $html . '</ul></li>';
        }

        return $html;
    }

    protected function _addSubMenu($child, $childLevel, $childrenWrapClass, $limit)
    {
        $html = '';
        if (!$child->hasChildren()) {
            return $html;
        }

        $colStops = [];
        if ($childLevel == 0 && $limit) {
            $colStops = $this->_columnBrake($child->getChildren(), $limit);
        }

        if (($childLevel == 0)) {
            $html .= '<div class="submenu-outer"><div class="submenu-inner">';
            $html .= '<ul class="level' . $childLevel . ' ' . $childrenWrapClass . '">';
            $html .= $this->_getHtml($child, $childrenWrapClass, $limit, $colStops);
            $html .= '</ul>';
            if ($image = $this->getImageUrl($child->getId())) {
                $html .= '<div class="menu-right-section">';
                $html .= '<div class="menu-thumb-right">';
                $html .= '<a href="' . $this->getAdImageUrl($child->getId()) . '" class="promotion-url">';
                $html .= '<span class="promotion-image-title">' . $this->getImageTitle($child->getId()) . '</span>';
                $html .= '<img class="lazyload" data-src="' . $image . '" alt="' . $this->escapeHtml($this->getCategoryName($child->getId())) . '"></a>';
                $html .= '</div></div>';
            }
            $html .= '</div></div>';
        } else {
            $html .= '<ul class="level' . $childLevel . ' ' . $childrenWrapClass . '">';
            $html .= $this->_getHtml($child, $childrenWrapClass, $limit, $colStops);
            $html .= '</ul>';
        }
        /*@codingStandardsIgnoreEnd*/

        return $html;
    }

    public function getImageUrl($category_id = '')
    {
        $categoryData = '';
        $categoryData = $this->getCategoryData($category_id);
        $image = $this->helper->getAdImage();
        $media_dir = $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        if ($image) {
            return $media_dir . "wysiwyg/ad/" . $image;
        }
        return '';
    }

    public function getImageTitle($category_id = '')
    {
        $categoryData = '';
        $categoryData = $this->getCategoryData($category_id);
        $imagetitle = $this->helper->getAdImageTitle();
        if ($imagetitle) {
            return $imagetitle;
        }
        return '';
    }

    public function getAdImageUrl($category_id = '')
    {
        $categoryData = '';
        $categoryData = $this->getCategoryData($category_id);
        $imageurl = $this->helper->getAdImageUrl();
        $baseurl = $this->_storeManager->getStore()->getBaseUrl();
        if ($imageurl) {
            return $baseurl . $imageurl;
        }
        return '';
    }

    public function getSubImageUrl($category_id = '')
    {
        $categoryData = '';
        $categoryData = $this->getCategoryData($category_id);
        $image = $categoryData->getSubmenuImage();
        $media_dir = $this->_storeManager->getStore()->getBaseUrl();
        if ($image) {
            return $media_dir . $image;
        }
        return '';
    }

    public function getProductCount($category_id = '')
    {
        $categoryData = '';
        $categoryData = $this->getCategoryData($category_id);
        $productcount = $categoryData->getProductCollection()->Count();
        if ($productcount) {
            return $productcount;
        }
        return '';
    }

    public function getCategoryData($category_id = '')
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $CategoryFactory = $objectManager->get(\Magento\Catalog\Model\CategoryFactory::class);
        $category_id = str_replace('category-node-', '', $category_id);
        return $CategoryFactory->create()->load($category_id);
    }

    public function getCategoryName($category_id = '')
    {
        $categoryData = '';
        $categoryData = $this->getCategoryData($category_id);
        return $categoryData->getName();
    }
}
