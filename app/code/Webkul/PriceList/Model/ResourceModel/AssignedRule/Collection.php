<?php
/**
 * Webkul Software.
 *
 * @category Webkul
 * @package Webkul_PriceList
 * @author Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license https://store.webkul.com/license.html
 */


namespace Webkul\PriceList\Model\ResourceModel\AssignedRule;

/**
 * Collection Class
 */
class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{

    protected $_idFieldName = 'id';

    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("Webkul\PriceList\Model\AssignedRule", "Webkul\PriceList\Model\ResourceModel\AssignedRule");
        $this->_map['fields']['entity_id'] = 'main_table.id';
    }
}
