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
namespace Webkul\StoreOptimization\Model;

/**
 * To compress jpeg images
 *
 */
class JpegCompressor
{
    /**
     * @var \Webkul\StoreOptimization\Logger\Logger
     */
    protected $optimizerLogger;
    /**
     * @var \Magento\Framework\Filesystem\Io\File
     */
    protected $file;
    /**
     * @var \Magento\Framework\Filesystem\Driver\File
     */
    protected $fileDriver;

    /**
     * Constructor
     *
     * @param \Magento\Framework\Filesystem\Io\File $file
     * @param \Magento\Framework\Filesystem\Driver\File $fileDriver
     * @param \Webkul\StoreOptimization\Logger\Logger $optimizerLogger
     */
    public function __construct(
        \Magento\Framework\Filesystem\Io\File $file,
        \Magento\Framework\Filesystem\Driver\File $fileDriver,
        \Webkul\StoreOptimization\Logger\Logger $optimizerLogger
    ) {
        $this->optimizerLogger = $optimizerLogger;
        $this->file = $file;
        $this->fileDriver = $fileDriver;
    }
    /**
     * Convert image to jpeg
     *
     * @param string $imagePath
     * @param string $destination
     * @param array $options
     * @return void
     */
    public function convert($imagePath, $destination, $options = ['quality' => 60])
    {
        $quality = $options['quality'];
        try {
            $mimeType = $this->getMimeType($imagePath);
        } catch (\Exception $e) {
            $this->createLog("class JpegCompressor : " . $e->getMessage());
            $ext = $this->checkExtension($imagePath);
            $mimeType = $this->createMineManuallyOnExt($ext);
        }
        switch ($mimeType) {
            case "image/jpeg":
                $this->compressImageJpeg($imagePath, $destination, $quality);
                break;
            case "image/jpg":
                $this->compressImageJpeg($imagePath, $destination, $quality);
                break;
            case "image/png":
                $this->compressImagePng($imagePath, $destination, $quality);
                break;
        }
    }
    /**
     * Create mime on img ext
     *
     * @param string $ext
     * @return string
     */
    public function createMineManuallyOnExt($ext)
    {
        $mimeType = "";
        switch ($ext) {
            case "jpeg":
                $mimeType = "image/jpeg";
                break;
            case "jpg":
                $mimeType = "image/jpg";
                break;
            case "png":
                $mimeType = "image/png";
                break;
        }
        return $mimeType;
    }
    /**
     * Check image extension
     *
     * @param string $imagePath
     * @return string
     */
    public function checkExtension($imagePath)
    {
        if (str_contains($imagePath, '.png')) {
            return 'png';
        } elseif (str_contains($imagePath, '.jpg')) {
            return 'jpg';
        } elseif (str_contains($imagePath, '.jpeg')) {
            return 'jpeg';
        } elseif (str_contains($imagePath, '.webp')) {
            return 'webp';
        }
        return "";
    }

    /**
     * Get image mime type
     *
     * @param string $image
     * @return string
     */
    public function getMimeType($image)
    {
        if ($this->file->fileExists($image)) {
            $data = $this->fileDriver->fileGetContents($image);
            $info = getimagesizefromstring($data);
            return $info['mime'];
        }
        return "";
    }

    /**
     * Compress jpeg to low quality to reduce size
     *
     * @param string $source
     * @param string $destination
     * @param integer $quality
     * @return booelan
     */
    public function compressImageJpeg($source, $destination, $quality = 65)
    {
        // @codingStandardsIgnoreStart
        $image = imagecreatefromjpeg($source);
        imagejpeg($image, $destination, $quality);
        // @codingStandardsIgnoreEnd
        return true;
    }
    /**
     * Compress png image to jpeg
     *
     * @param string $source
     * @param string $destination
     * @param integer $quality
     * @return boolean
     */
    public function compressImagePng($source, $destination, $quality = 65)
    {
        // @codingStandardsIgnoreStart
        $image = imagecreatefrompng($source);
        imagealphablending($image, true);
        imagesavealpha($image, true);
        imagepng($image, $destination, 8);
        // @codingStandardsIgnoreEnd
        return true;
    }

    /**
     * Compress gif image to jpeg
     *
     * @param string $source
     * @param string $destination
     * @param integer $quality
     * @return boolean
     */
    public function compressImageGif($source, $destination, $quality = 65)
    {
        // @codingStandardsIgnoreStart
        $image = imagecreatefromgif($source);
        imagegif($image, $destination, $quality);
        // @codingStandardsIgnoreEnd
        return true;
    }

    /**
     * Compress image to webp
     *
     * @param string $source
     * @param string $destination
     * @param integer $quality
     * @return boolean
     */
    public function compressImageWebp($source, $destination, $quality = 65)
    {
        // @codingStandardsIgnoreStart
        $image = imagecreatefromwebp($source);
        imagewebp($image, $destination, $quality);
        // @codingStandardsIgnoreEnd
        return true;
    }
    /**
     * Create log
     *
     * @param mixed $log
     * @return void
     */
    public function createLog($log)
    {
        $this->optimizerLogger->info($log);
    }
}
