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

namespace Webkul\GoogleTagManager\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class Data extends AbstractHelper
{
    private $dataLayerName = 'dataLayer';

    /**
     * @var \Magento\Framework\App\Config\ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * @var \Magento\Sales\Model\OrderFactory
     */
    protected $_order;

    protected $_checkoutSession;

    protected $_customerSession;

    protected $_storeManager;

    protected $encryptor;

    /**
     * @param \Magento\Framework\App\Helper\Context $context
     * @param \Magento\Customer\Model\Session $customerSession
     * @param \Magento\Sales\Api\Data\OrderInterface $order
     * @param \Magento\Checkout\Model\Session $checkoutSession
     * @param \Magento\Catalog\Model\CategoryFactory $categoryFactory
     * @param \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollection
     * @param \Magento\Framework\Session\SessionManager $session
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
     * @param \Magento\Framework\Encryption\EncryptorInterface $encryptorInterface
     * @param \Magento\Catalog\Helper\Product\Compare $compareHelper
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Sales\Api\Data\OrderInterface $order,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Catalog\Model\CategoryFactory $categoryFactory,
        \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollection,
        \Magento\Framework\Session\SessionManager $session,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Framework\Encryption\EncryptorInterface $encryptorInterface,
        \Magento\Catalog\Helper\Product\Compare $compareHelper
    ) {
        parent::__construct($context);
        $this->scopeConfig          = $context->getScopeConfig();
        $this->_customerSession     = $customerSession;
        $this->_order               = $order;
        $this->_checkoutSession     = $checkoutSession;
        $this->_categoryFactory     = $categoryFactory;
        $this->productCollection = $productCollection;
        $this->_session = $session;
        $this->_storeManager        = $storeManager;
        $this->productRepository = $productRepository;
        $this->encryptor = $encryptorInterface;
        $this->compareHelper = $compareHelper;
    }

    /**
     * Google Tag Manager is ready to use
     *
     * @return bool
     */
    public function isEnabled()
    {
        $path = 'google_tag_manager/general_settings';
        $accountId = $this->scopeConfig->getValue(
            $path.'/container_id',
            ScopeInterface::SCOPE_STORE
        );
        return $accountId && $this->scopeConfig->isSetFlag($path.'/active', ScopeInterface::SCOPE_STORE);
    }

    public function getEnhancedStatus($field)
    {
        $path = 'google_tag_manager/enchance_ecommerce/';
        if ($this->isEnabled()) {
            return $this->scopeConfig->getValue($path.$field, ScopeInterface::SCOPE_STORE);
        }
        return false;
    }

    /**
     * Get Tag Manager Container ID
     *
     * @return bool | null | string
     */
    public function getAccountId()
    {
        return $this->encryptor->decrypt(
            $this->scopeConfig
                ->getValue(
                    'google_tag_manager/general_settings/container_id',
                    ScopeInterface::SCOPE_STORE
                )
        );
    }

    /**
     * get Google Analytics ID
     *
     * @return string
     */
    public function getGoogleAnalyticsId()
    {
        return $this->encryptor->decrypt(
            $this->scopeConfig
                ->getValue(
                    'google_tag_manager/general_settings/analytics_id',
                    ScopeInterface::SCOPE_STORE
                )
        );
    }

    /**
     * Format Price
     *
     * @return float
     */
    public function formatPrice($price)
    {
        return sprintf('%.2F', $price);
    }

    /**
     * @return string
     */
    public function getDataLayerName()
    {
        return $this->dataLayerName;
    }

    /**
     * @param $name
     * @return $this
     */
    public function setDataLayerName($name)
    {
        $this->dataLayerName = $name;
        return $this;
    }

