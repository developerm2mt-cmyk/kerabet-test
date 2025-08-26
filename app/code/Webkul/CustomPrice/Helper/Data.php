<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_CustomPrice
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Webkul\CustomPrice\Helper;

use Magento\Framework\App\Helper\Context;
use Magento\Catalog\Api\ScopedProductTierPriceManagementInterface;
use Magento\Catalog\Helper\Data as TaxHelper;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{

    /**
     * @var  \Magento\Store\Model\StoreManagerInterface
     */
    public $storeManager;

    /**
     * @var \Magento\Customer\Model\SessionFactory $customerSession
     */
    public $customerSession;

    /**
     * @var \Magento\Framework\Serialize\Serializer\Json $serializer
     */
    public $serializer;

    /**
     * @var \Magento\Framework\Pricing\PriceCurrencyInterface $priceCurrency
     */
    public $priceCurrency;

    /**
     * @var \Magento\Catalog\Model\ProductRepository $productRepository
     */
    public $productRepository;

    /**
     * @var TaxHelper
     */
    protected $taxHelper;

    /**
     * @var ScopedProductTierPriceManagementInterface
     */
    private $tierPrice;

    /**
     * @param Context $context
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     * @param \Magento\Customer\Model\SessionFactory $customerSession
     * @param \Magento\Framework\Serialize\Serializer\Json $serializer
     * @param \Magento\Framework\Pricing\PriceCurrencyInterface $priceCurrency
     * @param \Magento\Catalog\Model\ProductRepository $productRepository
     * @param ScopedProductTierPriceManagementInterface $tierPrice
     * @param TaxHelper $taxHelper
     */
    public function __construct(
        Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Customer\Model\SessionFactory $customerSession,
        \Magento\Framework\Serialize\Serializer\Json $serializer,
        \Magento\Framework\Pricing\PriceCurrencyInterface $priceCurrency,
        \Magento\Catalog\Model\ProductRepository $productRepository,
        ScopedProductTierPriceManagementInterface $tierPrice,
        TaxHelper $taxHelper
    ) {
        $this->storeManager = $storeManager;
        $this->customerSession = $customerSession;
        $this->serializer = $serializer;
        $this->priceCurrency = $priceCurrency;
        $this->productRepository = $productRepository;
        $this->tierPrice = $tierPrice;
        $this->taxHelper = $taxHelper;
        parent::__construct($context);
    }
   
    /**
     * Convert and format price in current store
     *
     * @param float|int $price
     * @return float
     */
    public function convertAndFormat($price = 0)
    {
        return $this->priceCurrency->convertAndFormat($price);
    }

    /**
     * Get product details by product id
     *
     * @param int $productId
     * @return \Magento\Catalog\Model\Product
     */
    public function getProduct($productId)
    {
        $editMode = false;
        $storeId = $this->storeManager->getStore()->getId();
        return $this->productRepository->getById($productId, $editMode, $storeId);
    }

    /**
     * Get price list of product
     *
     * @param int $productId
     * @return string
     */
    public function getPriceList($productId)
    {
        $priceList = 0;
        if (!isset($productId)) {
            return 0;
        }
        $product = $this->getProduct($productId);
        $resource = $product->getResource();
        $storeId = $this->storeManager->getStore()->getId();
        if (!$product->hasData("precio_lista")) {
            $symbol = $this->priceCurrency->getCurrencySymbol();
            return $symbol.$priceList;
        }
        $priceList = $resource->getAttributeRawValue($productId, 'precio_lista', $storeId);
        $convertPriceList = $this->convertAndFormat($priceList);
        return $convertPriceList;
    }

    /**
     * Get Tier price by the customer group
     * 
     * @param string $sku
     * @return ProductTierPriceInterface
     */
    public function getTierPrice($sku, $productId)
    {
        $customerGroupId = $this->getCustomerDetails()->getGroupId();
        $tierPrice = $this->tierPrice->getList($sku, $customerGroupId);
        $price = 0;
        foreach ($tierPrice as $tP) {
            $price = $tP['value'];
            break;
        }
        $product = $this->getProduct($productId);
        $priceInclTax = $this->taxHelper->getTaxPrice($product, $price, true);
        $convertPriceList = $this->convertAndFormat($priceInclTax);
        return $convertPriceList;
    }

    /**
     * Get customer id of current customer
     *
     * @return \Magento\Customer\Model\SessionFactory
     */
    public function getCustomerDetails()
    {
        return $this->customerSession->create()->getCustomer();
    }
    
    /**
     * Get customer id of current customer
     *
     * @return array
     */
    public function getTierPricesBundle($productId)
    {
        $max = 0;
        $maxProductId = 0;
        $min = 0;
        $minProductId = 0;
        $childProductIds = [];
        $childProductSpecial = [];
        $symbol = $this->priceCurrency->getCurrencySymbol();
        $tierPrices = ["is_max" => 0, "max" => $symbol.$max,
                        "is_min" => 0, "min" => $symbol.$min
                    ];
        try {
            if (!isset($productId)) {
                return 0;
            }
            $productBundle = $this->getProduct($productId);
            if ($productBundle->getTypeId() !== "bundle") {
                return $tierPrices;
            }
            
            $selectionCollection = $productBundle->getTypeInstance(true)
                ->getSelectionsCollection(
                    $productBundle->getTypeInstance(true)->getOptionsIds($productBundle),
                    $productBundle
                );

            $qty = 0;
            $priceArr = [];
            foreach ($selectionCollection as $proselection) {
                $sku = $proselection->getSku();
                $customerGroupId = $this->getCustomerDetails()->getGroupId();
                $tierPriceChild = $this->getTierPriceBundleChild($sku, $productId);
                $childProductId = $proselection->getProductId();
                $childProductIds[] = $childProductId;
                if ($tierPriceChild) {
                    $childProduct = $this->getProduct($childProductId);
                    $SpecialPrice = $childProduct->getPriceInfo()->getPrice('special_price')->getValue();
                    if ($SpecialPrice) {
                        $childProductSpecial[$childProductId] = 1;
                    } else {
                        $childProductSpecial[$childProductId] = 0;
                    }
                    $priceArr[] = $tierPriceChild;
                }
            }
            $min = !empty($priceArr) ? min($priceArr) : 0;
            $max = !empty($priceArr) ? max($priceArr) : 0;
            if ($min) {
                $priceInclTax = $this->taxHelper->getTaxPrice($productBundle, $min, true);
                $convertPriceList = $this->convertAndFormat($priceInclTax);
                $index = array_search(min($priceArr), $priceArr);
                if ($childProductSpecial[$childProductIds[$index]]) {
                    $tierPrices ['is_min'] = 1;
                }
                $tierPrices ['min'] = $convertPriceList;
            }
            if ($max) {
                $priceInclTax = $this->taxHelper->getTaxPrice($productBundle, $max, true);
                $convertPriceList = $this->convertAndFormat($priceInclTax);
                $index = array_search(max($priceArr), $priceArr);
                if ($childProductSpecial[$childProductIds[$index]]) {
                    $tierPrices ['is_max'] = 1;
                }
                $tierPrices ['max'] = $convertPriceList;
            }
            return $tierPrices;
        } catch (\Exception $e) {
            return $tierPrices;
        }
    }
    /**
     * Get Tier price by the customer group
     * 
     * @param string $sku
     * @param int $productId
     * @return float
     */
    public function getTierPriceBundleChild($sku, $productId)
    {
        $customerGroupId = $this->getCustomerDetails()->getGroupId();
        $tierPrice = $this->tierPrice->getList($sku, $customerGroupId);
        $price = 0;
        foreach ($tierPrice as $tP) {
            $price = $tP['value'];
            break;
        }
        return $price;
    }
}
