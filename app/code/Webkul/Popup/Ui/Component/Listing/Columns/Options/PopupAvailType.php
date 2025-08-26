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

class PopupAvailType implements OptionSourceInterface
{
    /**
     * Get popup availablity type function
     */
    public function toOptionArray()
    {
        $options = [
            [
                'label' => __('None'),
                'value' => 0
            ],
            [
                'label' => __('On scroll x% from the top?'),
                'value' => 1
            ],
            [
                'label' => __('On page load'),
                'value' => 2
            ],
            // [
            //     'label' => __('Exit tab'),
            //     'value' => 3
            // ],
            // [
            //     'label' => __('Timmer'),
            //     'value' => 4
            // ],
            [
                'label' => __('On Click Class Match'),
                'value' => 5
            ],
            [
                'label' => __('On Click Id Match'),
                'value' => 6
            ],
        ];

        return $options;
    }
}
