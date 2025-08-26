<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_StoreOptimization
 * @author    Webkul Software Private Limited
 * @copyright Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Webkul\StoreOptimization\Controller\Adminhtml\Warmup;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Controller\ResultFactory;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Exception\InputException;

class Clear extends Action
{

    /**
     * Authorization level of a basic admin session
     *
     * @var ADMIN_RESOURCE
     */
    public const ADMIN_RESOURCE = 'Webkul_StoreOptimization::settings';

    /**
     * @var Magento\Framework\App\Filesystem\DirectoryList
     */
    protected $directoryList;

    /**
     * @var \Magento\Framework\Filesystem\Driver\File
     */
    protected $driver;

    /**
     * @var \Magento\Framework\Filesystem\Io\File
     */
    protected $file;

    /**
     *
     * @param Context $context
     * @param \Magento\Framework\App\Filesystem\DirectoryList $directoryList
     * @param \Magento\Framework\Filesystem\Driver\File $driver
     * @param \Magento\Framework\Filesystem\Io\File $file
     */
    public function __construct(
        Context $context,
        \Magento\Framework\App\Filesystem\DirectoryList $directoryList,
        \Magento\Framework\Filesystem\Driver\File $driver,
        \Magento\Framework\Filesystem\Io\File $file
    ) {
        $this->directoryList = $directoryList;
        $this->file = $file;
        $this->driver = $driver;
        parent::__construct($context);
    }

    /**
     * Crear Log
     *
     * @return json
     */
    public function execute()
    {
        $responseContent = [];
        try {
            $logFile = $this->directoryList->getPath(DirectoryList::LOG).'/cache-warmup.log';
            if ($this->file->fileExists($logFile)) {
                $fd = $this->driver->fileOpen($logFile, 'w');
                $this->driver->fileWrite($fd, '');
                $responseContent = [
                    'success' => true,
                    'error_message' => __('log successfully cleared.')
                ];
            } else {
                throw new \Magento\Framework\Exception\LocalizedException(__("no log file found"));
            }
        } catch (\Exception $e) {
            $responseContent = [
                'success' => false,
                'error_message' => __($e->getMessage())
            ];
        }
        
        /**
         * @var \Magento\Framework\Controller\Result\Json $resultJson
         */
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $resultJson->setData($responseContent);
        return $resultJson;
    }
   
    /**
     * Check for is allowed
     *
     * @return boolean
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed(self::ADMIN_RESOURCE);
    }
}
