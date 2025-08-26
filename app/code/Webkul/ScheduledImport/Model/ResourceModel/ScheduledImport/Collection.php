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

namespace Webkul\ScheduledImport\Model\ResourceModel\ScheduledImport;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    /**
     * @var $_idFieldName
     */
    protected $_idFieldName = 'entity_id';

    /**
     * @var $_eventPrefix
     */
    protected $_eventPrefix = 'webkul_scheduled_import_collection';

    /**
     * @var $_eventObject
     */
    protected $_eventObject = 'webkul_scheduled_import_collection';

    /**
     * Define resource model
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            \Webkul\ScheduledImport\Model\ScheduledImport::class,
            \Webkul\ScheduledImport\Model\ResourceModel\ScheduledImport::class
        );
    }
}
