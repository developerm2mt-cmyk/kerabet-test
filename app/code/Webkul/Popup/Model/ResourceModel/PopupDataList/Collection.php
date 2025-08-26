<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_Popup
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Webkul\Popup\Model\ResourceModel\PopupDataList;

use \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use \Webkul\Popup\Model\PopupDataList as Model;
use \Webkul\Popup\Model\ResourceModel\PopupDataList as ResourceModel;

class Collection extends AbstractCollection
{
    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(Model::class, ResourceModel::class);
    }
}
