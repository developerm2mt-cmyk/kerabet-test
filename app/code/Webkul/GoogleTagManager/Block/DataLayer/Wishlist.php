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

namespace Webkul\GoogleTagManager\Block\DataLayer;

use Webkul\GoogleTagManager\Helper\Data as TagManagerHelper;

/**
 * Google Tag Manager Wishlist Block
 */
class Wishlist extends \Magento\Wishlist\Block\Customer\Wishlist
{
    /**
     * Google Tag Manager data
     *
     * @var \Webkul\GoogleTagManager\Helper\Data
     */
    private $tagManagerHelper = null;

    /**
     * @param TagManagerHelper $tagManagerHelper
     * @param \Magento\Catalog\Block\Product\Context $context
     * @param \Magento\Framework\App\Http\Context $httpContext
     * @param \Magento\Catalog\Helper\Product\ConfigurationPool $helperPool
     * @param \Magento\Customer\Helper\Session\CurrentCustomer $currentCustomer
     * @param \Magento\Framework\Data\Helper\PostHelper $postDataHelper
     * @param array $data
     */
    public function __construct(
        TagManagerHelper $tagManagerHelper,
        \Magento\Catalog\Block\Product\Context $context,
        \Magento\Framework\App\Http\Context $httpContext,
        \Magento\Catalog\Helper\Product\ConfigurationPool $helperPool,
        \Magento\Customer\Helper\Session\CurrentCustomer $currentCustomer,
        \Magento\Framework\Data\Helper\PostHelper $postDataHelper,
        array $data = []
    ) {
        $this->gtmHelper = $tagManagerHelper;
        parent::__construct(
            $context,
            $httpContext,
            $helperPool,
            $currentCustomer,
            $postDataHelper,
            $data
        );
    }

    /**
     * Add category data to datalayer
     *
     * @return $this
     */
    protected function _prepareLayout()
    {
        $gtmHelper = $this->gtmHelper;

        $gtmHelper->addVariable('event', 'impression');
    }

    /**
     * function to get datalayer name
     *
     * @return string
     */
    public function getDataLayerName()
    {
        return $this->gtmHelper->getDataLayerName();
    }

    /**
     * function to get datalayer
     *
     * @return array
     */
    public function getDataLayer()
    {
        $allowed = $this->gtmHelper->getEnhancedStatus('impressions') ;
        $allowed = explode(',', $allowed);
        if (!in_array('wishlist', $allowed)) {
            return '{}';
        }
        $this->getWishlistProducts();
        return $this->gtmHelper->getDataLayer();
    }

    /**
     * function to update datalayer for wishlist products
     *
     * @return void
     */
    public function getWishlistProducts()
    {
        $gtmHelper = $this->gtmHelper;
        $products = [];
       
        $collection = $this->getWishlistItems();
        foreach ($collection as $item) {
            $product = $item->getProduct();
            $price = $gtmHelper->formatPrice($product->getPrice());
            $products[] = [
                'id' => $product->getSku(),
                'name' => $product->getName(),
                'price' => $price,
                'list'  => 'Wishlist',
                'position' => $product->getCatIndexPosition()
            ];
        }
        $datalayer = $gtmHelper->getVariables();
        $datalayer['ecommerce']['impressions'] = $products;
        $datalayer['ecommerce']['currencyCode'] = $gtmHelper->getCurrentCurrencyCode();
        
        $gtmHelper->updateVariable($datalayer);
    }
}
