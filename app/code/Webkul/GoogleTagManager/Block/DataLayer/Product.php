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

use Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Model\Product\Type;
use Magento\Catalog\Api\ProductRepositoryInterface;

class Product extends \Magento\Catalog\Block\Product\AbstractProduct
{
    /**
     * Catalog data
     *
     * @var Data
     */
    private $catalogHelper = null;

    /**
     * @param Context $context
     * @param \Webkul\GoogleTagManager\Helper\Data $gtmHelper
     * @param array $data
     */
    public function __construct(
        Context $context,
        ProductRepositoryInterface $productRepositoryInterface,
        \Webkul\GoogleTagManager\Helper\Data $gtmHelper,
        array $data = []
    ) {
        $this->catalogHelper = $context->getCatalogHelper();
        $this->productRepositoryInterface = $productRepositoryInterface;
        $this->gtmHelper = $gtmHelper;
        parent::__construct($context, $data);
        $this->gtmHelper->init();
    }

    /**
     * Add product data to datalayer
     *
     * @return $this
     */
    protected function _prepareLayout()
    {
        $gtmHelper = $this->gtmHelper;
        $gtmHelper->addVariable('event', 'productDetails');
        $products = [];
        /**
         * @var $product \Magento\Catalog\Api\Data\ProductInterface
        */
        $product = $this->getProduct();

        if (!$product) {
            return $this;
        }

        $titleArray = [];
        $breadCrumbs = $this->catalogHelper->getBreadcrumbPath();
        foreach ($breadCrumbs as $key => $breadCrumb) {
            if (strpos($key, 'category') === 0) {
                $titleArray[] = $breadCrumb['label'];
            }
        }
        
        $price = $product->getTypeId() == Type::TYPE_SIMPLE ? $gtmHelper->formatPrice($product->getPrice())
                                    : $gtmHelper->formatPrice($product->getFinalPrice());
        $datalayer = $gtmHelper->getVariables();
        $datalayer['ecommerce'] = [
                    'detail' => [
                        'products' => [
                            'id' => $product->getSku(),
                            'name' => $product->getName(),
                            'price' => $price,
                            'category' => implode(',', $titleArray)
                        ]
                    ]
                ];
        $allowed = $this->gtmHelper->getEnhancedStatus('impressions') ;
        $allowed = explode(',', $allowed);
        if (in_array('related', $allowed)) {
            $relatedProducts = $product->getRelatedProducts();
            if (!empty($relatedProducts)) {
                foreach ($relatedProducts as $relatedProduct) {
                    $relatedPro = $this->productRepositoryInterface->getById($relatedProduct->getId());
                    $products[] = [
                        'id' => $relatedPro->getSku(),
                        'name' => $relatedPro->getName(),
                        'price' => $relatedPro->getPrice(),
                        'list'  => 'Related Products',
                    ];
                }
            }
        }

        if (in_array('upsell', $allowed)) {
            $upsellProducts = $product->getUpSellProducts();
            if (!empty($upsellProducts)) {
                foreach ($upsellProducts as $upsellProduct) {
                    $upsellPro = $this->productRepositoryInterface->getById($upsellProduct->getId());
                    $products[] = [
                        'id' => $upsellPro->getSku(),
                        'name' => $upsellPro->getName(),
                        'price' =>  $upsellPro->getPrice(),
                        'list'  => 'UpSell Products',
                    ];
                }
            }
        }
        if (!empty($products)) {
            $datalayer['ecommerce']['impressions'] = $products;
        }
        $gtmHelper->updateVariable($datalayer);
        return $this;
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
        return $this->gtmHelper->getDataLayer();
    }
}
