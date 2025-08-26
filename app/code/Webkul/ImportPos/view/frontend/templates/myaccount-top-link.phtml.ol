<?php
if ($block->isLoggedIn()) {
    $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
    $customerSession = $objectManager->get(\Magento\Customer\Model\Session::class);
    $customer = $customerSession->getCustomer();
    $customerShippingAddress = $customer->getDefaultShippingAddress();
    if (!empty($customerShippingAddress)) {
?>
    <li class="myaccount-custom-info-link" style="width:30%">
        <a style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;" href="javascript:void(0);">
            <?= $customerShippingAddress->getData('firstname').'-'.$customerShippingAddress->getData('lastname') ?>
        </a>
    </li>
<?php }
}
?>