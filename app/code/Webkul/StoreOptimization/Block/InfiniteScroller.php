<?php
/**
 * Webkul Software.
 *
 * @category   Webkul
 * @package    Webkul_StoreOptimization
 * @author     Webkul Software Private Limited
 * @copyright Webkul Software Private Limited (https://webkul.com)
 * @license    https://store.webkul.com/license.html
 */

namespace Webkul\StoreOptimization\Block;

class InfiniteScroller extends \Magento\Framework\View\Element\Template
{

    /**
     * @var \Webkul\StoreOptimization\Helper\Data
     */
    protected $_helper;

    /**
     * @var \Webkul\StoreOptimization\Helper\Image
     */
    protected $imageConfig;

    /**
     *
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Webkul\StoreOptimization\Helper\Data $helper
     * @param \Webkul\StoreOptimization\Helper\Image $imageConfig
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Webkul\StoreOptimization\Helper\Data $helper,
        \Webkul\StoreOptimization\Helper\Image $imageConfig,
        array $data = []
    ) {
        $this->_helper = $helper;
        $this->imageConfig = $imageConfig;
        parent::__construct($context, $data);
    }

    /**
     * Get current toolbar from block
     *
     * @return Magento\Catalog\Block\Product\ProductList\Toolbar
     */
    public function getCurrentPager()
    {
        return $this->getLayout()->getBlock('product_list_toolbar_pager');
    }

    /**
     * Can show insection observer on the page
     *
     * @return boolean
     */
    public function canDisplay()
    {
        return $this->_helper->getIsScrollerEnable();
    }

    /**
     * Render block HTML
     *
     * @return string
     */
    protected function _toHtml()
    {
        if (!$this->canDisplay()) {
            return '';
        }
        return parent::_toHtml();
    }

    /**
     * Is lazyload enbled
     *
     * @return boolean
     */
    public function isLazyLoadEnabled()
    {
        return (int)$this->_helper->getIsLazyLoadingEnable();
    }

    /**
     * Is webp supported check
     *
     * @return boolean
     */
    public function isWebpSupported()
    {
        return $this->imageConfig->isWebpSupportedInBrowser();
    }
}
