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
namespace Webkul\ImportPos\Observer;

use Webkul\ImportPos\Helper\Data as DataHelper;
use Webkul\ImportPos\Model\PosCustomer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Customer\Model\GroupFactory;
use Magento\Store\Model\Store;

class CustomerRegisterSuccessObserver implements ObserverInterface
{
    public function __construct(
        DataHelper $helper,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        PosCustomer $posCustomerModel,
        \Magento\Customer\Api\AddressRepositoryInterface $addressRepository,
        \Magento\Customer\Api\Data\AddressInterfaceFactory $addressDataFactory,
        GroupFactory $groupFactory
    ) {
        $this->helper = $helper;
        $this->customerRepository = $customerRepository;
        $this->posCustomerModel = $posCustomerModel;
        $this->addressRepository = $addressRepository;
        $this->addressDataFactory = $addressDataFactory;
        $this->groupFactory = $groupFactory;
    }

    /**
     * customer register event handler.
     *
     * @param \Magento\Framework\Event\Observer $observer
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $data = $observer['account_controller'];
        $customer = $this->customerRepository->getById($observer['customer']->getId());
        try {
            $paramData = $data->getRequest()->getParams();
            $email = $paramData['email'];
            $ruc = $paramData['ruc'];
            $clientCode = $paramData['client_code'];
            $resultSet = $this->posCustomerModel->getCustomerByInfo($email, $ruc, $clientCode);
            if (!empty($resultSet) && count($resultSet) > 0) {
                foreach ($resultSet as $poscustomer) {
                    $this->updateCustomerData($poscustomer, $customer);
                }
            }
            return $this;
        } catch (\Exception $e) {
            return $this;
        }

        return $this;
    }

    private function updateCustomerData($poscustomer, $customer)
    {
        try {
            if (!empty($poscustomer['Tipo_Identificacion'])) {
                $collection = $this->groupFactory->create()->getCollection()->addFieldToFilter(
                    'customer_group_code', trim($poscustomer['Tipo_Identificacion'])
                );
                if (!$collection->getSize() > 0) {
                    $group = $this->groupFactory->create();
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
            $this->customerRepository->save($customer);
        } catch (\Exception $e) {
        }

        try {
            $address = $this->addressDataFactory->create();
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
                    ->setCompany('')
                    ->setIsDefaultBilling(1)
                    ->setIsDefaultShipping(1);

            $this->addressRepository->save($address);
        } catch (\Exception $e) {
            
        }
    }
}
