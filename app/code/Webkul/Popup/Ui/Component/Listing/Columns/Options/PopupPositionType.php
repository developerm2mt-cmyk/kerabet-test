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

class PopupPositionType implements OptionSourceInterface
{
    /**
     * Get popup position type function
     */
    public function toOptionArray()
    {
        $options = [
            [
                'label' => __('None'),
                'value' => 0
            ],
            [
                'label' => __('Top Left'),
                'value' => 1
            ],
            [
                'label' => __('Left'),
                'value' => 2
            ],
            [
                'label' => __('Bottom Left'),
                'value' => 3
            ],
            [
                'label' => __('Top Center'),
                'value' => 4
            ],
            [
                'label' => __('Center'),
                'value' => 5
            ],
            [
                'label' => __('Bottom Center'),
                'value' => 6
            ],
            [
                'label' => __('Top Right'),
                'value' => 7
            ],
            [
                'label' => __('Right'),
                'value' => 8
            ],
            [
                'label' => __('Bottom Right'),
                'value' => 9
            ],
        ];

        return $options;
    }
}
