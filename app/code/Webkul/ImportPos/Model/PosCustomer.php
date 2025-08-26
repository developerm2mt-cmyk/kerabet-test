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
namespace Webkul\ImportPos\Model;

use Magento\Framework\Serialize\Serializer\Json;
use Webkul\ImportPos\Helper\Data as DataHelper;
use Magento\Framework\App\ResourceConnection;
use Magento\Store\Model\StoreManagerInterface;

class PosCustomer
{
    const POSDATABASE = 'pos_db';
    const CUSTOMERTABLE = 'VIEW_WEB_CLI_CLIENTES';

    private $connection;

    private $lastRecords = [];

    public function __construct(
        DataHelper $helper,
        ResourceConnection $resource,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        StoreManagerInterface $storeManager,
        \Magento\Store\Api\StoreRepositoryInterface $storeRepository
    ) {
        $this->helper = $helper;
        $this->resource = $resource;
        $this->customerRepository = $customerRepository;
        $this->storeManager = $storeManager;
        $this->storeRepository= $storeRepository;
    }

    private function getCustomer($email, $ruc, $clientCode)
    {
        try {
            $status = true;
            $this->lastRecords = [];
            $this->connection = $this->resource->getConnection(self::POSDATABASE);
            $table = self::CUSTOMERTABLE;
            $query = "Select * FROM {$table} WHERE (`Codigo` = '{$clientCode}' AND `RUC` = '{$ruc}') AND (`Email` = '{$email}');";
            $resultSet = $this->connection->fetchAll($query);
            if (count($resultSet) > 0) {
                $this->lastRecords = $resultSet;
                foreach ($resultSet as $customer) {
                    if (!empty($customer['Email']) && $customer['Email'] != $email) {
                        $status = false;
                    }
                }
                return $status;
            }
        } catch (\Exception $e) {
            return false;
        }
        return false;
    }

    public function getCustomerByInfo($email, $ruc, $clientCode)
    {
        try {
            $this->connection = $this->resource->getConnection(self::POSDATABASE);
            $table = self::CUSTOMERTABLE;
            $query = "Select * FROM {$table} WHERE (`Codigo` = '{$clientCode}' AND `RUC` = '{$ruc}') AND (`Email` = '{$email}' OR `Email` IS NULL OR `Email` = '');";
            $resultSet = $this->connection->fetchAll($query);
            if (count($resultSet) > 0) {
                return $resultSet;
            }
        } catch (\Exception $e) {
            return false;
        }
    }

    public function validateCustomer($email, $ruc, $clientCode)
    {
        if ($this->getCustomer($email, $ruc, $clientCode)) {
            // $this->changeStore();
            return true;
        } else {
            return false;
        }
    }

    private function changeStore()
    {
        try {
            if (!empty($this->lastRecords)) {
                foreach ($this->lastRecords as $customer) {
                    if (!empty($customer['CodeStoreView'])) {
                        $storeCode = $customer['CodeStoreView'];
                        $storeId = $this->getStoreByCode($storeCode);
                        if ($storeId) {
                            $this->storeManager->setCurrentStore($storeId);
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            return;
        }
    }

    private function getStoreByCode($code)
    {
        try {
            $store = $this->storeRepository->get($code);
            return $store->getId();
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
            return false;
        }

        return false;
    }
}
