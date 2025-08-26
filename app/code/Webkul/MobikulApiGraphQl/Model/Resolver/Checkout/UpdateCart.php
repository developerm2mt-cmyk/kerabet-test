<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_MobikulApiGraphql
 * @author    Webkul Software Private Limited
 * @copyright Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html ASL Licence
 * @link      https://store.webkul.com/license.html
 */

declare(strict_types=1);

namespace Webkul\MobikulApiGraphQl\Model\Resolver\Checkout;

use Magento\Quote\Model\Quote\Item;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;

/**
 * UpdateCart resolver
 */
class UpdateCart extends AbstractCheckout implements ResolverInterface
{
    /**
     * @inheritdoc
     */
    public function resolve(
        Field $field,
        $context,
        ResolveInfo $info,
        array $value = null,
        array $args = null
    ) {
        $this->wholeData = $args;
        try {
            $this->verifyRequest();
            $environment = $this->emulate->startEnvironmentEmulation($this->storeId);
            $quote = new \Magento\Framework\DataObject();
            if ($this->customerId != 0) {
                $quote = $this->helper->getCustomerQuote($this->customerId);
            }
            if ($this->quoteId != 0) {
                $quote = $this->quoteFactory->create()->setStoreId($this->storeId)->load($this->quoteId);
            }
            $cartData = [];
            foreach ($this->itemData as $item) {
                $cartData[$item['id']] = ["qty"=>$item['qty']];
            }
            $filter = new \Magento\Framework\Filter\LocalizedToNormalized(
                ["locale"=>$this->localeResolver->getLocale()]
            );
            foreach ($cartData as $index => $eachData) {
                if (isset($eachData["qty"])) {
                    $cartData[$index]["qty"] = $filter->filter(trim($eachData["qty"]));
                }
            }
            $this->returnArray["message"] = __("Cart updated successfully");
            foreach ($cartData as $itemId => $itemInfo) {
                if (!isset($itemInfo["qty"])) {
                    continue;
                }
                $qty = (float) $itemInfo["qty"];
                $quoteItem = $quote->getItemById($itemId);
                if (!$quoteItem) {
                    continue;
                }
                $product = $quoteItem->getProduct();

                if ($product->getTypeId()=='configurable') {
                    $childId = array_keys($quoteItem->getQtyOptions())[0]??0;
                    $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
                    $product = $objectManager->create('Magento\Catalog\Model\Product')->load($childId);
                }

                if ($product->getTypeId() == 'bundle') {
                    if ($this->checkBundleItemQty($quoteItem, $qty)) {
                        $this->updateBundleItemQty($quoteItem, $qty);
                    } else{
                        $this->returnArray["message"] = __("The requested qty is not available.");
                    }
                }

                if ($quoteItem && $product->getProductType() === 'grouped') {
                    if ($this->checkGroupedItemQty($quoteItem, $qty)) {
                        $this->updateGroupedItemQty($quoteItem, $qty);
                    } else {
                        $this->returnArray["message"] =__('Requested quantity is not available for one or more grouped items.');
                    }
                }

                if (!$product) {
                    continue;
                }
                
                $stockItem = $this->stockRegistry->getStockItem($product->getId());
                if (!$stockItem) {
                    continue;
                }
                
                if(($stockItem['is_in_stock'] == 1) && ($qty <= $stockItem['qty'])) {
                    $quoteItem->setQty($qty)->save();
                }
                else{
                    $this->returnArray["message"] = __("The requested qty is not available.");
                }
            }
            $quote->getShippingAddress()->setCollectShippingRates(true);
            $quote->collectTotals()->save();
            $this->returnArray["success"] = true;
            $this->returnArray["cartCount"] = (int) $quote->getItemsQty()*1;
            $this->emulate->stopEnvironmentEmulation($environment);
            return $this->returnArray;
        } catch (\Exception $e) {
            $this->returnArray["message"] = __($e->getMessage());
            $this->helper->printLog($this->returnArray);
            return $this->returnArray;
        }
    }

    protected function checkGroupedItemQty(Item $groupedItem, $newQty)
    {
        foreach ($groupedItem->getChildren() as $childItem) {
            $stockItem = $this->stockRegistry->getStockItemBySku($childItem->getSku());
            if ($stockItem->getQty() < $newQty) {
                return false;
            }
        }
        return true;
    }

    protected function updateGroupedItemQty(Item $groupedItem, $newQty)
    {
        foreach ($groupedItem->getChildren() as $childItem) {
            $childItem->setQty($newQty);
        }

        $groupedItem->setQty($newQty);
    }

    protected function checkBundleItemQty(Item $bundleItem, $newQty)
    {
        foreach ($bundleItem->getChildren() as $childItem) {
            $stockItem = $this->stockRegistry->getStockItemBySku($childItem->getSku());
            if ($stockItem->getQty() < $newQty) {
                return false;
            }
        }
        return true;
    }

    protected function updateBundleItemQty(Item $bundleItem, $newQty)
    {
        foreach ($bundleItem->getChildren() as $childItem) {
            $childItem->setQty($newQty);
        }

        $bundleItem->setQty($newQty);
    }

    /**
     * Function to verify request
     *
     * @return void|json
     */
    public function verifyRequest()
    {
        if ($this->getRequest()->getMethod() == "POST" && $this->wholeData) {
            $this->quoteId = $this->wholeData["quoteId"] ?? 0;
            $this->storeId = $this->wholeData["storeId"] ?? 1;
            $this->itemData = $this->wholeData["itemData"] ?? [];
            $this->customerToken = $this->wholeData["customerToken"] ?? "";
            $this->customerId = $this->helper->getCustomerByToken($this->customerToken) ?? 0;
            if (!$this->customerId && $this->customerToken != "") {
                $this->returnArray["otherError"] = "customerNotExist";
                throw new \Magento\Framework\Exception\LocalizedException(
                    __("Customer you are requesting does not exist.")
                );
            }
        } else {
            throw new \BadMethodCallException(__("Invalid Request"));
        }
    }
}
