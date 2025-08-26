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
namespace Webkul\StoreOptimization\Model\Converter;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\App\Filesystem\DirectoryList;
use WebPConvert\WebPConvert;
use Webkul\StoreOptimization\Model\JpegCompressor;

class Adapter
{
    /**
     * @var  \Webkul\StoreOptimization\Helper\Image
     */
    protected $imageHelper;

    /**
     * @var  \Magento\Framework\App\Filesystem\DirectoryList
     */
    protected $directoryList;

    /**
     * @var  \Magento\Framework\Module\Manager
     */
    protected $moduleManager;

    /**
     * @var  JpegCompressor
     */
    protected $jpegCompressor;

    /**
     * @var  \Magento\Framework\Filesystem\Io\File
     */
    protected $file;
    
    /**
     *
     * @param \Magento\Framework\Filesystem\Io\File $file
     * @param \Webkul\StoreOptimization\Helper\Image $imageHelper
     * @param \Magento\Framework\App\Filesystem\DirectoryList $directoryList
     * @param \Magento\Framework\Module\Manager $moduleManager
     * @param JpegCompressor $jpegCompressor
     */
    public function __construct(
        \Magento\Framework\Filesystem\Io\File $file,
        \Webkul\StoreOptimization\Helper\Image $imageHelper,
        \Magento\Framework\App\Filesystem\DirectoryList $directoryList,
        \Magento\Framework\Module\Manager $moduleManager,
        JpegCompressor $jpegCompressor
    ) {
        $this->file = $file;
        $this->imageHelper = $imageHelper;
        $this->directoryList = $directoryList;
        $this->moduleManager = $moduleManager;
        $this->jpegCompressor = $jpegCompressor;
    }
    
    /**
     * Convert image to webp
     *
     * @param string $imagePath
     * @param string $destination
     * @param array $options
     * @param string $type
     * @return void
     */
    public function convert($imagePath, $destination, $options, $type = "jpeg")
    {
        if ($type == 'webp' && $this->file->fileExists($imagePath)) {
            WebPConvert::convert($imagePath, $destination, $options);
        } elseif ($type == 'jpeg') {
            $this->jpegCompressor->convert($imagePath, $destination, ["quality" => $options["jpeg"]["quality"]]);
        }
        if ($this->moduleManager->isEnabled('Webkul_S3amazon')) {
            $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
            $s3storage = $objectManager->create(\Webkul\S3amazon\Model\MediaStorage\File\Storage\S3storage::class);
            $tempPath = ltrim($destination, $this->directoryList->getPath('media').'/');
            $s3storage->saveFile($tempPath);
        }
    }
}
