<?php
namespace Digital\Bookservice\Controller\Index;

use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Exception\LocalizedException;

class Post extends \Magento\Framework\App\Action\Action
{
    public const XML_PATH_CUSTOMER_EMAIL = 'bookservice/view/email_template';
    public const XML_PATH_ADMIN_EMAIL = 'bookservice/view/admin_email';
    public const XML_PATH_EMAIL_SENDER = 'Bookservice/email/sender_email_identity';

    public function __construct(
        Context $context,
        \Magento\Framework\Controller\ResultFactory $resultFactory,
        \Magento\Store\Model\StoreManagerInterface $StoreManagerInterface,
        \Digital\Bookservice\Helper\Data $helperBookservice,
        \Digital\Bookservice\Model\Bookservice $_bookserviceModel,
        \Magento\Directory\Model\Country $countryColFactory,
        \Zdcs\Digital\Helper\Data $_zdcsHelper,
        DataPersistorInterface $dataPersistor,
        \Digital\Bookservice\Helper\Email $emailHelper,
        \Magento\Framework\App\RequestInterface $httpRequest
    ) {
        parent::__construct($context);
        $this->resultFactory = $resultFactory;
        $this->StoreManagerInterface = $StoreManagerInterface;
        $this->_bookserviceModel = $_bookserviceModel;
        $this->countryColFactory = $countryColFactory;
        $this->helperBookservice = $helperBookservice;
        $this->_zdcsHelper = $_zdcsHelper;
        $this->dataPersistor = $dataPersistor;
        $this->EmailHelper = $emailHelper;
        $this->request = $httpRequest;
    }
    public function execute()
    {

        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        $post = $this->getRequest()->getPostValue();

        if (!$post) {
            $this->_redirect('*/*/');
            return;
        }

        if ($post) {
            $this->dataPersistor->set('bookservice_form', $this->getRequest()->getParams());
        }

        $name = $this->getRequest()->getPost('name');
        $email = $this->getRequest()->getPost('email');
        $phone = $this->getRequest()->getPost('phone');
        $message = $this->getRequest()->getPost('message');
        $stores = $this->getRequest()->getPost('stores');
        $enquiryType = $this->getRequest()->getPost('enquiry_type');
        $companyName = $this->getRequest()->getPost('company_name');

        try {

            /* chinese character */
            $customerDetailsArr = [$name, $email, $message];
            if ($this->_zdcsHelper->getBadcharacter($customerDetailsArr)) {
                $resultRedirect->setUrl($this->_redirect->getRefererUrl());
                $this->messageManager->addError(__('Sorry, you are not allowed to book a service. please try later.'));
                return $resultRedirect;
            }
            if (($name && $this->_zdcsHelper->isNonEnglishString($name)) ||
                ($email && $this->_zdcsHelper->isNonEnglishString($email)) ||
                ($message && $this->_zdcsHelper->isNonEnglishString($message))
            ) {
                $resultRedirect->setUrl($this->_redirect->getRefererUrl());
                $this->messageManager->addError(__('Sorry, you are not allowed to book a service. please try later.'));
                return $resultRedirect;
            }
            /* chinese character */

            $error = false;
            date_default_timezone_set('Australia/Melbourne');
            $melbourne = date("Y-m-d H:i:s", time());

            if (!isset($post['name']) || !\Laminas\Validator\StaticValidator::execute(trim($post['name']), 'NotEmpty')) {
                $error = true;
            }
            if (!isset($post['email']) || !\Laminas\Validator\StaticValidator::execute(trim($post['email']), 'EmailAddress')) {
                $error = true;
            }

            if (!empty($post['hidecaptcha']) || \Laminas\Validator\StaticValidator::execute(trim($post['hidecaptcha']), 'NotEmpty')) {
                $error = true;
            }

            $requestMethod = $this->request->getServer('REQUEST_METHOD');
            if ($requestMethod === 'POST') {

                $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
                $recaptcha_secret = $this->helperBookservice->Secretkey();
                $recaptcha_response = $post['recaptcha_response'];

                /*@codingStandardsIgnoreStart*/
                $recaptcha = file_get_contents($recaptcha_url . '?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
                $recaptcha = json_decode($recaptcha);
                /*@codingStandardsIgnoreEnd*/

                if ($recaptcha->success == null || $recaptcha->success == '') {
                    throw new \Magento\Framework\Exception\LocalizedException(
                        new \Magento\Framework\Phrase('Google reCaptcha authentication timeout.')
                    );
                }
                /*if ($recaptcha->success == 1 && $recaptcha->score < 0.5) {
                    $error = true;
                }*/
            }

            if ($error) {
                throw new \Magento\Framework\Validator\Exception();
            }

            $postObject = new \Magento\Framework\DataObject();
            $name = ucfirst($this->getRequest()->getPost('name'));
            $postObject->setData($post);
            $postObject->setData('name', $name);
            /****************************************************************/

            /* Receiver Detail  */
            $receiveremail = $this->helperBookservice->Recipientemail();
            if (strpos($receiveremail, ', ') !== false) {
                $receiverInfoArr = [];
                $receiverAdminCount = explode(', ', $receiveremail);
                $receiveremailAdmin = count($receiverAdminCount);
                for ($i = 0; $i < $receiveremailAdmin; $i++) {
                    $receiverInfoArr[$i] = ['name' => 'Bookservice', 'email' => $receiveremailAdmin[$i]];
                }
            } else {
                $receiverInfo = [
                    'name' => 'Bookservice',
                    'email' => $receiveremail,
                ];
            }

            $sendername = $this->helperBookservice->GeneralName();
            $senderemail = $this->helperBookservice->GeneralEmail();

            $senderInfo = [
                'name' => $sendername,
                'email' => $senderemail,
            ];

            /****************** Email Send Code start *****************************************************/
            $customerInfo = [
                'name' => $name,
                'email' => $email,
            ];

            $this->_bookserviceModel->setData('name', trim($name));
            $this->_bookserviceModel->setData('email', trim($email));
            $this->_bookserviceModel->setData('phone', trim($phone));
            $this->_bookserviceModel->setData('message', trim($message));
            $this->_bookserviceModel->setData('stores', trim($stores));
            $this->_bookserviceModel->setData('enquiry_type', $enquiryType);
            $this->_bookserviceModel->setData('company_name', $companyName);

            /*Email to admin start*/
            /*@codingStandardsIgnoreStart*/
            if (strpos($receiveremail, ', ') !== false) {
                for ($i = 0; $i < count($receiverInfoArr); $i++) {
                    /*@codingStandardsIgnoreEnd*/
                    $this->EmailHelper->bookServiceMailSendMethod($postObject, $senderInfo, $receiverInfoArr[$i]);
                }
            } else {
                $this->EmailHelper->bookServiceMailSendMethod($postObject, $senderInfo, $receiverInfo);
            }

            /*Email to admin end*/

            /*Email to customer start*/
            $this->EmailHelper->bookServiceMailSendMethodToCustomer($postObject, $senderInfo, $customerInfo);
            /*Email to customer end*/
            /****************** End Send Code start *****************************************************/

            $this->_bookserviceModel->save();
            $this->messageManager->addSuccess(__(
                "Your service has been booked and will be responded to as soon as possible."
            ));
            $this->dataPersistor->clear('bookservice_form');
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            $this->dataPersistor->set('bookservice_form', $this->getRequest()->getParams());
            $this->messageManager->addError(__($e->getMessage()));
            $resultRedirect->setUrl($this->_redirect->getRefererUrl());
            return $resultRedirect;
        } /*@codingStandardsIgnoreStart*/ catch (\Exception $e) {
            $this->dataPersistor->set('bookservice_form', $this->getRequest()->getParams());
            $this->messageManager->addError(__(
                'We can\'t process your request right now. Sorry, that\'s all we know.'
            ));
            $this->messageManager->addError($e->getMessage());
        }
        /*@codingStandardsIgnoreEnd*/
        $resultRedirect->setUrl($this->_redirect->getRefererUrl());
        return $resultRedirect;
    }
}
