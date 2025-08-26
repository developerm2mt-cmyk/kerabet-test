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

namespace Webkul\ScheduledImport\Model;

use Magento\Framework\Api\DataObjectHelper;
use Magento\Framework\Api\ExtensibleDataObjectConverter;
use Magento\Framework\Api\ExtensionAttribute\JoinProcessorInterface;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Reflection\DataObjectProcessor;
use Magento\Store\Model\StoreManagerInterface;
use Webkul\ScheduledImport\Api\Data\ScheduledImportInterfaceFactory;
use Webkul\ScheduledImport\Api\Data\ScheduledImportSearchResultsInterfaceFactory;
use Webkul\ScheduledImport\Api\ScheduledImportRepositoryInterface;
use Webkul\ScheduledImport\Model\ResourceModel\ScheduledImport as ResourceScheduledImport;
use Webkul\ScheduledImport\Model\ResourceModel\ScheduledImport\CollectionFactory as ScheduledImportCollectionFactory;

class ScheduledImportRepository implements ScheduledImportRepositoryInterface
{
    /**
     * @var $resource
     */
    protected $resource;

    /**
     * @var $scheduledImportFactory
     */
    protected $scheduledImportFactory;

    /**
     * @var $scheduledImportCollectionFactory
     */
    protected $scheduledImportCollectionFactory;

    /**
     * @var $searchResultsFactory
     */
    protected $searchResultsFactory;

    /**
     * @var $dataObjectHelper
     */
    protected $dataObjectHelper;

    /**
     * @var $dataObjectProcessor
     */
    protected $dataObjectProcessor;

    /**
     * @var $dataScheduledImportFactory
     */
    protected $dataScheduledImportFactory;

    /**
     * @var $extensionAttributesJoinProcessor
     */
    protected $extensionAttributesJoinProcessor;

    /**
     * @var $storeManager
     */
    private $storeManager;

    /**
     * @var $collectionProcessor
     */
    private $collectionProcessor;

    /**
     * @var $extensibleDataObjectConverter
     */
    protected $extensibleDataObjectConverter;

    /**
     * @param ResourceScheduledImport $resource
     * @param ScheduledImportFactory $scheduledImportFactory
     * @param ScheduledImportInterfaceFactory $dataScheduledImportFactory
     * @param ScheduledImportCollectionFactory $scheduledImportCollectionFactory
     * @param ScheduledImportSearchResultsInterfaceFactory $searchResultsFactory
     * @param DataObjectHelper $dataObjectHelper
     * @param DataObjectProcessor $dataObjectProcessor
     * @param StoreManagerInterface $storeManager
     * @param CollectionProcessorInterface $collectionProcessor
     * @param JoinProcessorInterface $extensionAttributesJoinProcessor
     * @param ExtensibleDataObjectConverter $extensibleDataObjectConverter
     */
    public function __construct(
        ResourceScheduledImport $resource,
        ScheduledImportFactory $scheduledImportFactory,
        ScheduledImportInterfaceFactory $dataScheduledImportFactory,
        ScheduledImportCollectionFactory $scheduledImportCollectionFactory,
        ScheduledImportSearchResultsInterfaceFactory $searchResultsFactory,
        DataObjectHelper $dataObjectHelper,
        DataObjectProcessor $dataObjectProcessor,
        StoreManagerInterface $storeManager,
        CollectionProcessorInterface $collectionProcessor,
        JoinProcessorInterface $extensionAttributesJoinProcessor,
        ExtensibleDataObjectConverter $extensibleDataObjectConverter
    ) {
        $this->resource = $resource;
        $this->scheduledImportFactory = $scheduledImportFactory;
        $this->scheduledImportCollectionFactory = $scheduledImportCollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->dataObjectHelper = $dataObjectHelper;
        $this->dataScheduledImportFactory = $dataScheduledImportFactory;
        $this->dataObjectProcessor = $dataObjectProcessor;
        $this->storeManager = $storeManager;
        $this->collectionProcessor = $collectionProcessor;
        $this->extensionAttributesJoinProcessor = $extensionAttributesJoinProcessor;
        $this->extensibleDataObjectConverter = $extensibleDataObjectConverter;
    }

    /**
     * {@inheritdoc}
     */
    public function save(
        \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface $scheduledImport
    ) {
        $scheduledImportData = $this->extensibleDataObjectConverter->toNestedArray(
            $scheduledImport,
            [],
            \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface::class
        );

        $scheduledImportModel = $this->scheduledImportFactory->create()->setData($scheduledImportData);

        try {
            $this->resource->save($scheduledImportModel);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__(
                'Could not save the scheduledImport: %1',
                $exception->getMessage()
            ));
        }
        return $scheduledImportModel;
    }

    /**
     * {@inheritdoc}
     */
    public function get($entityId)
    {
        $scheduledImport = $this->scheduledImportFactory->create();
        $this->resource->load($scheduledImport, $entityId);
        if (!$scheduledImport->getId()) {
            throw new NoSuchEntityException(__('ScheduledImport with id "%1" does not exist.', $entityId));
        }
        return $scheduledImport;
    }

    /**
     * {@inheritdoc}
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $criteria
    ) {
        $collection = $this->scheduledImportCollectionFactory->create();

        $this->extensionAttributesJoinProcessor->process(
            $collection,
            \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface::class
        );

        $this->collectionProcessor->process($criteria, $collection);

        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($criteria);

        $items = [];
        foreach ($collection as $model) {
            $items[] = $model;
        }

        $searchResults->setItems($items);
        $searchResults->setTotalCount($collection->getSize());
        return $searchResults;
    }

    /**
     * {@inheritdoc}
     */
    public function delete(
        \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface $scheduledImport
    ) {
        try {
            $scheduledImportModel = $this->scheduledImportFactory->create();
            $this->resource->load($scheduledImportModel, $scheduledImport->getEntityId());
            $this->resource->delete($scheduledImportModel);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the ScheduledImport: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function deleteById($entityId)
    {
        return $this->delete($this->get($entityId));
    }
}
