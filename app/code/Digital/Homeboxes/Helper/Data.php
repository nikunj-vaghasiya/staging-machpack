<?php

/**

 * Homeboxes data helper

 */

namespace Digital\Homeboxes\Helper;

use Magento\Framework\App\Filesystem\DirectoryList;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{

    public const MOBILE_VALUE = 0;
    public const DESKTOP_VALUE = 1;
    public const TABLET_VALUE = 2;
    public const COMBINE_VALUE = 3;
    public const MOBILE_LABEL = "Mobile";
    public const DESKTOP_LABEL = "Desktop";
    /*const TABLET_LABEL  = "Tablet";*/
    public const COMBINE_LABEL = "Combine (Tablet,Desktop)";
    /**
     * Path to store config where count of homeboxes posts per page is stored
     *
     * @var string
     */
    public const XML_PATH_ENABLE = "homeboxes/view/enabled";
    public const HOMEBOX_TITLE = "homeboxes/view/title";
    /**
     * Retrieve option array
     *
     * @return string[]
     */
    /**
     * Media path to extension images
     *
     * @var string
     */

    public const MEDIA_PATH = 'Homeboxes';
    /**
     * Maximum size for image in bytes
     * Default value is 1M
     *
     * @var int
     */
    public const MAX_FILE_SIZE = 1048576;
    /**
     * Manimum image height in pixels
     *
     * @var int
     */

    public const MIN_HEIGHT = 50;
    /**
     * Maximum image height in pixels
     *
     * @var int
     */

    public const MAX_HEIGHT = 800;
    /**
     * Manimum image width in pixels
     *
     * @var int
     */
    public const MIN_WIDTH = 50;
    /**
     * Maximum image width in pixels
     *
     * @var int
     */

    public const MAX_WIDTH = 1024;

    /**
     * Array of image size limitation
     *
     * @var array
     */

    protected $_imageSize = [
        'minheight' => self::MIN_HEIGHT,
        'minwidth' => self::MIN_WIDTH,
        'maxheight' => self::MAX_HEIGHT,
        'maxwidth' => self::MAX_WIDTH,
    ];

    /**
     * @var \Magento\Framework\Filesystem\Directory\WriteInterface
     */
    protected $mediaDirectory;
    /**
     * @var \Magento\Framework\Filesystem
     */
    protected $filesystem;
    /**
     * @var \Magento\Framework\HTTP\Adapter\FileTransferFactory
     */
    protected $httpFactory;
    /**
     * File Uploader
     *
     * @var \Magento\Core\Model\File\UploaderFactory
     */
    protected $_fileUploaderFactory;
    /**
     * File Uploader factory
     *
     * @var \Magento\Framework\Io\File
     */
    protected $_ioFile;
    /**
     * Store
     *
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $_storeManager;
    /**
     * @param \Magento\Framework\App\Helper\Context $context
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Framework\Filesystem $filesystem,
        \Magento\Framework\File\Size $fileSize,
        \Magento\Framework\HTTP\Adapter\FileTransferFactory $httpFactory,
        \Magento\MediaStorage\Model\File\UploaderFactory $fileUploaderFactory,
        \Magento\Framework\Filesystem\Io\File $ioFile,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\App\RequestInterface $httpRequest,
        \Magento\Framework\Image\Factory $imageFactory
    ) {
        $this->_scopeConfig = $scopeConfig;
        $this->filesystem = $filesystem;
        $this->mediaDirectory = $filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        $this->httpFactory = $httpFactory;
        $this->_fileUploaderFactory = $fileUploaderFactory;
        $this->_ioFile = $ioFile;
        $this->_storeManager = $storeManager;
        $this->request = $httpRequest;
        $this->_imageFactory = $imageFactory;
        parent::__construct($context);
    }

    /**
     * Remove Homeboxes item image by image filename
     *
     * @param string $imageFile
     * @return bool
     */

    public function getOptionArray()
    {
        return [self::MOBILE_VALUE => self::MOBILE_LABEL, self::DESKTOP_VALUE => self::DESKTOP_LABEL,
            self::COMBINE_VALUE => self::COMBINE_LABEL];
    }

    public function isEnabled()
    {
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE;
        return $this->scopeConfig->getValue(self::XML_PATH_ENABLE, $storeScope);
    }

    public function uniqueClassName($id)
    {

        $text = '';
        switch ($id) {
            case 1:
                $text = 'one';
                break;
            case 2:
                $text = 'two';
                break;
            case 3:
                $text = 'three';
                break;
            case 4:
                $text = 'four';
                break;
            case 5:
                $text = 'five';
                break;
            case 6:
                $text = 'six';
                break;
            case 7:
                $text = 'seven';
                break;
            case 8:
                $text = 'eight';
                break;
            default:
                $text = '';
                break;
        }
        return $text;
    }

    public function checkDevice()
    {
        $userAgent = $this->request->getServer('HTTP_USER_AGENT');
        /*Mobile*/

        $iphone = strpos($userAgent, "iPhone");
        $android = strpos($userAgent, "Android");
        $mobile = strpos($userAgent, "Mobile");
        $palmpre = strpos($userAgent, "webOS");
        $berry = strpos($userAgent, "BlackBerry");
        $ipod = strpos($userAgent, "iPod");

        /* Tablet*/

        $ipad = strpos(strtolower($userAgent), "ipad");
        $playbook = strpos(strtolower($userAgent), "playbook");
        $kindle = strpos(strtolower($userAgent), "kindle");
        $tablet = strpos(strtolower($userAgent), "tablet");
        if ($iphone || ($android && $mobile) || $palmpre || $ipod || $berry == true) {
            return 1;
        } elseif ($ipad || ($android && $tablet) || $kindle || $playbook == true) {
            return 2;
        }
        return 0;
    }

    public function getMobileArray()
    {
        return [self::MOBILE_VALUE];
    }

    public function getDesktopArray()
    {
        return [self::DESKTOP_VALUE, self::COMBINE_VALUE];
    }

    public function getTabletArray()
    {
        return [self::TABLET_VALUE, self::COMBINE_VALUE];
    }

    public function getDimension($id, $device)
    {

        $text = '';
        switch ($id) {
            case 1:
                if ($device == 'Desktop') {
                    $text = '<strong>Recommended Dimension:</strong> W236px * H150px';
                } elseif ($device == 'Mobile') {
                    $text = '<strong>Recommended Dimension:</strong> W236px * H150px';
                } elseif ($device == 'Tablet') {
                    $text = '<strong>Recommended Dimension:</strong> W236px * H150px';
                }
                break;
            case 2:
                if ($device == 'Desktop') {
                    $text = '<strong>Recommended Dimension:</strong> W290px * H184px';
                } elseif ($device == 'Mobile') {
                    $text = '<strong>Recommended Dimension:</strong> W290px * H184px';
                } elseif ($device == 'Tablet') {
                    $text = '<strong>Recommended Dimension:</strong> W290px * H184px';
                }
                break;
            case 3:
                if ($device == 'Desktop') {
                    $text = '<strong>Recommended Dimension:</strong> W290px * H184px';
                } elseif ($device == 'Mobile') {
                    $text = '<strong>Recommended Dimension:</strong> W290px * H184px';
                } elseif ($device == 'Tablet') {
                    $text = '<strong>Recommended Dimension:</strong> W290px * H184px';
                }
                break;

            case 4:
                if ($device == 'Desktop') {
                    $text = '<strong>Recommended Dimension:</strong> W310px * H205px';
                } elseif ($device == 'Mobile') {
                    $text = '<strong>Recommended Dimension:</strong> W310px * H205px';
                } elseif ($device == 'Tablet') {
                    $text = '<strong>Recommended Dimension:</strong> W310px * H205px';
                }
                break;

            case 5:
                if ($device == 'Desktop') {
                    $text = '<strong>Recommended Dimension:</strong> W181px * W181px';
                } elseif ($device == 'Mobile') {
                    $text = '<strong>Recommended Dimension:</strong> W181px * W181px';
                } elseif ($device == 'Tablet') {
                    $text = '<strong>Recommended Dimension:</strong> W181px * W181px';
                }
                break;

            case 6:
                if ($device == 'Desktop') {
                    $text = '<strong>Recommended Dimension:</strong> W186px * W186px';
                } elseif ($device == 'Mobile') {
                    $text = '<strong>Recommended Dimension:</strong> W186px * W186px';
                } elseif ($device == 'Tablet') {
                    $text = '<strong>Recommended Dimension:</strong> W186px * W186px';
                }
                break;

            case 7:
                if ($device == 'Desktop') {
                    $text = '<strong>Recommended Dimension:</strong> W198px * H178px';
                } elseif ($device == 'Mobile') {
                    $text = '<strong>Recommended Dimension:</strong> W198px * H178px';
                } elseif ($device == 'Tablet') {
                    $text = '<strong>Recommended Dimension:</strong> W198px * H178px';
                }
                break;

            default:
                if ($device == 'Desktop') {
                    $text = '<strong>Recommended Dimension:</strong> W186px * W186px';
                } elseif ($device == 'Mobile') {
                    $text = '<strong>Recommended Dimension:</strong> W186px * W186px';
                } elseif ($device == 'Tablet') {
                    $text = '<strong>Recommended Dimension:</strong> W186px * W186px';
                }
                break;
        }
        return $text;
    }
    public function removeImage($imageFile)
    {
        $io = $this->_ioFile;
        $io->open(['path' => $this->getBaseDir()]);
        if ($io->fileExists($imageFile)) {
            return $io->rm($imageFile);
        }
        return false;
    }

    /**
     * Return URL for resized Homeboxes Item Image
     *
     * @param Digital\Homeboxes\Model\Homeboxes $item
     * @param integer $width
     * @param integer $height
     * @return bool|string
     */

    public function resize(\Digital\Homeboxes\Model\Homeboxes $item, $width, $height = null)
    {
        if (!$item->getImage()) {
            return false;
        }

        if ($width < self::MIN_WIDTH || $width > self::MAX_WIDTH) {
            return false;
        }

        $width = (int) $width;
        if ($height != null) {
            if ($height < self::MIN_HEIGHT || $height > self::MAX_HEIGHT) {
                return false;
            }
            $height = (int) $height;
        }

        $imageFile = $item->getImage();
        $cacheDir = $this->getBaseDir() . '/' . 'cache' . '/' . $width;
        $cacheUrl = $this->getBaseUrl() . '/' . 'cache' . '/' . $width . '/';
        $io = $this->_ioFile;
        $io->checkAndCreateFolder($cacheDir);
        $io->open(['path' => $cacheDir]);
        if ($io->fileExists($imageFile)) {
            return $cacheUrl . $imageFile;
        }
        try {
            $image = $this->_imageFactory->create($this->getBaseDir() . '/' . $imageFile);
            $image->resize($width, $height);
            $image->save($cacheDir . '/' . $imageFile);
            return $cacheUrl . $imageFile;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Upload image and return uploaded image file name or false
     *
     * @throws Mage_Core_Exception
     * @param string $scope the request key for file
     * @return bool|string
     */

    public function uploadImage($scope)
    {

        $adapter = $this->httpFactory->create();
        $adapter->addValidator(new \Zend_Validate_File_ImageSize($this->_imageSize));
        $adapter->addValidator(
            new \Zend_Validate_File_FilesSize(['max' => self::MAX_FILE_SIZE])
        );

        if ($adapter->isUploaded($scope)) {
            // validate image
            if (!$adapter->isValid($scope)) {
                throw new \Magento\Framework\Model\Exception(__('Uploaded image is not valid.'));
            }
            $uploader = $this->_fileUploaderFactory->create(['fileId' => $scope]);
            $uploader->setAllowedExtensions(['jpg', 'jpeg', 'gif', 'png']);
            $uploader->setAllowRenameFiles(true);
            $uploader->setFilesDispersion(false);
            $uploader->setAllowCreateFolders(true);
            if ($uploader->save($this->getBaseDir())) {
                return $uploader->getUploadedFileName();
            }
        }
        return false;
    }
    /**
     * Return the base media directory for Homeboxes Item images
     *
     * @return string
     */

    public function getBaseDir()
    {
        $path = $this->filesystem->getDirectoryRead(
            DirectoryList::MEDIA
        )->getAbsolutePath(self::MEDIA_PATH);
        return $path;
    }

    /**
     * Return the Base URL for Homeboxes Item images
     *
     * @return string
     */

    public function getBaseUrl()
    {
        return $this->_storeManager->getStore()->getBaseUrl(
            \Magento\Framework\UrlInterface::URL_TYPE_MEDIA
        ) . '/' . self::MEDIA_PATH;
    }

    public function homeboxTitle()
    {
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE;
        return $this->scopeConfig->getValue(self::HOMEBOX_TITLE, $storeScope);
    }
    /**
     * Return the number of items per page
     * @return int
     */
}
