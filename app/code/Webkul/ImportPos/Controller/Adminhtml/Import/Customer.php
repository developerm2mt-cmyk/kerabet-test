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
namespace Webkul\ImportPos\Controller\Adminhtml\Import;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;

class Customer extends Action
{
    /**
     * @var \Magento\Framework\Controller\Result\JsonFactory
     */
    protected $resultJsonFactory;
    
    /**
     * @var \Webkul\ImportPos\Model\Importer
     */
    protected $importer;

    /**
     * @param Context $context
     * @param \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
     * @param \Webkul\ImportPos\Model\Importer $Importer
     */
    public function __construct(
        Context $context,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        \Webkul\ImportPos\Model\Importer $importer
    ) {
        $this->resultJsonFactory = $resultJsonFactory;
        $this->importer = $importer;
        parent::__construct($context);
    }

    /**
     * @return string
     */
    public function execute()
    {
        $data = $this->getRequest()->getParams();
        $response = [
            'status'  => true,
            'message' => ''
        ];

        $result = $this->importer->importCustomers($data['threshold'], $data['processed_records']);
        $response = array_merge($response, $result);

        return $this->resultJsonFactory->create()->setJsonData(json_encode($response));
    }
}
