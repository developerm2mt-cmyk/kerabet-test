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

class Order extends \Magento\Framework\View\Element\Template
{
    protected $salesOrderCollection;

    /**
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $salesOrderCollection
     * @param \Webkul\GoogleTagManager\Helper\Data $gtmHelper
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $salesOrderCollection,
        \Webkul\GoogleTagManager\Helper\Data $gtmHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->salesOrderCollection = $salesOrderCollection;
        $this->gtmHelper = $gtmHelper;
        $this->gtmHelper->init();
    }

    /**
     * function to add order datalayer
     *
     * @return object
     */
    public function addOrderLayer()
    {
        $gtmHelper = $this->gtmHelper;
        $gtmHelper->addVariable('event', 'purchase');

        $orderLayer = $this->getOrdersTrackingData();
        $datalayer = $gtmHelper->getVariables();
        $datalayer['ecommerce'] = [
                    'purchase' => $orderLayer
        ];
        
        $gtmHelper->updateVariable($datalayer);
        return $this;
    }

    /**
     * function for adding order details
     *
     * @return array
     */
    public function getOrdersTrackingData()
    {
        $result = [];
        $orderIds = $this->getOrderIds();
        if (empty($orderIds) || !is_array($orderIds)) {
            return $result;
        }

        $collection = $this->salesOrderCollection->create();
        $collection->addFieldToFilter('entity_id', ['in' => $orderIds]);

        foreach ($collection as $order) {
            foreach ($order->getAllVisibleItems() as $item) {
                $result['products'][] = [
                    'id' => $this->escapeJsQuote($item->getSku()),
                    'name' =>  $this->escapeJsQuote($item->getName()),
                    'price' => $item->getPrice(),
                    'quantity' => $item->getQtyOrdered(),
                ];
            }
            $result['actionField'] = [
                'id' =>  $order->getIncrementId(),
                'affiliation' => $this->escapeJsQuote($this->_storeManager->getStore()->getFrontendName()),
                'revenue' => $order->getGrandTotal(),
                'tax' => $order->getTaxAmount(),
                'shipping' => $order->getShippingAmount(),
            ];
        }
        return $result;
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
        $this->addOrderLayer();
        return $this->gtmHelper->getDataLayer();
    }
}
