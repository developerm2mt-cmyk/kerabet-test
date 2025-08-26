<?php
namespace Sm\Market\Plugin\Checkout\CustomerData;

class Cart {
    public function afterGetSectionData(\Magento\Checkout\CustomerData\Cart $subject, array $result)
    {
		$objectManager = \Magento\Framework\App\ObjectManager::getInstance();
		$cart = $objectManager->get('\Magento\Checkout\Model\Cart'); 
		$checkoutHelper = $objectManager->get('\Magento\Checkout\Helper\Data'); 
		
		$grandTotal = $cart->getQuote()->getGrandTotal();
		$grandTotal = $checkoutHelper->formatPrice($grandTotal);

        $result['subtotal_excl_tax'] = '<span class="price">'.$grandTotal.'</span>';
		
		//$log  = json_encode( $result);
		//Save string to log, use FILE_APPEND to append.
		//file_put_contents('./log_'.date("j.n.Y").'.log', $log, FILE_APPEND);
        return $result;
    }
}