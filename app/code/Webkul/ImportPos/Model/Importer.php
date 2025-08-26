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

class Importer
{
    const POSDATABASE = 'pos_db';
    const CUSTOMERTABLE = 'VIEW_WEB_CLI_CLIENTES';

    private $connection;

    private $newObjects = 0;

    public function __construct(
        DataHelper $helper,
        ResourceConnection $resource,
        \Magento\Customer\Model\AccountManagement $accountManager,
        \Magento\Customer\Api\Data\CustomerInterfaceFactory $customerFactory,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository
    ) {
        $this->helper = $helper;
        $this->resource = $resource;
        $this->accountManager = $accountManager;
        $this->customerFactory = $customerFactory;
        $this->customerRepository = $customerRepository;
    }

    private function callAccountStatementProcedure($clientCode, $date)
    {
        $resultSet = [];
        try {
            $this->connection = $this->resource->getConnection(self::POSDATABASE);
            $query = "CALL `WEB_CLI_Clientes_Select_Deudas`({$date}, {$clientCode})";
            $resultSet = $this->connection->fetchAll($query);
        }  catch (\Exception $e) {
            return $resultSet;
        }

        return $resultSet;
    }

    public function importCustomers($threshold, $processedRecords)
    {
        $this->newObjects = 0;
        $response = [
            'status' => true,
            'message' => '',
            'accountsCreated' => 0
        ];
        try {
            $this->connection = $this->resource->getConnection(self::POSDATABASE);
            $table = self::CUSTOMERTABLE;
            $query = "Select * FROM {$table} LIMIT {$threshold} OFFSET {$processedRecords};";
            $resultSet = $this->connection->fetchAll($query);
            if (count($resultSet) <= 0) {
                $response['message'] = 'No more data found';
                $response['status'] = false;
                $response['accountsCreated'] = 0;
                return $response;
            }

            foreach ($resultSet as $key => $data) {
                $data['key'] = $key;
                $data['email'] = trim($data['Email']);
                $data['firstname'] = trim($data['Nombre']);
                $data['lastname'] = ' ';
                $this->createCustomerAccount($data);
            }
            $response['accountsCreated'] = $this->newObjects;
            //$response['result'] = json_encode($resultSet);
        } catch (\Exception $e) {
            $response['message'] = $e->getMessage();
            $response['status'] = false;
            $response['accountsCreated'] = $this->newObjects;
        }

        return $response;
    }

    private function createCustomerAccount($data)
    {
        if (!empty($data['firstname']) && !empty($data['email'])) {
            $key = $data['key'];
            $email = $data['email'];
            // $email = "test@webkul.com";
            if (!$this->checkCustomerExist($email)) {
                $customer = $this->customerFactory->create();
                $customer->setStoreId($this->helper->getStoreId())
                    ->setWebsiteId($this->helper->getWebsiteId())
                    ->setFirstname($data['firstname'])
                    ->setLastname($data['lastname'])
                    ->setEmail($email)
                    ->setGroupId(1);

                // $this->accountManager->createAccount($customer, $password = null, $redirectUrl = '');
                if ($this->saveCustomer($customer)) {
                    $this->newObjects++;
                }
            }
        }
    }

    /**
     * return customer
     *
     * @return bool
     */
    private function saveCustomer($customer)
    {
        try {
            $this->customerRepository->save($customer);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * return customer
     *
     * @return bool
     */
    private function checkCustomerExist($email)
    {
        try {
            $this->customerRepository->get($email);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getAccountStatement($clientCode, $date = "today"): array
    {
        $dateString = date("Ymd", strtotime($date));
        $resultSet = $this->callAccountStatementProcedure($clientCode, $dateString);
        return $resultSet;
    }
}