    public function getStatus()
    {
        return $this->scopeConfig->getValue(
            'wk_fbpixel/general_settings/enable',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * getPixelId function
     *
     * @return id
     */
    public function getPixelId()
    {
        if ($this->getStatus()) {
            return $this->encryptor->decrypt(
                $this->scopeConfig->getValue(
                    'wk_fbpixel/general_settings/pixelid',
                    \Magento\Store\Model\ScopeInterface::SCOPE_STORE
                )
            );
        } else {
            return 0;
        }
    }

    /**
     * get config value for fb pixel
     *
     * @param  string $field
     * @return boolean
     */
    public function getConfigValue($field)
    {
        $string = 'wk_fbpixel/events/'.$field;
        return $this->scopeConfig->getValue(
            $string,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * get customer session
     *
     * @return null||object
     */
    public function getCustomer()
    {
        return $this->_customerSession->getCustomer();
    }

    /**
     * function to convert ids to string in array
     *
     * @param [array] $a
     * @return string
     */
    public function arryToContentIdString($a)
    {
        return implode(
            ',',
            array_map(
                function ($i) {
                    return '"'.$i.'"';
                },
                $a
            )
        );
    }

    /**
     * function to get last order details
     *
     * @return array
     */
    public function getOrderDetails()
    {
        $orderid = $this->_checkoutSession->getLastOrderId();
        $order = $this->_order->load($orderid);
        $total = $order->getBaseGrandTotal();
        $items = $order->getAllVisibleItems();
        $currency = $order->getBaseCurrencyCode();
        $sku = [];
        foreach ($items as $item) {
            $sku[] = $this->getProduct($item->getProductId())->getSku();
        }
        $product_sku = $this->arryToContentIdString($sku);
        return [
                    'product_sku'=> $product_sku,
                    'total' => $total,
                    'currency' => $currency,
                    'content_category' => $this->getCartProductsCat($sku)
                ];
    }

    /**
     * function to get customer data after registration
     *
     * @return null||boolean
     */
    public function isCustomerRegister()
    {
        $customer = $this->_customerSession->getWkFbpixelCustomer();
        if (is_array($this->_customerSession->getWkFbpixelCustomer())) {
            $this->_customerSession->setWkFbpixelCustomer(null);
        }
        return $customer;
    }

    /**
     * get current store
     *
     * @return object store
     */
    public function getStore()
    {
        return $this->_storeManager->getStore();
    }

    /**
     * get item data on adding to cart
     *
     * @return array||null
     */
    public function addTocartData()
    {
        return $this->_checkoutSession->getPixelAddToCartData();
    }

    /**
     * unset pixel cart data from session
     *
     * @return void
     */
    public function unSetAddToCartData()
    {
        $this->_checkoutSession->unsPixelAddToCartData();
        $this->_checkoutSession->unsGTMAddToCartData();
        $this->_checkoutSession->unsGTMRemoveFromCartData();
        return $this;
    }

    /**
     * function to get product data on adding to wishlist
     *
     * @return array||null
     */
    public function getWishlistData()
    {
        return $this->_session->getPixelAddToWishlistData();
    }

    /**
     * unset wishlist data from session
     *
     * @return void
     */
    public function unSetWishlistData()
    {
        return $this->_session->unsPixelAddToWishlistData();
    }

    // return currency currency code
    public function getCurrentCurrencyCode()
    {
        return $this->_storeManager->getStore()->getCurrentCurrencyCode();
    }

    /**
     * function to category from product sku
     *
     * @param array $productSkus
     * @return string
     */
    public function getCartProductsCat($productSkus)
    {
        $collection = $this->productCollection->create()
            ->addFieldToFilter(
                'sku',
                ['in' => $productSkus]
            );
        $allCategories = [];
        foreach ($collection as $product) {
            $allCategories = $allCategories + $product->getCategoryIds();
        }
        $finalArray = array_unique($allCategories);
        $categoryNames = $this->getCategoryNames($finalArray);
        return $categoryNames;
    }

    /**
     * get category names from category ids
     *
     * @param  array $categoryIds
     * @return string
     */
    public function getCategoryNames($categoryIds = [])
    {
        $categoryNames = [];
        $categoryCollection = $this->_categoryFactory->create()
            ->getCollection()
            ->addAttributeToSelect('name')
            ->addFieldToFilter('entity_id', ['in' => $categoryIds]);
        foreach ($categoryCollection as $category) {
            $categoryNames[] = $category->getName();
        }
        return implode(',', $categoryNames);
    }

    /**
     * get product data by product id
     *
     * @param  int $id
     * @return object
     */
    public function getProduct($id)
    {
        return $this->productRepository->getById($id);
    }

    /**
     * function to initialise the datalayer
     * @return $this
     */
    public function init()
    {
        $currencyCode = $this->getCurrentCurrencyCode();
        $this->addVariable('ecommerce', []);
        return $this;
    }

    /**
     * Return data layer json
     *
     * @return json
     */
    public function getDataLayer()
    {
        $result = [];
        $result[] = sprintf("%s.push(%s);\n", $this->getDataLayerName(), json_encode(
            $this->getVariables(),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK
        ));
        return implode("\n", $result);
    }

    /**
     * Add Variables for datalayer
     *
     * @param  string $name
     * @param  mix    $value
     * @return $this
     */
    public function addVariable($name, $value)
    {
        if (!empty($name)) {
            $this->_variables[$name] = $value;
        }
        return $this;
    }

    /**
     * function to update the data variable directly for datalayer
     *
     * @param array $data
     * @return void
     */
    public function updateVariable(array $data)
    {
        $this->_variables = $data;
    }

    /**
     * Return Data Layer Variables
     *
     * @return array
     */
    public function getVariables()
    {
        return $this->_variables;
    }
}
