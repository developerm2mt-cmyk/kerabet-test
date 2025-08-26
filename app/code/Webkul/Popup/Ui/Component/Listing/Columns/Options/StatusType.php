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

class StatusType implements OptionSourceInterface
{
    /**
     * Get Enable and Disable function
     */
    public function toOptionArray()
    {
        $options = [
            [
                'label' => __('Disabled'),
                'value' => 0
            ],
            [
                'label' => __('Enabled'),
                'value' => 1
            ],
        ];

        return $options;
    }
}
