<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_ScheduledImport
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */

declare(strict_types=1);

namespace Webkul\ScheduledImport\Controller\Adminhtml\Import;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Event\ManagerInterface as EventManager;
use Magento\Framework\Registry;
use Symfony\Component\Process\PhpExecutableFinder;
use Magento\Framework\Shell;

class Save extends \Magento\Backend\App\Action
{
    /**
     * Authorization level of a basic admin session
     * @see _isAllowed()
     */
    const ADMIN_RESOURCE = 'Webkul_ScheduledImport::scheduled_import';

    /**
     * @var Magento\Framework\App\Request\DataPersistorInterface
     */
    protected $dataPersistor;

    /**
     * @var \Webkul\ScheduledImport\Model\ScheduledImportFactory
     */
    private $scheduledImportFactory;

    /**
     * @var \Webkul\StorePickup\Helper\Data
     */
    private $dataHelper;

    /**
     * @var EventManager
     */
    private $eventManager;

    /**
     * @var $phpExecutableFinder
     */
    protected $phpExecutableFinder;

    /**
     * @var $shellBackground
     */
    protected $shellBackground;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\App\Request\DataPersistorInterface $dataPersistor
     * @param \Webkul\ScheduledImport\Model\ScheduledImportFactory $scheduledImportFactory
     * @param Magento\Framework\Event\ManagerInterface $eventManager
     * @param PhpExecutableFinder $phpExecutableFinder
     * @param Shell $shellBackground
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\App\Request\DataPersistorInterface $dataPersistor,
        \Webkul\ScheduledImport\Model\ScheduledImportFactory $scheduledImportFactory,
        EventManager $eventManager,
        PhpExecutableFinder $phpExecutableFinder,
        Shell $shellBackground
    ) {
        $this->dataPersistor = $dataPersistor;
        $this->scheduledImportFactory = $scheduledImportFactory;
        $this->eventManager = $eventManager;
        $this->phpExecutableFinder = $phpExecutableFinder;
        $this->shellBackground = $shellBackground;
        parent::__construct($context);
    }

    /**
     * Save action
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();

        if ($data) {
            $id = $this->getRequest()->getParam('entity_id');
            // $data['entity_type'] = 'catalog_product';
            $data['file_info']['server_type'] = 'file';
            $data['operation_type'] = 'import';

            $model = $model = $this->scheduledImportFactory->create();
            if ($id) {
                $model = $model->load($id);
                if (!$model->getId()) {
                    $this->messageManager->addErrorMessage(__('This Stores no longer exists.'));
                    return $resultRedirect->setPath('*/*/');
                }
            }

            $model->setData($data);

            try {
                $model->save();
                $this->messageManager->addSuccessMessage(__('You saved the scheduled import.'));
                $this->doCleanCache();

                $this->dataPersistor->clear('webkul_scheduledimport_import');

                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['id' => $model->getId()]);
                }
                return $resultRedirect->setPath('*/*/');
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the scheduled import.'));
            }

            $this->dataPersistor->set('webkul_scheduledimport_import', $data);
            return $resultRedirect->setPath('*/*/edit', ['id' => $this->getRequest()->getParam('id')]);
        }

        return $resultRedirect->setPath('*/*/');
    }

    /**
     * do clean cache
     * @return void
     */
    public function doCleanCache()
    {
        $php = $this->phpExecutableFinder->find() ?: 'php';

        // It was used for SITEGROUND server as the php versions were different for web and command line
        // if (stripos($php, 'php-cli') === false) {
        //     $php = str_replace('/bin/php', '/bin/php-cli', $php);
        // }

        $command = $php . ' ' . BP . '/bin/magento cache:flush';
        $this->shellBackground->execute($command);
    }
}
