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

use Magento\ScheduledImport\Model\ScheduledImport;
use Magento\Framework\App\Area;
use Magento\Framework\DataObject;

class Run extends \Webkul\ScheduledImport\Controller\Adminhtml\Import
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
     * @var $designInterface
     */
    private $designInterface;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\Registry $coreRegistry
     * @param \Magento\Framework\View\DesignInterface $designInterface
     * @param \Webkul\ScheduledImport\Model\ScheduledImportFactory $scheduledImportFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Registry $coreRegistry,
        \Magento\Framework\View\DesignInterface $designInterface,
        \Webkul\ScheduledImport\Model\ScheduledImportFactory $scheduledImportFactory
    ) {
        $this->scheduledImportFactory = $scheduledImportFactory;
        $this->designInterface = $designInterface;
        parent::__construct($context, $coreRegistry);
    }

    /**
     * Run Import
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();

        $id = $this->getRequest()->getParam('id');
        if ($id) {
            $result = false;
            try {
                $design = $this->designInterface;
                $area = $design->getArea();
                $theme = $design->getDesignTheme();
                $design->setDesignTheme(
                    $design->getConfigurationDesignTheme(Area::AREA_FRONTEND),
                    Area::AREA_FRONTEND
                );

                $result = $this->doScheduledJobRun($id);
                $design->setDesignTheme($theme, $area);
            } catch (\Exception $e) {
                $this->messageManager->addError($e->getMessage());
            }

            if ($result) {
                $this->messageManager->addSuccess(__('Scheduled Import Ran.'));
            } else {
                $this->messageManager->addError(__('We can\'t run the scheduled import right now, see error log for details.'));
            }
        } else {
            $this->messageManager->addError(__('Scheduled import\'s id not found.'));
        }

        // go to grid
        return $resultRedirect->setPath('*/*/');
    }

    /**
     * doScheduledJobRun
     * @param int $id
     * @return void
     */
    private function doScheduledJobRun($id)
    {
        $scheduledImport = $this->scheduledImportFactory->create()->load($id);

        $result = false;
        if ($scheduledImport && ($scheduledImport->getStatus())) {
            $result = $scheduledImport->doScheduledJobRun();
            // $scheduledImport->doReindexAndCleanCache();
        }

        return $result;
    }
}
