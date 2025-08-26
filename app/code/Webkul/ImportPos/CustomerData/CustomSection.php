<?php
// Webkul_ImportPos
namespace Webkul\ImportPos\CustomerData;

use Magento\Customer\CustomerData\SectionSourceInterface;

class CustomSection implements SectionSourceInterface
{
    public function __construct(
        \Magento\Customer\Model\Session $customerSession
    ) {
        $this->customerSession = $customerSession;
    }

    /**
     * {@inheritdoc}
     */
    public function getSectionData()
    {
        $data = [];
        $data['posname'] = '';
        $data['status'] = false;

        if ($this->customerSession->isLoggedIn()) {
            $data['status'] = true;
            $customer = $this->customerSession->getCustomer();
            $customerShippingAddress = $customer->getDefaultShippingAddress();
            if (!empty($customerShippingAddress)) {
                $data['posname'] = $customerShippingAddress->getData('firstname').'-'.$customerShippingAddress->getData('lastname');
            }
        }

        return $data;
    }
}