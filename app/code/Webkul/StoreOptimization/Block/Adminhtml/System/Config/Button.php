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

namespace Webkul\StoreOptimization\Block\Adminhtml\System\Config;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\App\Filesystem\DirectoryList;

/**
 * Warm-up button
 *
 * Webkul\StoreOptimization\Block\Adminhtml\System\Config\Button
 */
class Button extends Field
{

    /**
     * @var string
     */
    protected $_template = 'Webkul_StoreOptimization::system/config/warmup-button.phtml';

    /**
     * @var Magento\Framework\App\Filesystem\DirectoryList
     */
    protected $directoryList;

    /**
     * @var Magento\Framework\Filesystem\Io\File
     */
    protected $file;

    /**
     * @var Magento\Framework\Filesystem\Driver\File
     */
    protected $driver;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Framework\App\Filesystem\DirectoryList $directoryList
     * @param \Magento\Framework\Filesystem\Io\File $file
     * @param \Magento\Framework\Filesystem\Driver\File $driver
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\App\Filesystem\DirectoryList $directoryList,
        \Magento\Framework\Filesystem\Io\File $file,
        \Magento\Framework\Filesystem\Driver\File $driver,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->file = $file;
        $this->directoryList = $directoryList;
        $this->driver = $driver;
    }

    /**
     * @inheritDoc
     */
    protected function _getElementHtml(AbstractElement $element)
    {
        return $this->_toHtml();
    }

    /**
     * Get Action Url
     *
     * @return string
     */
    public function getWarmUpUrl()
    {
        return $this->getUrl('sto/warmup');
    }

    /**
     * Get log clear url
     *
     * @return string
     */
    public function getClearWarmUpLogUrl()
    {
        return $this->getUrl('sto/warmup/clear');
    }

    /**
     * Get log refresh url
     *
     * @return string
     */
    public function getRefreshWarmUpLogUrl()
    {
        return $this->getUrl('sto/warmup/refreshlog');
    }

    /**
     * Get button html
     *
     * @return string
     */
    public function getButtonHtml()
    {
        $button = $this->getLayout()
        ->createBlock(\Magento\Backend\Block\Widget\Button::class)
        ->setData(['id' => 'warm-up-button', 'label' => __('Cache All Pages'),]);
        return $button->toHtml();
    }

    /**
     * Get warmup log
     *
     * @return string
     */
    public function getWarmupLog()
    {
        $dir = $this->directoryList;
        $logFile = $dir->getPath(DirectoryList::LOG).'/cache-warmup.log';
        if ($this->file->fileExists($logFile)) {
            return trim(
                htmlentities(
                    $this->driver->fileGetContents($logFile)
                ),
                "\t."
            );
        }

        return "";
    }
}
