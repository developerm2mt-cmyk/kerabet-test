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

class Checkout extends \Magento\Catalog\Block\Product\AbstractProduct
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
        \Webkul\GoogleTagManager\Helper\Data $gtmHelper,
        array $data = []
    ) {
        $this->catalogHelper = $context->getCatalogHelper();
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
