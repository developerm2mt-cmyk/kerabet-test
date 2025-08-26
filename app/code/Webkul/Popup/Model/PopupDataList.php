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
namespace Webkul\Popup\Model;

use Magento\Framework\Model\AbstractModel;
use Webkul\Popup\Model\ResourceModel\PopupDataList as ResourcePopupDataList;

class PopupDataList extends AbstractModel
{
    /**
     * Initialize resource model
     */
    public function _construct()
    {
        $this->_init(ResourcePopupDataList::class);
    }
}
