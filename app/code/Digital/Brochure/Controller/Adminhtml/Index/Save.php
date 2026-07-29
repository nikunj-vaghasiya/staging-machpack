<?php

namespace Digital\Brochure\Controller\Adminhtml\Index;

use Digital\Brochure\Model\BrochureFactory;
use Magento\Backend\App\Action;
use Magento\Backend\Model\Session;
use Magento\Framework\Controller\ResultFactory;

class Save extends \Magento\Backend\App\Action
{
    protected $mcommercebannerFactory;
    protected $adminsession;
    protected $dataPersistor;

    public function __construct(
        Action\Context $context,
        BrochureFactory $mcommercebannerFactory,
        Session $adminsession,
        \Magento\Framework\App\Request\DataPersistorInterface $dataPersistor
    ) {
        parent::__construct($context);
        $this->mcommercebannerFactory = $mcommercebannerFactory;
        $this->adminsession = $adminsession;
        $this->dataPersistor = $dataPersistor;
    }

    public function execute()
    {
        //echo "<pre>";
        $data = $this->getRequest()->getPostValue();
        if (isset($data['image'][0]['name']) && isset($data['image'][0]['tmp_name'])) {
            $data['image'] = $data['image'][0]['name'];
            $this->imageUploader = \Magento\Framework\App\ObjectManager::getInstance()
                ->get(\Digital\Brochure\ImageUpload::class);
            $this->imageUploader->moveFileFromTmp($data['image']);
        } elseif (isset($data['image'][0]['image']) && !isset($data['image'][0]['tmp_name'])) {
            $data['image'] = $data['image'][0]['image'];
        } elseif (isset($data['image'][0]['name']) && !isset($data['image'][0]['tmp_name'])) {
            $data['image'] = $data['image'][0]['name'];
        } else {
            $data['image'] = null;
        }

        if (isset($data['pdf_file'][0]['name']) && isset($data['pdf_file'][0]['tmp_name'])) {
            $data['pdf_file'] = $data['pdf_file'][0]['name'];
            $this->imageUploader = \Magento\Framework\App\ObjectManager::getInstance()
                ->get(\Digital\Brochure\FileUpload::class);
            $this->imageUploader->moveFileFromTmp($data['pdf_file']);
        } elseif (isset($data['pdf_file'][0]['pdf_file']) && !isset($data['pdf_file'][0]['tmp_name'])) {
            $data['pdf_file'] = $data['pdf_file'][0]['pdf_file'];
        } elseif (isset($data['pdf_file'][0]['name']) && !isset($data['pdf_file'][0]['tmp_name'])) {
            $data['pdf_file'] = $data['pdf_file'][0]['name'];
        } else {
            $data['pdf_file'] = null;
        }

        $this->dataPersistor->set('banner_data', $data);
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        //print_r($data);

        // data are save here
        try {
            $rowData = $this->mcommercebannerFactory->create();
            $rowData->setData($data);
            if (isset($data['brochure_id'])) {
                $rowData->setId($data['brochure_id']);
            }
            $rowData->save();

            $this->dataPersistor->clear('banner_data');
            $this->messageManager->addSuccess(__('Data has been successfully saved.'));
            if ($this->getRequest()->getParam('back')) {
                if ($this->getRequest()->getParam('back') == 'add') {
                    return $resultRedirect->setPath('brochure/index/add');
                } else {
                    return $resultRedirect->setPath(
                        'brochure/index/edit',
                        [
                            'brochure_id' => $rowData->getId(),
                            '_current' => true,
                        ]
                    );
                }
            }
        } catch (\Exception $e) {
            $this->messageManager->addException($e, __('Something went wrong while saving the data.'));
            return $resultRedirect->setPath('brochure/index/add');
        }
    }
}
