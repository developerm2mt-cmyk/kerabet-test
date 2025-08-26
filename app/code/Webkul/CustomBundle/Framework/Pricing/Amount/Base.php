<?php
 
namespace Webkul\CustomBundle\Framework\Pricing\Amount;
 
class Base extends \Magento\Framework\Pricing\Amount\Base
{
    public function setValue($amount)
    {
        $this->amount = $amount;
    }
}