<?php
namespace Webkul\CustomBundle\Plugin;

class FinalPricePlugin
{
    public function beforeSetTemplate(\Magento\Bundle\Pricing\Render\FinalPriceBox $subject, $template)
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        if ($template == 'Magento_Bundle::product/price/final_price.phtml') {
            return ['Webkul_CustomBundle::product/price/final_price.phtml'];
        } 
    }
}