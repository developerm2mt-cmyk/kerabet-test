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

use Magento\Framework\Controller\ResultFactory;
use Magento\Backend\App\Action\Context;
use Magento\Ui\Component\MassAction\Filter;
use Webkul\ScheduledImport\Api\ScheduledImportRepositoryInterface;
use Webkul\ScheduledImport\Model\ResourceModel\ScheduledImport\CollectionFactory;

class MassEnable extends \Magento\Backend\App\Action
{
    /**
     * Authorization level of a basic admin session
     * @see _isAllowed()
     */
    const ADMIN_RESOURCE = 'Webkul_ScheduledImport::scheduled_import';

    /**
     * @var Filter
     */
    protected $filter;

    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * @var ScheduledImportRepositoryInterface
     */
    protected $scheduledImportRepository;

    /**
     * @param Context                   $context
     * @param Filter                    $filter
     * @param CollectionFactory         $collectionFactory
     * @param ScheduledImportRepositoryInterface $scheduledImportRepository
     */
    public function __construct(
        Context $context,
        Filter $filter,
        CollectionFactory $collectionFactory,
        ScheduledImportRepositoryInterface $scheduledImportRepository
    ) {
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
        $this->scheduledImportRepository = $scheduledImportRepository;
        parent::__construct($context);
    }

    /**
     * Execute action
     * It call when admin set enable state on some scheduled import(s)
     * @return \Magento\Backend\Model\View\Result\Redirect
     * @throws \Magento\Framework\Exception\LocalizedException|\Exception
     */
    public function execute()
    {
        $collection = $this->filter->getCollection(
            $this->collectionFactory->create()
        );

        $count = 0;
        $alreadyEnabled = 0;

        foreach ($collection->getItems() as $item) {
            $obj = $this->scheduledImportRepository->get($item->getEntityId());
            if ($obj->getStatus() == 0) {
                $obj->setStatus(1);
                $this->saveStatus($obj);
                $count++;
            } else {
                $alreadyEnabled++;
            }
        }

        if ($alreadyEnabled == $collection->getSize()) {
            $this->messageManager->addSuccess(
                __('Selected scheduled import(s) are already enabled.')
            );
        } else {
            if ($count == 0) {
                $this->messageManager->addNotice(
                    __('No scheduled import(s) are found disabled.')
                );
            } else {
                $this->messageManager->addSuccess(
                    __('A total of %1 scheduled import(s) have been enabled.', $count)
                );
            }
            if ($alreadyEnabled) {
                $this->messageManager->addNotice(
                    __(
                        'You are trying to enable, %1 already enabled scheduled import(s) which can\'t be enable again.',
                        $alreadyEnabled
                    )
                );
            }
        }

        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultFactory->create(
            ResultFactory::TYPE_REDIRECT
        );

        return $resultRedirect->setPath('*/*/');
    }

    /**
     * Save Enabled Status
     * @param \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface $obj
     * @return void
     */
    private function saveStatus($obj)
    {
        $this->scheduledImportRepository->save($obj);
    }
}
