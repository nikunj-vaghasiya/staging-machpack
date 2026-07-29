<?php
/**
 * AdvancedBreadcrumbs
 *
 * @package     Ulmod_AdvancedBreadcrumbs
 * @author      Ulmod <support@ulmod.com>
 * @copyright   Copyright (c) 2016 Ulmod (http://www.ulmod.com/)
 * @license     http://www.ulmod.com/license-agreement.html
 */
 
namespace Ulmod\AdvancedBreadcrumbs\Controller\Adminhtml\Category;

use Magento\Backend\App\Action\Context;
use Magento\Catalog\Model\CategoryFactory;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Registry;
use Ulmod\AdvancedBreadcrumbs\Controller\Adminhtml\Category as BreadcrumbsCategoryController;
use Magento\Framework\Exception\LocalizedException;

class InlineEdit extends BreadcrumbsCategoryController
{
    /**
     * @var JsonFactory
     */
    protected $jsonFactory;

    /**
     * @param Context $context
     * @param Registry $registry
     * @param CategoryFactory $categoryFactory
     * @param JsonFactory $jsonFactory
     */
    public function __construct(
        Context $context,
        Registry $registry,
        CategoryFactory $categoryFactory,
        JsonFactory $jsonFactory
    ) {
        $this->jsonFactory = $jsonFactory;
        parent::__construct(
            $context,
            $registry,
            $categoryFactory
        );
    }

    /**
     * Index edit action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $error = false;
        $messages = [];
        
        /** @var \Magento\Framework\Controller\Result\Json $resultJson */
        $resultJson = $this->jsonFactory->create();

        $postItems = $this->getRequest()->getParam('items', []);
        $ajaxParam = $this->getRequest()->getParam('isAjax');
        if (!($ajaxParam && count($postItems))) {
            return $resultJson->setData(
                [
                    'messages' => [__('Please correct the sent data.')],
                    'error' => true,
                ]
            );
        }

        foreach (array_keys($postItems) as $categoryId) {
            /** @var \Magento\Catalog\Model\Category $category */
            $category = $this->categoryFactory->create()
                ->load($categoryId);
            
            try {
                $categoryData = $this->filterData(
                    $postItems[$categoryId]
                );
                
                $category->addData($categoryData);
                $category->save();
            } catch (LocalizedException $e) {
                $messages[] = $this->getErrorWithCategoryId(
                    $category,
                    $e->getMessage()
                );
                $error = true;
            } catch (\RuntimeException $e) {
                $messages[] = $this->getErrorWithCategoryId(
                    $category,
                    $e->getMessage()
                );
                $error = true;
            } catch (\Exception $e) {
                $messages[] = $this->getErrorWithCategoryId(
                    $category,
                    __('Something went wrong while saving the category.')
                );
                
                $error = true;
            }
        }

        return $resultJson->setData(
            [
                'messages' => $messages,
                'error' => $error
            ]
        );
    }

    /**
     * Add category id to error message
     *
     * @param \Magento\Catalog\Model\Category $category
     * @param string $errorText
     * @return string
     */
    protected function getErrorWithCategoryId(
        Category $category,
        $errorText
    ) {
    
        return '[Category ID: ' . $category->getId() . '] '
            . $errorText;
    }
}
