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

namespace Webkul\Popup\Ui\Component\Listing\Columns\Options;

use Magento\Framework\Data\OptionSourceInterface;

class ClosePopupEscType implements OptionSourceInterface
{
    /**
     * Get yes and no function
     */
    public function toOptionArray()
    {
        $options = [
            [
                'label' => __('No'),
                'value' => 0
            ],
            [
                'label' => __('Yes'),
                'value' => 1
            ],
        ];

        return $options;
    }
}
