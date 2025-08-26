<?php

namespace Webkul\ImportPos\Controller\Account;

use Magento\Customer\Api\AccountManagementInterface;
use Magento\Customer\Model\Account\Redirect as AccountRedirect;
use Magento\Customer\Model\Session;
use Magento\Customer\Model\Url as CustomerUrl;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Data\Form\FormKey\Validator;
use Magento\Framework\Exception\EmailNotConfirmedException;
use Magento\Framework\Exception\AuthenticationException;
use Magento\Store\Model\Store;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\State\UserLockedException;
use Magento\Framework\App\Response\RedirectInterface;

/**
 * Class LoginPost
 * @package Webkul\ImportPos\Controller\Account
 */
class LoginPost extends \Magento\Customer\Controller\Account\LoginPost
{

    /**
     * @var \Magento\Framework\Stdlib\Cookie\CookieMetadataFactory
     */
    private $cookieMetadataFactory;

    /**
     * @var \Magento\Framework\Stdlib\Cookie\PhpCookieManager
     */
    private $cookieMetadataManager;

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * @var CustomerUrl
     */
    private $customerUrl;
    /**
     * @var RedirectInterface
     */
    protected $redirect;
    protected $customerSession;

    /**
     * LoginPost constructor.
     * @param Context $context
     * @param Session $customerSession
     * @param AccountManagementInterface $customerAccountManagement
     * @param CustomerUrl $customerHelperData
     * @param Validator $formKeyValidator
     * @param AccountRedirect $accountRedirect
     * @param RedirectInterface $redirect
     */
    public function __construct(Context $context, Session $customerSession, AccountManagementInterface $customerAccountManagement, CustomerUrl $customerHelperData, Validator $formKeyValidator, AccountRedirect $accountRedirect, RedirectInterface $redirect)
  {
      $this->redirect = $redirect;
      $this->customerSession = $customerSession;
      parent::__construct($context, $customerSession, $customerAccountManagement, $customerHelperData, $formKeyValidator, $accountRedirect);
  }

