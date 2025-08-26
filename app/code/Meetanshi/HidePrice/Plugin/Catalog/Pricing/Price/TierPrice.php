<?php

namespace Meetanshi\HidePrice\Plugin\Catalog\Pricing\Price;

use Meetanshi\HidePrice\Helper\Data as HelperData;
use Magento\Catalog\Pricing\Price\TierPrice as CatalogTierPrice;

/**
 * Class TierPrice
 * @package Meetanshi\HidePrice\Plugin\Catalog\Pricing\Price
 */
class TierPrice
{
    /**
     * @var HelperData
     */
    protected $helper;

    /**
     * TierPrice constructor.
     * @param HelperData $helper
     */
    public function __construct(HelperData $helper)
    {
        $this->helper = $helper;
    }

    /**
     * @param CatalogTierPrice $subject
     * @param $result
     * @return array
     */
    public function afterGetTierPriceList(CatalogTierPrice $subject, $result)
    {
        if ($this->helper->isEnabled()) {
            $selectedArea = $this->helper->getHidePriceArea();

            if ($selectedArea == 'category') {
                if (!$this->helper->isAllowCustomerGroups()) {
                    $showInCategory = $this->helper->showCategories();
                    if ($showInCategory) {
                        return $result;
                    } else {
                        return [];
                    }
                } elseif ($this->helper->isAllowCustomerGroups()) {
                    $showInCategory = $this->helper->showCategories();
                    $customerGroupIds = $this->helper->showCustomerGroups();
                    if ($showInCategory && $customerGroupIds) {
                        return $result;
                    } else {
                        return [];
                    }
                }
            } elseif ($selectedArea == 'product') {
                $hidepriceEnable = $subject->getProduct()->getData('enable_hide_price');
                if ($hidepriceEnable && !$this->helper->isAllowCustomerGroups()) {
                    if ($subject->getProduct()->getId()) {
                        return $result;
                    } else {
                        return [];
                    }
                } elseif ($hidepriceEnable && $this->helper->isAllowCustomerGroups()) {
                    $customerGroupIds = $this->helper->showCustomerGroups();
                    if (($subject->getProduct()->getId()) && $customerGroupIds) {
                        return $result;
                    } else {
                        return [];
                    }
                } else {
                    return $result;
                }
            } else {
                if ($this->helper->isAllowCustomerGroups()) {
                    $customerGroupIds = $this->helper->showCustomerGroups();
                    if ($customerGroupIds) {
                        return $result;
                    } else {
                        return [];
                    }
                }
                return $result;
            }
            return $result;
        } else {
            return $result;
        }
    }
}
