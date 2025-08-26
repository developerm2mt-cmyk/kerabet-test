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
namespace Webkul\Popup\Model\ResourceModel\PopupDataList\Grid;

use Magento\Framework\View\Element\UiComponent\DataProvider\SearchResult;

class Collection extends SearchResult
{
    /**
     * Init
     */
    protected function _initSelect()
    {
        $this->addFilterToMap('entity_id', 'main_table.entity_id');
        $this->addFilterToMap('name', 'webkulpopupdataname.value');
        parent::_initSelect();
    }
}
