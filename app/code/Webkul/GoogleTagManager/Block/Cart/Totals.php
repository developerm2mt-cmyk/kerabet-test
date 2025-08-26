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

namespace Webkul\GoogleTagManager\Block\Cart;

use Webkul\GoogleTagManager\Helper\Data as TagManagerHelper;
use Magento\Catalog\Model\Product\Type;

/**
 * Cart Totals Block
 */
class Totals extends \Magento\Checkout\Block\Cart\Totals
{
    /**
     * Google Tag Manager data
     *
     * @var \Webkul\GoogleTagManager\Helper\Data
     */
    private $tagManagerHelper = null;

    /**
     * @param TagManagerHelper                                  $tagManagerHelper
     * @param \Magento\Framework\View\Element\Template\Context  $context
     * @param \Magento\Customer\Model\Session                   $customerSession
     * @param \Magento\Checkout\Model\Session                   $checkoutSession
     * @param \Magento\Sales\Model\Config                       $salesConfig
     * @param array                                             $layoutProcessors
     * @param array                                             $data
     */
    public function __construct(
        TagManagerHelper $tagManagerHelper,
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Sales\Model\Config $salesConfig,
        \Magento\Framework\App\ViewInterface $view,
        array $layoutProcessors = [],
        array $data = []
    ) {
        $this->tagManagerHelper = $tagManagerHelper;
        $this->view = $view;
        parent::__construct(
            $context,
            $customerSession,
            $checkoutSession,
            $salesConfig,
            $layoutProcessors,
            $data
        );
    }

    /**
     * Get Helper
     *
     * @return Webkul\GoogleTagManager\Helper\Data
     */
    public function getHelper()
    {
        return $this->tagManagerHelper;
    }

    /**
     * Add product data to datalayer
     *
     * @return $this
     */
    protected function _prepareLayout()
    {
        $gtmHelper = $this->getHelper();
        $gtmHelper->addVariable('event', 'checkout');
        $product = [];
        $qoute = $this->getQuote();
        $total = $qoute->getBaseGrandTotal();
        $items = $qoute->getAllVisibleItems();
        $currency = $qoute->getCurrency()->getBaseCurrencyCode();
        
        $datalayer = $gtmHelper->getVariables();
        foreach ($items as $item) {
            $categoryIds = $item->getProduct()->getCategoryIds();
            $categoryNames = $gtmHelper->getCategoryNames($categoryIds);
            $price = $gtmHelper->formatPrice($item->getPrice());
            $product[] = [
                'id' => $item->getSku(),
                'name' => $item->getName(),
                'price' => $price,
                'category' => $categoryNames,
                'qty'   => $item->getQty()
            ];
        }
        $datalayer['ecommerce'] = [
                    'checkout' => [
                        'products' => $product
                    ]
                ];
        $loadedHandles = $this->view->getLayout()->getUpdate()->getHandles();
        if (in_array('checkout_cart_index', $loadedHandles)) {
            $datalayer['ecommerce']['checkout']['actionField'] =
                   ['step' => 1, 'option' => 'Cart'];
        } else {
            $datalayer['ecommerce']['checkout']['actionField'] =
                   ['step' => 2, 'option' => 'Checkout'];
    
        }
        $gtmHelper->updateVariable($datalayer);
        return $this;
    }

    /**
     * functione to get datalayer name
     *
     * @return string
     */
    public function getDataLayerName()
    {
        return $this->getHelper()->getDataLayerName();
    }

    /**
     * function to get datalayer
     *
     * @return array
     */
    public function getDataLayer()
    {
        return $this->getHelper()->getDataLayer();
    }
}
