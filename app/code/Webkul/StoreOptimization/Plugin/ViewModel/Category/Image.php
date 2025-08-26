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
namespace Webkul\StoreOptimization\Plugin\ViewModel\Category;

use Magento\Store\Model\StoreManagerInterface;

class Image
{
    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var \Webkul\StoreOptimization\Helper\Image
     */
    protected $imageConfig;

    /**
     * @var \Webkul\StoreOptimization\Model\Converter\Adapter
     */
    protected $imageAdapter;

    /**
     * @var \Magento\Framework\Filesystem\Io\File
     */
    protected $file;

    /**
     * @var \Magento\Framework\Filesystem\DirectoryList
     */
    protected $dir;

    /**
     * Constructor
     *
     * @param StoreManagerInterface $storeManager
     * @param \Webkul\StoreOptimization\Helper\Image $imageConfig
     * @param \Webkul\StoreOptimization\Model\Converter\Adapter $imageAdapter
     * @param \Magento\Framework\Filesystem\Io\File $file
     * @param \Magento\Framework\Filesystem\DirectoryList $dir
     */
    public function __construct(
        StoreManagerInterface $storeManager,
        \Webkul\StoreOptimization\Helper\Image $imageConfig,
        \Webkul\StoreOptimization\Model\Converter\Adapter $imageAdapter,
        \Magento\Framework\Filesystem\Io\File $file,
        \Magento\Framework\Filesystem\DirectoryList $dir
    ) {
        $this->storeManager = $storeManager;
        $this->imageConfig = $imageConfig;
        $this->imageAdapter = $imageAdapter;
        $this->file = $file;
        $this->dir = $dir;
    }

    /**
     * After get url plugin
     *
     * @param \Magento\Catalog\ViewModel\Category\Image $image
     * @param string $result
     * @return string
     */
    public function afterGetUrl(\Magento\Catalog\ViewModel\Category\Image $image, $result)
    {
        if ($this->imageConfig->getIsImageOptimizationEnable() == false) {
            return $result;
        }

        $mediaUrl = $this->storeManager->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        $image = str_replace($mediaUrl, "", $result);
        $mediaDir = $this->dir->getPath('media') . '/';
        
        $imagePath = $mediaDir . $image;
        $destination = $this->getDestinationPath($imagePath);

        if (!$this->file->fileExists($destination)) {
            $options = $options = [
                'png' => [
                    'encoding' => $this->imageConfig->getImageEncoding(),
                    'near-lossless' => 60,
                    'quality' => $this->imageConfig->getImageQuality(),
                    'sharp-yuv' => true,
                ],
                'jpeg' => [
                    'encoding' => $this->imageConfig->getImageEncoding(),
                    'quality' => $this->imageConfig->getImageQuality(),
                    'auto-limit' => true,
                    'sharp-yuv' => true,
                ],
            ];
            try {
                $this->imageAdapter->convert(
                    $imagePath,
                    $destination,
                    $options,
                    $this->imageConfig->getImageCompressionType()
                );
                return $this->convertedImageUrl($result, $destination);
            } catch (\Exception $e) {
                $this->imageConfig->createLog($e);
                return $result;
            }
        } else {
            $this->imageConfig->createLog("file already exist: " . $destination);
            return $this->convertedImageUrl($result, $destination);
        }
    }

    /**
     * Get webp image url
     *
     * @param string $url
     * @param string $destination
     * @return string
     */
    public function convertedImageUrl($url, $destination)
    {
        $urlArray = $this->file->getPathInfo($url);
        if (isset($urlArray['dirname']) && isset($urlArray['filename'])) {
            $imageUrl = $urlArray['dirname']
            . DIRECTORY_SEPARATOR . $urlArray['filename']
            . "." . $this->imageConfig->getImageCompressionType();
            if (!$this->file->fileExists($destination)) {
                $imageUrl = $url;
            }
            return $imageUrl;
        }
        return "";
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

        $newPath = $imagePathParts['dirname'];
        $this->file->mkdir($newPath);
        return $newPath . DIRECTORY_SEPARATOR . $imagePathParts['filename'] .
        '.' . $this->imageConfig->getImageCompressionType();
    }
}
