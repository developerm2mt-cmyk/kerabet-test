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
use Webkul\Popup\Model\ResourceModel\PopupReport as ResourcePopupReport;

class PopupReport extends AbstractModel
{
    /**
     * Initialize resource model
     */
    public function _construct()
    {
        $this->_init(ResourcePopupReport::class);
    }
}
