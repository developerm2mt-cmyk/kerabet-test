<?php
namespace Webkul\CustomBundle\Block;

use Magento\Catalog\Model\ProductFactory;

class Bundle extends \Magento\Framework\View\Element\Template
{
    protected $_registry;

    /**
     * @var  \Magento\Store\Model\StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var \Magento\Catalog\Model\ProductRepository $productRepository
     */
    protected $productRepository;
        
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Registry $registry,
        ProductFactory $productFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Catalog\Model\ProductRepository $productRepository,
        array $data = []
    )
    {
        $this->_registry = $registry;
        $this->_productFactory = $productFactory;
        $this->storeManager = $storeManager;
        $this->productRepository = $productRepository;
        parent::__construct($context, $data);
    }
    
    public function _prepareLayout()
    {
        return parent::_prepareLayout();
    }
    
    public function getCurrentProduct()
    {
        return $this->_registry->registry('current_product');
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

    public function getBundleOptionDetail($productId)
    {
        $product = $this->getProduct($productId);
        $selectionCollection = $product->getTypeInstance(true)
            ->getSelectionsCollection(
                $product->getTypeInstance(true)->getOptionsIds($product),
                $product
            );

        $qty = 0;
        foreach ($selectionCollection as $proselection) {

            $OptionQty = $proselection->getSelectionQty();
            if ($qty < $OptionQty) {
                $qty = $OptionQty;
            }
        }

        return $qty;
    }
}
