<?php
namespace Zdcs\Digital\Helper;

class ImageHelper extends \Magento\Framework\App\Helper\AbstractHelper
{

    public const XML_PATH_ENABLED = 'zdcs/missing_image/enabled';
    public const XML_PATH_RECEIVER_EMAIL = 'zdcs/missing_image/email';
    public const XML_PATH_EMAIL_TEMPLATE_FIELD = 'zdcs/missing_image/email_templates';
    public const XML_PATH_GENERAL_NAME = 'trans_email/ident_general/name';
    public const XML_PATH_GENERAL_EMAIL = 'trans_email/ident_general/email';
    public const XML_PATH_ERROR_RECEIVER_EMAIL = 'zdcs/error_section/email';
    public const XML_PATH_ERROR_EMAIL_TEMPLATE_FIELD = 'zdcs/error_section/email_templates';

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Translate\Inline\StateInterface $inlineTranslation,
        \Magento\Framework\Mail\Template\TransportBuilder $transportBuilder
    ) {
        $this->_scopeConfig = $context;
        parent::__construct($context);
        $this->_storeManager = $storeManager;
        $this->inlineTranslation = $inlineTranslation;
        $this->_transportBuilder = $transportBuilder;
    }

    public function getConfigValue($path, $storeId = '')
    {
        if ($storeId == '') {
            $storeId = $this->getStore()->getStoreId();
        }
        return $this->scopeConfig->getValue(
            $path,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    public function isEnabled()
    {
        return $this->getConfigValue(self::XML_PATH_ENABLED, $this->getStore()->getStoreId());
    }

    public function getMinimumQtyForNotify()
    {
        return $this->getConfigValue(self::XML_PATH_ENABLED_QTY_BELOWEd, $this->getStore()->getStoreId());
    }

    public function getStore()
    {
        return $this->_storeManager->getStore();
    }

    public function getTemplateId($xmlPath)
    {
        return $this->getConfigValue($xmlPath, $this->getStore()->getStoreId());
    }

    public function getSenderInfo()
    {
        return [
            'name' => $this->getConfigValue(self::XML_PATH_GENERAL_NAME, $this->getStore()->getStoreId()),
            'email' => $this->getConfigValue(self::XML_PATH_GENERAL_EMAIL, $this->getStore()->getStoreId()),
        ];
    }

    public function getReceiverInfo()
    {
        return [
            'name' => $this->getConfigValue(self::XML_PATH_GENERAL_NAME, $this->getStore()->getStoreId()),
            'email' => $this->getConfigValue(self::XML_PATH_RECEIVER_EMAIL, $this->getStore()->getStoreId()),
        ];
    }

    /*@codingStandardsIgnoreStart*/
    public function generateTemplate($emailTemplateVariables, $receiverInfo, $file = '')
    {
        $template = $this->_transportBuilder->setTemplateIdentifier($this->temp_id)
            ->setTemplateOptions(['area' => \Magento\Framework\App\Area::AREA_FRONTEND, 'store' => $this->getStore()->getId()])
            ->setTemplateVars(['data' => $emailTemplateVariables])
            ->setFrom($this->getSenderInfo())
            ->addTo($receiverInfo['email'], $receiverInfo['name']);
        if ($file && $file != '') {
            $template->addAttachment(file_get_contents($file), basename($file));
        }
        return $this;
    }
    /*@codingStandardsIgnoreEnd*/

    public function sendMissingImageNotification($emailTemplateVariables, $file = '')
    {
        $this->temp_id = $this->getTemplateId(self::XML_PATH_EMAIL_TEMPLATE_FIELD);
        $this->inlineTranslation->suspend();
        $this->generateTemplate($emailTemplateVariables, $this->getReceiverInfo(), $file);
        $transport = $this->_transportBuilder->getTransport();
        $transport->sendMessage();
        $this->inlineTranslation->resume();
        /* to us email */
        $this->inlineTranslation->suspend();
        $this->generateTemplate($emailTemplateVariables, [
            'name' => $this->getConfigValue(self::XML_PATH_GENERAL_NAME, $this->getStore()->getStoreId()),
            'email' => 'test10.23digital@gmail.com',
        ], $file);
        $transport = $this->_transportBuilder->getTransport();
        $transport->sendMessage();
        $this->inlineTranslation->resume();
        /******/
    }

    public function getErrorReceiver()
    {
        return [
            'name' => $this->getConfigValue(self::XML_PATH_GENERAL_NAME, $this->getStore()->getStoreId()),
            'email' => $this->getConfigValue(self::XML_PATH_ERROR_RECEIVER_EMAIL, $this->getStore()->getStoreId()),
        ];
    }

    public function sendSyncErrorNotification($emailTemplateVariables)
    {
        $this->temp_id = $this->getTemplateId(self::XML_PATH_ERROR_EMAIL_TEMPLATE_FIELD);
        $this->inlineTranslation->suspend();
        $this->generateTemplate($emailTemplateVariables, '', $this->getErrorReceiver());
        $transport = $this->_transportBuilder->getTransport();
        $transport->sendMessage();
        $this->inlineTranslation->resume();
    }
}
