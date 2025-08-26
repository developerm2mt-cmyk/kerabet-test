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

namespace Webkul\ScheduledImport\Api\Data;

interface ScheduledImportSearchResultsInterface extends \Magento\Framework\Api\SearchResultsInterface
{
    /**
     * Get ScheduledImport list.
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface[]
     */
    public function getItems();

    /**
     * Set entity_id list.
     * @param \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
