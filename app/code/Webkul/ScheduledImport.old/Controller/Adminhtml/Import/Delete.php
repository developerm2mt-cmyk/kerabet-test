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

class Delete extends \Webkul\ScheduledImport\Controller\Adminhtml\Import
{
    /**
     * Authorization level of a basic admin session
     * @see _isAllowed()
     */
    const ADMIN_RESOURCE = 'Webkul_ScheduledImport::scheduled_import';

    /**
     * @var \Webkul\ScheduledImport\Model\ScheduledImportFactory
     */
    private $scheduledImportFactory;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\Registry $coreRegistry
     * @param \Webkul\ScheduledImport\Model\ScheduledImportFactory $scheduledImportFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Registry $coreRegistry,
        \Webkul\ScheduledImport\Model\ScheduledImportFactory $scheduledImportFactory
    ) {
        $this->scheduledImportFactory = $scheduledImportFactory;
        parent::__construct($context, $coreRegistry);
    }

    /**
     * Delete action
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        // check if we know what should be deleted
        $id = $this->getRequest()->getParam('id');
        if ($id) {
            try {
                // init model and delete
                $model = $this->scheduledImportFactory->create()->load($id);
                $model->delete();

                // display success message
                $this->messageManager->addSuccessMessage(__('You deleted the scheduled import.'));
                // go to grid
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                // display error message
                $this->messageManager->addErrorMessage($e->getMessage());
                // go back to edit form
                return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
            }
        }
        // display error message
        $this->messageManager->addErrorMessage(__('We can\'t find a scheduled import to delete.'));
        // go to grid
        return $resultRedirect->setPath('*/*/');
    }
}
