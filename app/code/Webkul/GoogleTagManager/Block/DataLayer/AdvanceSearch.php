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

use Magento\Catalog\Model\Layer\Resolver as LayerResolver;
use Magento\Framework\View\Element\Template\Context;
use Magento\CatalogSearch\Model\Advanced;
use Magento\Framework\UrlFactory;

class AdvanceSearch extends \Magento\CatalogSearch\Block\Advanced\Result
{
    /**
     * @var \Webkul\GoogleTagManager\Helper\Data
     */
    protected $gtmHelper;

    /**
     * @var \Magento\Catalog\Block\Product\ListProduct
     */
    protected $list;

    /**
     * @param Context $context
     * @param Advanced $catalogSearchAdvanced
     * @param LayerResolver $layerResolver
     * @param UrlFactory $urlFactory
     * @param \Webkul\GoogleTagManager\Helper\Data $gtmHelper
     * @param \Magento\Catalog\Block\Product\ListProduct $list
     * @param array $data
     */
    public function __construct(
        Context $context,
        Advanced $catalogSearchAdvanced,
        LayerResolver $layerResolver,
        UrlFactory $urlFactory,
        \Webkul\GoogleTagManager\Helper\Data $gtmHelper,
        \Magento\Catalog\Block\Product\ListProduct $list,
        array $data = []
    ) {
        $this->gtmHelper = $gtmHelper;
        $this->list = $list;
        parent::__construct(
            $context,
            $catalogSearchAdvanced,
            $layerResolver,
            $urlFactory,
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
     * functione to get datalayer name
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
        if (!in_array('advancesearch', $allowed)) {
            return '{}';
        }
        $this->getSearchProducts();
        return $this->gtmHelper->getDataLayer();
    }

    /**
     * function to update searched query products datalayer
     *
     * @return void
     */
    public function getSearchProducts()
    {
        $gtmHelper = $this->gtmHelper;
        $products = [];
        $collection = $this->_getProductCollection();
        foreach ($collection as $product) {
            $price = $gtmHelper->formatPrice($product->getPrice());
            $products[] = [
                'id' => $product->getSku(),
                'name' => $product->getName(),
                'price' => $price,
                'list'  => 'Search Results',
                'position' => $product->getCatIndexPosition()
            ];
        }
        $datalayer = $gtmHelper->getVariables();
        $datalayer['ecommerce']['impressions'] = $products;
        $datalayer['ecommerce']['currencyCode'] = $gtmHelper->getCurrentCurrencyCode();
        
        $gtmHelper->updateVariable($datalayer);
    }
}