    /**
     * @return \Magento\Framework\Controller\Result\Redirect
     */
    public function execute()
    {
        // return parent::execute();
        if ($this->session->isLoggedIn() || !$this->formKeyValidator->validate($this->getRequest())) {
            /** @var \Magento\Framework\Controller\Result\Redirect $resultRedirect */
            $resultRedirect = $this->resultRedirectFactory->create();
            $resultRedirect->setPath('*/*/');
            return $resultRedirect;
        }

        if ($this->getRequest()->isPost()) {
            $login = $this->getRequest()->getPost('login');
            \Magento\Framework\App\ObjectManager::getInstance()->get('Psr\Log\LoggerInterface')->info(print_r($login,true));
            if (!empty($login['username']) && !empty($login['password'])) {
                try {
                    $customer = $this->customerAccountManagement->authenticate($login['username'], $login['password']);
                    $customerStoreId = $customer->getStoreId();

                    $storeManager = \Magento\Framework\App\ObjectManager::getInstance()->get(
                        \Magento\Store\Model\StoreManagerInterface::class
                    );
                    $posCustomerModel = \Magento\Framework\App\ObjectManager::getInstance()->get(
                        \Webkul\ImportPos\Model\PosCustomer::class
                    );

                    $posCustomer = [];
                    $posCustomer = $posCustomerModel->getCustomerByInfo(
                        $customer->getEmail(),
                        (!empty($customer->getCustomAttribute('ruc'))) ? $customer->getCustomAttribute('ruc')->getValue() : null,
                        (!empty($customer->getCustomAttribute('client_code'))) ? $customer->getCustomAttribute('client_code')->getValue() : ''
                    );

                    if (isset($posCustomer[0])) {
                        $posCustomer = $posCustomer[0];
                        $this->updateCustomerInfo($posCustomer, $customer->getId());
                    }

                    if (!$posCustomerModel->validateCustomer(
                        $customer->getEmail(),
                        (!empty($customer->getCustomAttribute('ruc'))) ? $customer->getCustomAttribute('ruc')->getValue() : null,
                        (!empty($customer->getCustomAttribute('client_code'))) ? $customer->getCustomAttribute('client_code')->getValue() : ''
                    )) {
                        throw new LocalizedException(
                            __('Wrong email. Please, contact your commercial advisor')
                        );
                    }

                    if (!empty($posCustomer['CodeStoreView'])) {
                        $storeCode = $posCustomer['CodeStoreView'];
                        $storeRepo = \Magento\Framework\App\ObjectManager::getInstance()->get(
                            \Magento\Store\Api\StoreRepositoryInterface::class
                        );
                        $store = $storeRepo->get($storeCode);
                        $customerStoreId = $store->getId();
                    }

                    if ($customerStoreId != $storeManager->getStore()->getId()) {
                        $storeCookie = \Magento\Framework\App\ObjectManager::getInstance()->get(
                            \Magento\Store\Api\StoreCookieManagerInterface::class
                        );

                        $httpContext = \Magento\Framework\App\ObjectManager::getInstance()->get(
                            \Magento\Framework\App\Http\Context::class
                        );

                        $storeCookie->deleteStoreCookie($store);
                        $targetStore = $storeManager->getStore($customerStoreId);
                        $storeManager->setCurrentStore($targetStore->getId());
                        $httpContext->setValue(Store::ENTITY, $targetStore->getCode(), $storeManager->getStore()->getCode());
                        $storeCookie->setStoreCookie($targetStore);
                    }
                    $this->session->setCustomerDataAsLoggedIn($customer);
                    if ($this->getCookieManager()->getCookie('mage-cache-sessid')) {
                        $metadata = $this->getCookieMetadataFactory()->createCookieMetadata();
                        $metadata->setPath('/');
                        $this->getCookieManager()->deleteCookie('mage-cache-sessid', $metadata);
                    }
                    $redirectUrl = base64_decode($this->getRequest()->getParam('redirect_url'));
                    \Magento\Framework\App\ObjectManager::getInstance()->get('Psr\Log\LoggerInterface')->info("redirect url ".$redirectUrl);
                    if (!$redirectUrl) {
                        $redirectUrl = $this->redirect->getRefererUrl(); // Get previous URL
                    }

                    //$this->accountRedirect->setRedirectCookie($lastUrl);
                    //$redirectUrl = $this->accountRedirect->getRedirectCookie();
                    $this->customerSession->getBeforeAuthUrl();
                    if (!$this->getScopeConfig()->getValue('customer/startup/redirect_dashboard') && $redirectUrl) {
                        $this->accountRedirect->clearRedirectCookie();
                        $resultRedirect = $this->resultRedirectFactory->create();
                        // URL is checked to be internal in $this->_redirect->success()
                        $resultRedirect->setUrl($this->_redirect->success($redirectUrl));
                        $redirectUrl = '';
                        return $resultRedirect;
                    }
                } catch (EmailNotConfirmedException $e) {
                    $this->messageManager->addComplexErrorMessage(
                        'confirmAccountErrorMessage',
                        ['url' => $this->getCustomerUrl()->getEmailConfirmationUrl($login['username'])]
                    );
                    $this->session->setUsername($login['username']);
                } catch (UserLockedException $e) {
                    $message = __(
                        'The account sign-in was incorrect or your account is disabled temporarily. '
                        . 'Please wait and try again later.'
                    );
                } catch (AuthenticationException $e) {
                    $message = __(
                        'The account sign-in was incorrect or your account is disabled temporarily. '
                        . 'Please wait and try again later.'
                    );
                } catch (LocalizedException $e) {
                    $message = $e->getMessage();
                } catch (\Exception $e) {
                    // PA DSS violation: throwing or logging an exception here can disclose customer password
                    $this->messageManager->addError(
                        __('An unspecified error occurred. Please contact us for assistance.')
                    );
                } finally {
                    if (isset($message)) {
                        $this->messageManager->addError($message);
                        $this->session->setUsername($login['username']);
                    }
                }
            } else {
                $this->messageManager->addError(__('A login and a password are required.'));
            }
        }
        
        return $this->accountRedirect->getRedirect();
    }

    /**
     * @param $posCustomer
     * @param $customerId
     */
    private function updateCustomerInfo($posCustomer, $customerId)
    {
        $customerRepository = \Magento\Framework\App\ObjectManager::getInstance()->get(
            \Magento\Customer\Api\CustomerRepositoryInterface::class
        );
        $customer = $customerRepository->getById($customerId);
        $this->updateCustomerData($posCustomer, $customer);
    }

