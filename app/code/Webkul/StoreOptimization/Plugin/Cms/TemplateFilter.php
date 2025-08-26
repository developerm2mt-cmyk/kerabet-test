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
namespace Webkul\StoreOptimization\Plugin\Cms;

use Magento\Store\Model\StoreManagerInterface;

class TemplateFilter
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
     * Replace images with compressed images
     *
     * @param \Magento\Widget\Model\Template\Filter $subject
     * @param string $result
     * @return string
     */
    public function afterMediaDirectivae(
        \Magento\Cms\Model\Template\Filter $subject,
        $result
    ) {
        if ($this->imageConfig->getIsImageOptimizationEnable() == false) {
            return $result;
        } else {
            $mediaUrl = $this->storeManager->getStore()
                            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
            $image = str_replace($mediaUrl, "", $result);
            $mediaDir = $this->dir->getPath('media').'/';
            $imagePath = $mediaDir.$image;
            $destination = $this->getDestinationPath($imagePath);
            if (!$this->file->fileExists($destination) && $imagePath != $mediaDir) {
                $options = $this->imageConfig->getImageOptions();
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
            } elseif ($imagePath != $mediaDir) {
                $this->imageConfig->createLog("file already exist: ".$destination);
                return $this->convertedImageUrl($result, $destination);
            } else {
                return "";
            }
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
        $imageUrl = $urlArray['dirname'].DIRECTORY_SEPARATOR."comporessed_images"
        . DIRECTORY_SEPARATOR .$urlArray['filename']
        .".".$this->imageConfig->getImageCompressionType();
        if (!$this->file->fileExists($destination)) {
            $imageUrl = $url;
        }
        return $imageUrl;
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

        $newPath = $imagePathParts['dirname'].DIRECTORY_SEPARATOR."comporessed_images";
        $this->file->mkdir($newPath);
        return $newPath. DIRECTORY_SEPARATOR.$imagePathParts['filename'].
        '.'.$this->imageConfig->getImageCompressionType();
    }
}
