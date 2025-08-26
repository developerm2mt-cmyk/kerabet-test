<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_ImportPos
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Webkul\ImportPos\Plugin\Account;

use Magento\Framework\UrlFactory;
use Webkul\ImportPos\Helper\Data as DataHelper;
use Magento\Store\Model\Store;

class CreatePost
{
    public function __construct(
        \Webkul\ImportPos\Model\PosCustomer $posCustomer,
        UrlFactory $urlFactory,
        \Magento\Framework\Controller\ResultFactory $resultFactory,
        \Magento\Framework\Message\ManagerInterface $messageManager,
        DataHelper $helper
    ) {
        $this->posCustomer = $posCustomer;
        $this->urlModel = $urlFactory->create();
        $this->resultFactory = $resultFactory;
        $this->messageManager = $messageManager;
        $this->helper = $helper;
    }

    /**
     * @param \Magento\Customer\Controller\Account\CreatePost $subject
     * @param bool $printQuery
     * @param bool $logQuery
     * @return array
     */
    public function aroundExecute(\Magento\Customer\Controller\Account\CreatePost $subject, \Closure $proceed)
    {
        $request = $subject->getRequest();
        $email = $request->getParam('email');
        $ruc = $request->getParam('ruc');
        $clientCode = $request->getParam('client_code');

        if (!$this->posCustomer->validateCustomer($email, $ruc, $clientCode)) {
            try {
                $this->helper->sendIncorrectCustomerEmail($email);
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(
                    __($e->getMessage())
                );
            }
            $redirect = $this->resultFactory->create(\Magento\Framework\Controller\ResultFactory::TYPE_REDIRECT);
            $this->messageManager->addErrorMessage(
                __("The customer could not be created because the information entered does not match the company data")
            );
            $defaultUrl = $this->urlModel->getUrl('customer/account/create', ['_secure' => true]);
            return $redirect->setUrl($defaultUrl);
        }

        $posCustomer = [];
        $posCustomer = $this->posCustomer->getCustomerByInfo($email, $ruc, $clientCode);
        if (isset($posCustomer[0])) {
            $posCustomer = $posCustomer[0];
        }

        $storeManager = \Magento\Framework\App\ObjectManager::getInstance()->get(
            \Magento\Store\Model\StoreManagerInterface::class
        );

        if (!empty($posCustomer['CodeStoreView'])) {
            $storeCode = $posCustomer['CodeStoreView'];
            $storeRepo = \Magento\Framework\App\ObjectManager::getInstance()->get(
                \Magento\Store\Api\StoreRepositoryInterface::class
            );
            $store = $storeRepo->get($storeCode);
            $customerStoreId = $store->getId();
        }

        $storeCookie = \Magento\Framework\App\ObjectManager::getInstance()->get(
            \Magento\Store\Api\StoreCookieManagerInterface::class
        );

        if ($customerStoreId != $storeManager->getStore()->getId()) {
            $httpContext = \Magento\Framework\App\ObjectManager::getInstance()->get(
                \Magento\Framework\App\Http\Context::class
            );

            $storeCookie->deleteStoreCookie($storeManager->getStore());
            $targetStore = $storeManager->getStore($customerStoreId);
            
            $storeManager->setCurrentStore($targetStore->getId());
            $httpContext->setValue(Store::ENTITY, $store->getCode(), $storeManager->getStore()->getCode());
            $storeCookie->setStoreCookie($targetStore);
        }

        return $proceed();
    }
}