    /**
     * @param $poscustomer
     * @param $customer
     */
    private function updateCustomerData($poscustomer, $customer)
    {
        try {
            if (!empty($poscustomer['Tipo_Identificacion'])) {
                $groupFactory = \Magento\Framework\App\ObjectManager::getInstance()->create(
                    \Magento\Customer\Model\Group::class
                );
                $collection = $groupFactory->getCollection()->addFieldToFilter(
                    'customer_group_code', trim($poscustomer['Tipo_Identificacion'])
                );
                if (!$collection->getSize() > 0) {
                    $group = \Magento\Framework\App\ObjectManager::getInstance()->create(
                        \Magento\Customer\Model\Group::class
                    );
                    $group->setCode(trim($poscustomer['Tipo_Identificacion']));
                    $group->setTaxClassId(3);
                    $group->save();
                    $grpid = $group->getId();
                    if ($grpid) {
                        $customer->setGroupId($grpid);
                    }
                } else {
                    foreach ($collection as $customerGroup) {
                        $customer->setGroupId($customerGroup->getId());
                    }
                }
            }
        } catch (\Exception $e) {
        }

        try {
            $customer->setCustomAttribute('tipo_canaldistribucionid', $poscustomer['Tipo_canalDistribucionID'])
            ->setCustomAttribute('cupo', $poscustomer['Cupo'])
            ->setCustomAttribute('vendedor_interno', $poscustomer['VendedorInterno'])
            ->setCustomAttribute('vendedor_externo', $poscustomer['VendedorExterno'])
            ->setCustomAttribute('email_vendedor_externo', $poscustomer['EmailVendedorExterno'])
            ->setCustomAttribute('email_vendedor_interno', $poscustomer['EmailVendedorInterno'])
            ->setCustomAttribute('categoria_cliente_web_id', $poscustomer['CategoriaClienteWebID'])
            ->setCustomAttribute('tipo_identificacion', $poscustomer['Tipo_Identificacion'])
            ->setCustomAttribute('oficial', $poscustomer['Oficial'])
            ->setCustomAttribute('recaudador', $poscustomer['Recaudador'])
            ->setCustomAttribute('territorio', $poscustomer['Territorio'])
            ->setCustomAttribute('saldo', $poscustomer['Saldo'])
            ->setCustomAttribute('cupo_disponible', $poscustomer['CupoDisponible']);
        } catch (\Exception $e) {
            
        }

        try {
            $customerRepository = \Magento\Framework\App\ObjectManager::getInstance()->get(
                \Magento\Customer\Api\CustomerRepositoryInterface::class
            );
            $customerRepository->save($customer);
        } catch (\Exception $e) {
        }

        try {
            $address = \Magento\Framework\App\ObjectManager::getInstance()->create(
                \Magento\Customer\Api\Data\AddressInterface::class
            );
            $addressRepository = \Magento\Framework\App\ObjectManager::getInstance()->create(
                \Magento\Customer\Api\AddressRepositoryInterface::class
            );

            $shippingAddressId = $customer->getDefaultShipping();
            $billingAddressId = $customer->getDefaultBilling();
            if ($shippingAddressId && $shippingAddressId == $billingAddressId) {
                $address = $addressRepository->getById($shippingAddressId);
            }

            $address->setFirstname($poscustomer['RUC'])
                    ->setLastname($poscustomer['Nombre'])
                    ->setCountryId('EC')
                    ->setVatId($poscustomer['RUC'])
                    ->setRegionId('')
                    ->setRegion(null)
                    ->setCity($poscustomer['Localidad'])
                    ->setPostcode('')
                    ->setCustomerId($customer->getId())
                    ->setStreet([$poscustomer['Direccion']])
                    ->setTelephone($poscustomer['Telefono1'])
                    ->setFax('')
                    ->setCompany('');

            $addressRepository->save($address);
        } catch (\Exception $e) {
            
        }
    }

    /**
     * Retrieve cookie manager
     *
     * @deprecated 100.1.0
     * @return \Magento\Framework\Stdlib\Cookie\PhpCookieManager
     */
    private function getCookieManager()
    {
        if (!$this->cookieMetadataManager) {
            $this->cookieMetadataManager = \Magento\Framework\App\ObjectManager::getInstance()->get(
                \Magento\Framework\Stdlib\Cookie\PhpCookieManager::class
            );
        }
        return $this->cookieMetadataManager;
    }

    /**
     * Retrieve cookie metadata factory
     *
     * @deprecated 100.1.0
     * @return \Magento\Framework\Stdlib\Cookie\CookieMetadataFactory
     */
    private function getCookieMetadataFactory()
    {
        if (!$this->cookieMetadataFactory) {
            $this->cookieMetadataFactory = \Magento\Framework\App\ObjectManager::getInstance()->get(
                \Magento\Framework\Stdlib\Cookie\CookieMetadataFactory::class
            );
        }
        return $this->cookieMetadataFactory;
    }

    /**
     * Get scope config
     *
     * @return ScopeConfigInterface
     * @deprecated 100.0.10
     */
    private function getScopeConfig()
    {
        if (!($this->scopeConfig instanceof \Magento\Framework\App\Config\ScopeConfigInterface)) {
            return \Magento\Framework\App\ObjectManager::getInstance()->get(
                \Magento\Framework\App\Config\ScopeConfigInterface::class
            );
        } else {
            return $this->scopeConfig;
        }
    }

    /**
     * Get customer url
     *
     * @deprecated 100.1.0
     * @return CustomerUrl
     */
    private function getCustomerUrl()
    {
        if (!$this->customerUrl) {
            $this->customerUrl = \Magento\Framework\App\ObjectManager::getInstance()->get(
                CustomerUrl::class
            );
        }
        return $this->customerUrl;
    }

}
