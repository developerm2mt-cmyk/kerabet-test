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

class MassDelete extends \Magento\Backend\App\Action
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
     * It call when admin want to delete some scheduled import(s)
     * @return \Magento\Backend\Model\View\Result\Redirect
     * @throws \Magento\Framework\Exception\LocalizedException|\Exception
     */
    public function execute()
    {
        $collection = $this->filter->getCollection(
            $this->collectionFactory->create()
        );

        $count = $collection->getSize();
        foreach ($collection->getItems() as $item) {
            $this->deleteScheduledImportById($item->getEntityId());
        }

        $this->messageManager->addSuccess(
            __('A total of %1 scheduled import(s) have been deleted.', $count)
        );

        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultFactory->create(
            ResultFactory::TYPE_REDIRECT
        );

        return $resultRedirect->setPath('*/*/');
    }

    /**
     * Do delete scheduled import by id
     * @param int $id
     * @return void
     */
    private function deleteScheduledImportById($id)
    {
        $this->scheduledImportRepository->deleteById($id);
    }
}
