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

use Magento\Catalog\Helper\Data as CatalogHelper;
use Magento\Framework\Data\Helper\PostHelper;
use Magento\Catalog\Model\Layer\Resolver;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Framework\Url\Helper\Data;

class Category extends \Magento\Catalog\Block\Product\ListProduct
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
     * @param \Magento\Framework\Registry $registry
     * @param CatalogHelper $catalogData
     * @param PostHelper $postDataHelper
     * @param Resolver $layerResolver
     * @param CategoryRepositoryInterface $categoryRepository
     * @param Data $urlHelper
     * @param \Webkul\GoogleTagManager\Helper\Data $gtmHelper
     * @param array $data
     */
    public function __construct(
        \Magento\Catalog\Block\Product\Context $context,
        \Magento\Framework\Registry $registry,
        CatalogHelper $catalogData,
        PostHelper $postDataHelper,
        Resolver $layerResolver,
        CategoryRepositoryInterface $categoryRepository,
        Data $urlHelper,
        \Webkul\GoogleTagManager\Helper\Data $gtmHelper,
        array $data = []
    ) {
        $this->catalogData = $catalogData;
        $this->coreRegistry = $registry;
        $this->gtmHelper = $gtmHelper;
        parent::__construct(
            $context,
            $postDataHelper,
            $layerResolver,
            $categoryRepository,
            $urlHelper,
            $data
        );
    }

    /**
     * Retrieve current category model object
     *
     * @return \Magento\Catalog\Model\Category
     */
    public function getCurrentCategory()
    {
        if (!$this->hasData('current_category')) {
            $this->setData('current_category', $this->coreRegistry->registry('current_category'));
        }
        return $this->getData('current_category');
    }

    /**
     * Add category data to datalayer
     *
     * @return $this
     */
    protected function _prepareLayout()
    {
        $gtmHelper = $this->gtmHelper;

        /**
         * @var $product \Magento\Catalog\Api\Data\ProductInterface
        */
        $category = $this->getCurrentCategory();

        if (!$category) {
            return;
        }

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
        if (!in_array('category', $allowed)) {
            return '{}';
        }
        $this->getCategoryProducts();
        return $this->gtmHelper->getDataLayer();
    }

    /**
     * function to update datalayer for category products
     *
     * @return void
     */
    public function getCategoryProducts()
    {
        $titleArray = [];
        $gtmHelper = $this->gtmHelper;

        $breadCrumbs = $this->catalogData->getBreadcrumbPath();
        $products = [];
        
        foreach ($breadCrumbs as $key => $breadCrumb) {
            if (strpos($key, 'category') === 0) {
                $titleArray[] = $breadCrumb['label'];
            }
        }
        $collection = $this->getLoadedProductCollection();
        foreach ($collection as $product) {
            $price = $gtmHelper->formatPrice($product->getPrice());
            $products[] = [
                'id' => $product->getSku(),
                'name' => $product->getName(),
                'price' => $price,
                'category' => end($titleArray),
                'list'  => 'Category',
                'position' => $product->getCatIndexPosition()
            ];
        }
        $datalayer = $gtmHelper->getVariables();
        $datalayer['ecommerce']['impressions'] = $products;
        $datalayer['ecommerce']['currencyCode'] = $gtmHelper->getCurrentCurrencyCode();
        
        $gtmHelper->updateVariable($datalayer);
        return $products;
    }
}
