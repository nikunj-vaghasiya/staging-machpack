<?php
namespace Digital\Contactus\Controller\Index;

use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Exception\LocalizedException;

class Post extends \Magento\Framework\App\Action\Action
{
    public const XML_PATH_CUSTOMER_EMAIL = 'contactus/view/email_template';
    public const XML_PATH_ADMIN_EMAIL = 'contactus/view/admin_email';
    public const XML_PATH_EMAIL_SENDER = 'contact/email/sender_email_identity';

    public function __construct(
        Context $context,
        \Magento\Framework\Controller\ResultFactory $resultFactory,
        \Magento\Store\Model\StoreManagerInterface $StoreManagerInterface,
        \Digital\Contactus\Helper\Data $helperContactus,
        \Digital\Contactus\Model\Contactus $_contactusModel,
        \Magento\Directory\Model\Country $countryColFactory,
        \Zdcs\Digital\Helper\Data $_zdcsHelper,
        DataPersistorInterface $dataPersistor,
        \Digital\Contactus\Helper\Email $emailHelper
    ) {
        parent::__construct($context);
        $this->resultFactory = $resultFactory;
        $this->StoreManagerInterface = $StoreManagerInterface;
        $this->_contactusModel = $_contactusModel;
        $this->countryColFactory = $countryColFactory;
        $this->helperContactus = $helperContactus;
        $this->_zdcsHelper = $_zdcsHelper;
        $this->dataPersistor = $dataPersistor;
        $this->EmailHelper = $emailHelper;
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
            $this->dataPersistor->set('cont_form', $this->getRequest()->getParams());
        }

        $name = $this->getRequest()->getPost('name');
        $email = $this->getRequest()->getPost('email');
        $phone = $this->getRequest()->getPost('phone');
        $company = $this->getRequest()->getPost('company');
        $message = $this->getRequest()->getPost('message');
        $stores = $this->getRequest()->getPost('stores');

