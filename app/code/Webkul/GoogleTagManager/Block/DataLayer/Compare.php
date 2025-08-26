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
 * Google Tag Manager Page Block
 */
class Compare extends \Magento\Catalog\Block\Product\Compare\ListCompare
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
     * @param \Magento\Framework\Url\EncoderInterface $urlEncoder
     * @param \Magento\Catalog\Model\ResourceModel\Product\Compare\Item\CollectionFactory $itemCollectionFactory
     * @param \Magento\Catalog\Model\Product\Visibility $catalogProductVisibility
     * @param \Magento\Customer\Model\Visitor $customerVisitor
     * @param \Magento\Framework\App\Http\Context $httpContext
     * @param \Magento\Customer\Helper\Session\CurrentCustomer $currentCustomer
     * @param array $data
     */
    public function __construct(
        TagManagerHelper $tagManagerHelper,
        \Magento\Catalog\Block\Product\Context $context,
        \Magento\Framework\Url\EncoderInterface $urlEncoder,
        \Magento\Catalog\Model\ResourceModel\Product\Compare\Item\CollectionFactory $itemCollectionFactory,
        \Magento\Catalog\Model\Product\Visibility $catalogProductVisibility,
        \Magento\Customer\Model\Visitor $customerVisitor,
        \Magento\Framework\App\Http\Context $httpContext,
        \Magento\Customer\Helper\Session\CurrentCustomer $currentCustomer,
        array $data = []
    ) {
        $this->gtmHelper = $tagManagerHelper;
        parent::__construct(
            $context,
            $urlEncoder,
            $itemCollectionFactory,
            $catalogProductVisibility,
            $customerVisitor,
            $httpContext,
            $currentCustomer,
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
        if (!in_array('compare', $allowed)) {
            return '{}';
        }
        $this->getCompareProducts();
        return $this->gtmHelper->getDataLayer();
    }

    /**
     * function to update datalayer for compare products
     *
     * @return void
     */
    public function getCompareProducts()
    {
        $gtmHelper = $this->gtmHelper;
        $products = [];
       
        $collection = $this->getItems();
        foreach ($collection as $item) {
            $price = $gtmHelper->formatPrice($item->getPrice());
            $products[] = [
                'id' => $item->getSku(),
                'name' => $item->getName(),
                'price' => $price,
                'list'  => 'Compare',
            ];
        }
        $datalayer = $gtmHelper->getVariables();
        $datalayer['ecommerce']['impressions'] = $products;
        $datalayer['ecommerce']['currencyCode'] = $gtmHelper->getCurrentCurrencyCode();
        
        $gtmHelper->updateVariable($datalayer);
    }
}
