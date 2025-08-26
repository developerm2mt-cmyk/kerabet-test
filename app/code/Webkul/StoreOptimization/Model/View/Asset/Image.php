<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_StoreOptimization
 * @author    Webkul Software Private Limited
 * @copyright Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Webkul\StoreOptimization\Model\View\Asset;

use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Catalog\Model\Product\Media\ConfigInterface;
use Magento\Catalog\Model\View\Asset\Image as ImageModel;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\View\Asset\ContextInterface;
use Magento\PageCache\Model\Config as PageCacheConfig;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Class Image
 * Webkul\StoreOptimization\Model\View\Asset
 */
class Image extends ImageModel
{
    /**
     * @var \Webkul\StoreOptimization\Helper\Image
     */
    private $imageConfig;

    /**
     * @var ImageHelper
     */
    private $imageHelper;

    /**
     * @var StoreManagerInterface
     */
    private $storeManager;
    
    /**
     * Misc image params depend on size, transparency, quality, watermark etc.
     *
     * @var array
     */
    private $miscParams;

    /**
     * @var string
     */
    private $filePath;

    /**
     * @var \Webkul\StoreOptimization\Model\Converter\Adapter
     */
    protected $imageAdapter;

    /**
     * @var Magento\Framework\Registry
     */
    protected $registry;

    /**
     * @var ContextInterface
     */
    protected $myContext;

    /**
     * @var \Magento\Framework\Filesystem\Io\File
     */
    protected $file;

    /**
     * @var Magento\Framework\HTTP\Client\Curl
     */
    protected $curl;

    /**
     * @var ConfigInterface
     */
    protected $mediaConfig;

    /**
     * @var EncryptorInterface
     */
    protected $encryptor;

    /**
     * @var \Magento\MediaStorage\Service\ImageResize
     */
    protected $imageResize;

    /**
     * Init function
     *
     * @param ConfigInterface $mediaConfig
     * @param ContextInterface $context
     * @param EncryptorInterface $encryptor
     * @param \Webkul\StoreOptimization\Helper\Image $imageConfig
     * @param ImageHelper $imageHelper
     * @param StoreManagerInterface $storeManager
     * @param string $filePath
     * @param array $miscParams
     * @param \Webkul\StoreOptimization\Model\Converter\Adapter $imageAdapter
     * @param \Magento\Framework\Registry $registry
     * @param \Magento\Framework\Filesystem\Io\File $file
     * @param \Magento\Framework\HTTP\Client\Curl $curl
     * @param \Magento\MediaStorage\Service\ImageResize $imageResize
     */
    public function __construct(
        ConfigInterface $mediaConfig,
        ContextInterface $context,
        EncryptorInterface $encryptor,
        \Webkul\StoreOptimization\Helper\Image $imageConfig,
        ImageHelper $imageHelper,
        StoreManagerInterface $storeManager,
        $filePath,
        array $miscParams,
        \Webkul\StoreOptimization\Model\Converter\Adapter $imageAdapter,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Filesystem\Io\File $file,
        \Magento\Framework\HTTP\Client\Curl $curl,
        \Magento\MediaStorage\Service\ImageResize $imageResize
    ) {
        parent::__construct($mediaConfig, $context, $encryptor, $filePath, $miscParams);
        $this->imageConfig = $imageConfig;
        $this->imageHelper = $imageHelper;
        $this->storeManager = $storeManager;
        $this->filePath = $filePath;
        $this->miscParams = $miscParams;
        $this->imageAdapter = $imageAdapter;
        $this->registry = $registry;
        $this->myContext = $context;
        $this->file = $file;
        $this->curl = $curl;
        $this->imageResize = $imageResize;
    }

    /**
     * If module is disabled use original image
     *
     * @return string
     */
    public function getUrl()
    {
        if ($this->imageConfig->getIsImageOptimizationEnable() == false) {
            return parent::getUrl();
        }

        $originalImageUrl = $this->getOriginalImageUrl();
        $imagePath = $this->getPath();
        $cachePath = explode($this->myContext->getBaseUrl(), $originalImageUrl);
        $oiginalPath = $this->myContext->getPath().$cachePath[1];
        $destination = $this->getDestinationPath($imagePath);
        $imageFilePath = $this->getFilePath();
        try {
            /**
             * To make sure image exists in cache
             */
            $this->curl->get(parent::getUrl());
            //check if browser is not accepting webp
            if (!$this->imageConfig->isWebpSupportedInBrowser() &&
                $this->imageConfig->getImageCompressionType() == "webp"
            ) {
                throw new \Exception(__("Webp is not supported in this browser"));
            }
            // $this->imageResize->resizeFromImageName($imageFilePath);
            if (!$this->file->fileExists($destination)) {
                $options = $this->imageConfig->getImageOptions();
                $this->imageConfig->createLog($oiginalPath);
                $this->imageConfig->createLog($destination);
                $this->imageAdapter->convert(
                    $oiginalPath,
                    $destination,
                    $options,
                    $this->imageConfig->getImageCompressionType()
                );
                return $this->convertedImageUrl($originalImageUrl);
                
            } else {
                $this->imageConfig->createLog("file already exist: ".$originalImageUrl);
                return $this->convertedImageUrl($originalImageUrl);
            }
        } catch (LocalizedException $e) {
            $this->imageConfig->createLog($e);
            throw new LocalizedException(
                __($e->getMessage())
            );
        } catch (\Exception $e) {
            $this->imageConfig->createLog($e);
            return $originalImageUrl;
        }
    }
  
    /**
     * Get webp image url
     *
     * @param string $url
     * @return string
     */
    public function convertedImageUrl($url)
    {
        $urlArray = $this->file->getPathInfo($url);
        $imageExtension = $this->imageConfig->getImageCompressionType();
        return $urlArray['dirname']. DIRECTORY_SEPARATOR .$urlArray['filename'] .
        ".".$imageExtension;
    }

    /**
     * Get destinatio path
     *
     * @param string $path
     * @return string
     */
    public function getDestinationPath($path)
    {
        $imagePathParts = $this->file->getPathInfo($path);
        $imageExtension = $this->imageConfig->getImageCompressionType();
        return $imagePathParts['dirname']. DIRECTORY_SEPARATOR .$imagePathParts['filename'] .
        '.'.$imageExtension;
    }

    /**
     * Get original(jpg|png|gif) image url
     *
     * @return string
     */
    public function getOriginalImageUrl()
    {
        return parent::getUrl();
    }
}
