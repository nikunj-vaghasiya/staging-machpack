<?php

namespace Digital\Homebanner\Helper;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    public const XML_PATH_ENABLED = 'homebanner_section/general/enable';
    public const MOBILE_VALUE = 0;
    public const DESKTOP_VALUE = 1;
    public const TABLET_VALUE = 2;
    public const COMBINE_VALUE = 3;
    public const MOBILE_LABEL = "Mobile";
    public const DESKTOP_LABEL = "Desktop";
    public const TABLET_LABEL = "Tablet";
    public const COMBINE_LABEL = "Combine (Mobile,Tablet,Desktop)";

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Framework\App\RequestInterface $httpRequest
    ) {
        $this->request = $httpRequest;
        parent::__construct($context);
    }

    /**
     * Retrieve option array
     *
     * @return string[]
     */
    public function getOptionArray()
    {
        return [self::MOBILE_VALUE => self::MOBILE_LABEL, self::TABLET_VALUE => self::TABLET_LABEL,
            self::DESKTOP_VALUE => self::DESKTOP_LABEL, self::COMBINE_VALUE => self::COMBINE_LABEL];
    }

    public function isEnabled()
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
    public function checkDevice()
    {
        $userAgent = $this->request->getServer('HTTP_USER_AGENT');
        $nexus = strpos($userAgent, "Nexus");
        /*Mobile*/
        $iphone = strpos($userAgent, "iPhone");
        $android = strpos($userAgent, "Android");
        $mobile = strpos($userAgent, "Mobile");
        $palmpre = strpos($userAgent, "webOS");
        $berry = strpos($userAgent, "BlackBerry");
        $ipod = strpos($userAgent, "iPod");
        /*Tablet*/
        $ipad = strpos(strtolower($userAgent), "ipad");
        $playbook = strpos(strtolower($userAgent), "playbook");
        $kindle = strpos(strtolower($userAgent), "kindle");
        $tablet = strpos(strtolower($userAgent), "tablet");
        $macintosh = strpos(strtolower($userAgent), "macintosh");
        $iPadProAir = strpos(strtolower($userAgent), "os x 10_15");

        if ($iphone || ($android && $mobile && !$nexus) || $palmpre || $ipod || $berry == true) {
            return 1;
        } elseif ($ipad || ($macintosh && $iPadProAir) || ($android && $tablet && !$nexus) || $kindle || $playbook == true) {
            return 2;
        }
        return 0;
    }

    public function getMobileArray()
    {
        return [self::MOBILE_VALUE, self::COMBINE_VALUE];
    }

    public function getDesktopArray()
    {
        return [self::DESKTOP_VALUE, self::COMBINE_VALUE];
    }

    public function getTabletArray()
    {
        return [self::TABLET_VALUE, self::COMBINE_VALUE];
    }
}
