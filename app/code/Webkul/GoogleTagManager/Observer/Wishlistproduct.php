<?php
/**
 * Google Tag Manager
 *
 * @category  Webkul
 * @package   Webkul_GoogleTagManager
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */

namespace Webkul\GoogleTagManager\Observer;

use Magento\Framework\Event\ObserverInterface;

class Wishlistproduct implements ObserverInterface
{
    /**
     * @var \Webkul\Auction\Helper\Data
     */
    protected $_dataHelper;

    /**
     * @var \Magento\Catalog\Model\ProductFactory
     */
    protected $_product;

    /**
     * @var \Magento\Framework\Session\SessionManager
     */
    protected $_session;

    /**
     * @param \Magento\Framework\Session\SessionManager $session
     * @param \Webkul\Auction\Helper\Data               $dataHelper
     */
    public function __construct(
        \Webkul\GoogleTagManager\Helper\Data $dataHelper,
        \Magento\Catalog\Model\ProductFactory $product,
        \Magento\Framework\Session\SessionManager $session
    ) {
        $this->_dataHelper = $dataHelper;
        $this->_product = $product;
        $this->_session = $session;
    }

    /**
     * Sales quote add item event handler.
     *
     * @param  \Magento\Framework\Event\Observer $observer
     * @return $this
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $productId = $observer->getEvent()->getProduct()->getId();
        $product = $this->_product->create()->load($productId);
        $categoryIds = $product->getCategoryIds();
        $categoryNames = $this->_dataHelper->getCategoryNames($categoryIds);
        $addToWishlistData = [
                          'value' => $product->getFinalPrice(),
                          'currency' => $this->_dataHelper->getCurrentCurrencyCode(),
                          'content_name' => $product->getName(),
                          'content_type' => 'product',
                          'content_ids' => $product->getSku(),
                          'content_category' => $categoryNames
                          ];
        $this->_session->setPixelAddToWishlistData($addToWishlistData);
    }
}