        try {

            /* chinese character */
            $customerDetailsArr = [$name, $email, $company, $message];
            if ($this->_zdcsHelper->getBadcharacter($customerDetailsArr)) {
                $resultRedirect->setUrl($this->_redirect->getRefererUrl());
                $this->messageManager->addError(__('Sorry, you are not allowed to place enquiry. please try later.'));
                return $resultRedirect;
            }
            if (($name && $this->_zdcsHelper->isNonEnglishString($name))
                || ($email && $this->_zdcsHelper->isNonEnglishString($email))
                || ($company && $this->_zdcsHelper->isNonEnglishString($company))
                || ($message && $this->_zdcsHelper->isNonEnglishString($message))
            ) {
                $resultRedirect->setUrl($this->_redirect->getRefererUrl());
                $this->messageManager->addError(__('Sorry, you are not allowed to place enquiry. please try later.'));
                return $resultRedirect;
            }
            /* chinese character */

            $error = false;
            date_default_timezone_set('Australia/Melbourne');
            $melbourne = date("Y-m-d H:i:s", time());

            if (!isset($post['name']) ||
                !\Laminas\Validator\StaticValidator::execute(trim($post['name']), 'NotEmpty') ||
                strlen(trim($post['name']))>55) {
                $error = true;
            }
            if (!isset($post['email']) || !\Laminas\Validator\StaticValidator::execute(trim($post['email']), 'EmailAddress')) {
                $error = true;
            }

            if (!empty($post['hidecaptcha']) || \Laminas\Validator\StaticValidator::execute(trim($post['hidecaptcha']), 'NotEmpty')) {
                $error = true;
            }
            if /* @codingStandardsIgnoreStart */($_SERVER['REQUEST_METHOD'] === 'POST') /* @codingStandardsIgnoreEnd */ {

                $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
                $recaptcha_secret = $this->helperContactus->Secretkey();
                if (isset($post['recaptcha_response'])) {
                    $recaptcha_response = $post['recaptcha_response'];
                } else {
                    $recaptcha_response = "";
                }

                /* @codingStandardsIgnoreStart */
                $recaptcha = file_get_contents($recaptcha_url . '?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
                $recaptcha = json_decode($recaptcha);

                if ($recaptcha->success == null || $recaptcha->success == '') {
                    throw new \Magento\Framework\Exception\LocalizedException(new \Magento\Framework\Phrase('Google reCaptcha authentication timeout.'));
                }
                /* @codingStandardsIgnoreEnd */
                /*if ($recaptcha->success == 1 && $recaptcha->score < 0.5) {
                    $error = true;
                }*/
            }
            /* @codingStandardsIgnoreStart */
            if ($error) {
                throw new \Exception();
            }
            /* @codingStandardsIgnoreEnd */

            $postObject = new \Magento\Framework\DataObject();
            $name = ucfirst($this->getRequest()->getPost('name'));
            $postObject->setData($post);
            $postObject->setData('name', $name);
            /****************************************************************/

            /* Receiver Detail  */
            $receiveremail = $this->helperContactus->Recipientemail();
            if (strpos($receiveremail, ', ') !== false) {
                $receiverInfoArr = [];
                $receiveremailAdmin = explode(', ', $receiveremail);
                /* @codingStandardsIgnoreStart */
                for ($i = 0; $i < count($receiveremailAdmin); $i++) {
                    $receiverInfoArr[$i] = ['name' => 'Contact Us', 'email' => $receiveremailAdmin[$i]];
                }
                /* @codingStandardsIgnoreEnd */
            } else {
                $receiverInfo = [
                    'name' => 'Contact Us',
                    'email' => $receiveremail,
                ];
            }

            $sendername = $this->helperContactus->GeneralName();
            $senderemail = $this->helperContactus->GeneralEmail();

            $senderInfo = [
                'name' => $sendername,
                'email' => $senderemail,
            ];

            /****************** Email Send Code start *****************************************************/
            $customerInfo = [
                'name' => $name,
                'email' => $email,
            ];

            $this->_contactusModel->setData('name', trim($name));
            $this->_contactusModel->setData('email', trim($email));
            $this->_contactusModel->setData('phone', trim($phone));
            $this->_contactusModel->setData('company', trim($company));
            $this->_contactusModel->setData('message', trim($message));
            $this->_contactusModel->setData('stores', trim($stores));

            /*Email to admin start*/
            if (strpos($receiveremail, ', ') !== false) {
                /* @codingStandardsIgnoreStart */
                for ($i = 0; $i < count($receiverInfoArr); $i++) {
                    $this->EmailHelper->contactEnquiryMailSendMethod($postObject, $senderInfo, $receiverInfoArr[$i]);
                }
                /* @codingStandardsIgnoreEnd */
            } else {
                $this->EmailHelper->contactEnquiryMailSendMethod($postObject, $senderInfo, $receiverInfo);
            }

            /*Email to admin end*/

            /*Email to customer start*/
            $this->EmailHelper->contactMailSendMethodToCustomer($postObject, $senderInfo, $customerInfo);
            /*Email to customer end*/
            /****************** End Send Code start *****************************************************/

            $this->_contactusModel->save();
            $this->messageManager
                ->addSuccess(__("Your Enquiry has been submitted and will be responded to as soon as possible."));
            $this->dataPersistor->clear('cont_form');
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            $this->dataPersistor->set('cont_form', $this->getRequest()->getParams());
            $this->messageManager->addError(__($e->getMessage()));
            $resultRedirect->setUrl($this->_redirect->getRefererUrl());
            return $resultRedirect;
        } /* @codingStandardsIgnoreStart */ catch (\Exception $e) /* @codingStandardsIgnoreEnd */ {
            $this->dataPersistor->set('cont_form', $this->getRequest()->getParams());
            $this->messageManager
                ->addError(__('We can\'t process your request right now. Sorry, that\'s all we know.'));
            /*$this->messageManager->addError($e->getMessage());*/
        }
        $resultRedirect->setUrl($this->_redirect->getRefererUrl());
        return $resultRedirect;
    }
}
