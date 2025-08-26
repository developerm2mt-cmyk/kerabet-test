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

namespace Webkul\ScheduledImport\Api;

use Magento\Framework\Api\SearchCriteriaInterface;

interface ScheduledImportRepositoryInterface
{
    /**
     * Save ScheduledImport
     * @param \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface $scheduledImport
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(
        \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface $scheduledImport
    );

    /**
     * Retrieve ScheduledImport
     * @param string $entityId
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get($entityId);

    /**
     * Retrieve ScheduledImport matching the specified criteria.
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    );

    /**
     * Delete ScheduledImport
     * @param \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface $scheduledImport
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(
        \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface $scheduledImport
    );

    /**
     * Delete ScheduledImport by ID
     * @param string $entityId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($entityId);
}
