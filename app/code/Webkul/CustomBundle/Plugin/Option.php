<?php
namespace Webkul\CustomBundle\Plugin;

class Option
{
    public function afterGetSelectionTitlePrice(\Magento\Bundle\Block\Catalog\Product\View\Type\Bundle\Option $subject, $result)
	{

        $result = str_replace("+",'', $result);
        return $result;;

	}

    public function aroundRenderPriceString(
        \Magento\Bundle\Block\Catalog\Product\View\Type\Bundle\Option $subject,
        callable $proceed,
        $selection,
        $includeContainer = true
    ) {
        /** @var \Magento\Bundle\Pricing\Price\BundleOptionPrice $price */
        $price = $subject->getProduct()->getPriceInfo()->getPrice('bundle_option');
        $amount = $price->getOptionSelectionAmount($selection);

        $getSelectionQty = $selection->getSelectionQty();
        $getSelectionPrice = $amount->getValue();

        if ($subject->getTemplate() && !str_contains($subject->getTemplate(),'Amasty_QuickOrder')) {
            $totalPrice = $getSelectionQty * $getSelectionPrice;
        }
        else {
            $totalPrice = $getSelectionPrice;
        }
        $amount->setValue($totalPrice);

        $priceHtml = $subject->getLayout()->getBlock('product.price.render.default')->renderAmount(
            $amount,
            $price,
            $selection,
            [
                'include_container' => $includeContainer
            ]
        );

        return $priceHtml;
    }
}