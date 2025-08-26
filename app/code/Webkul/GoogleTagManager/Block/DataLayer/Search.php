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
use Magento\CatalogSearch\Helper\Data;
use Magento\Framework\View\Element\Template\Context;
use Magento\Search\Model\QueryFactory;

class Search extends \Magento\CatalogSearch\Block\Result
{
    /**
     * Catalog data
     *
     * @var Data
     */
    private $catalogData = null;

    /**
     * Core registry
     *
     * @var \Magento\Framework\Registry
     */
    private $coreRegistry = null;

    protected $compareHelper;

    /**
     * @param \Magento\Catalog\Block\Product\Context $context
     * @param LayerResolver $layerResolver
     * @param Data $catalogSearchData
     * @param QueryFactory $queryFactory
     * @param \Webkul\GoogleTagManager\Helper\Data $gtmHelper
     * @param array $data
     */
    public function __construct(
        Context $context,
        LayerResolver $layerResolver,
        Data $catalogSearchData,
        QueryFactory $queryFactory,
        \Webkul\GoogleTagManager\Helper\Data $gtmHelper,
        \Magento\Catalog\Block\Product\ListProduct $list,
        array $data = []
    ) {
        $this->gtmHelper = $gtmHelper;
        $this->list = $list;
        parent::__construct(
            $context,
            $layerResolver,
            $catalogSearchData,
            $queryFactory,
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
        if (!in_array('search', $allowed)) {
            return '{}';
        }
        $this->getSearchProducts();
        return $this->gtmHelper->getDataLayer();
    }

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

    public function getListBlock()
    {
        return $this->list;
    }
}
