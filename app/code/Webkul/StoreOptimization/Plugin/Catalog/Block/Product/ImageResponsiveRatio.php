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
namespace Webkul\StoreOptimization\Plugin\Catalog\Block\Product;

use Magento\Catalog\Block\Product\Image;

class ImageResponsiveRatio
{

    /**
     * @var Webkul\StoreOptimization\Helper\Image
     */
    protected $imageConfig;

    /**
     * @var Webkul\StoreOptimization\Helper\Data
     */
    protected $helper;

    /**
     * @var \Magento\Framework\Filesystem $filesystem
     */
    protected $_filesystem;

    /**
     * @var \Magento\Framework\Filesystem\Io\File $filesystemFile
     */
    protected $_filesystemFile;

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $_storeManager;

    /**
     * @var \Magento\Framework\App\Filesystem\DirectoryList $mediaDirectory
     */
    protected $_mediaDirectory;

    /**
     * @var \Magento\Framework\Image\Factory
     */
    protected $_imageFactory;

    /**
     * @var \Webkul\StoreOptimization\Model\Converter\Adapter
     */
    protected $imageAdapter;

    /**
     *
     * @param \Webkul\StoreOptimization\Helper\Image $imageConfig
     * @param \Webkul\StoreOptimization\Helper\Data $helper
     * @param \Magento\Framework\Filesystem $filesystem
     * @param \Magento\Framework\Filesystem\Io\File $filesystemFile
     * @param \Magento\Framework\Image\AdapterFactory $imageFactory
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     * @param \Webkul\StoreOptimization\Model\Converter\Adapter $imageAdapter
     */
    public function __construct(
        \Webkul\StoreOptimization\Helper\Image $imageConfig,
        \Webkul\StoreOptimization\Helper\Data $helper,
        \Magento\Framework\Filesystem $filesystem,
        \Magento\Framework\Filesystem\Io\File $filesystemFile,
        \Magento\Framework\Image\AdapterFactory $imageFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Webkul\StoreOptimization\Model\Converter\Adapter $imageAdapter
    ) {
        $this->imageConfig = $imageConfig;
        $this->helper = $helper;
        $this->_filesystem = $filesystem;
        $this->_filesystemFile = $filesystemFile;
        $this->_storeManager = $storeManager;
        $this->_imageFactory = $imageFactory;
        $this->imageAdapter = $imageAdapter;
    }

    /**
     * Adjust srcset if required
     *
     * @param Image $subject
     */
    public function beforeToHtml(Image $subject)
    {
        if ($this->imageConfig->getIsImageOptimizationEnable()) {
            $imageUrl = $subject->getData('image_url');
            $originalImageUrl = $subject->getData('original_image_url');

            $subject->setData(
                'custom_attributes',
                ["onerror" => "this.src='".$originalImageUrl."'"]
            );

        }
    }
    
    /**
     * Overwrite template file
     *
     * @param Image $subject
     * @param string $template
     * @return []
     */
    public function beforeSetTemplate(Image $subject, $template)
    {
        if ($template == "Magento_Catalog::product/image_with_borders.phtml") {
            return ["Webkul_StoreOptimization::catalog/product/image_with_borders.phtml"];
        } elseif ($template == "Magento_Catalog::product/image.phtml") {
            return ["Webkul_StoreOptimization::catalog/product/image.phtml"];
        } else {
            return [$template];
        }
    }

    /**
     * Get HTML
     *
     * @param Image $subject
     * @param \Closure $proceed
     * @return string
     */
    public function aroundToHtml(
        Image $subject,
        \Closure $proceed
    ) {
        if (!$this->helper->getIsLazyLoadingEnable()) {
            return $proceed();
        }
        
        $orgImageUrl = $subject->getImageUrl();
        $subject->setImageUrl($subject->getViewFileUrl("images/loader-2.gif"));
        $customAttributes = $subject->getCustomAttributes();
        $customAttributes['data-original'] = 'wk-data-original';

        $subject->setCustomAttributes($customAttributes);

        $result = $proceed();

        $find = [
            'img class="',
            'wk-data-original'
        ];

        $replace = [
            'img class="wk_lazy new-lazy ',
            sprintf("%s", $orgImageUrl),
        ];

        return str_replace($find, $replace, $result);
    }
}
