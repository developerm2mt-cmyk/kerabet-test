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
use Psr\Log\LoggerInterface as Logger;

class SalesQuoteRemoveItem implements ObserverInterface
{
    /**
     * @var \Webkul\Auction\Helper\Data
     */
    protected $_dataHelper;

    /**
     * @var \Magento\Checkout\Model\Session
     */
    protected $_checkoutSession;

    /**
     * @param \Magento\Framework\App\RequestInterface $request
     * @param \Webkul\Auction\Helper\Data             $dataHelper
     */
    public function __construct(
        \Webkul\GoogleTagManager\Helper\Data $dataHelper,
        \Magento\Checkout\Model\Session $checkoutSession
    ) {
        $this->_dataHelper = $dataHelper;
        $this->_checkoutSession = $checkoutSession;
    }

    /**
     * Sales quote add item event handler.
     *
     * @param  \Magento\Framework\Event\Observer $observer
     * @return $this
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $item = $observer->getEvent()->getData('quote_item');
        $categoryIds = $item->getProduct()->getCategoryIds();
        $categoryNames = $this->_dataHelper->getCategoryNames($categoryIds);
        
        $gtmData = [
                        'event' => 'removeFromCart',
                        'ecommerce' => [
                            'currencyCode' => $this->_dataHelper->getCurrentCurrencyCode(),
                            'remove' => [
                                'products' => [
                                    'name' => $item->getName(),
                                    'id' => $item->getSku(),
                                    'price' => $item->getProduct()->getPrice(),
                                    'category' => $categoryNames,
                                    'quantity' => $item->getQty()
                                ]
                            ]
                        ]
                    ];
        $this->_checkoutSession->setGTMRemoveFromCartData($gtmData);
    }
}
