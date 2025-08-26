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

class FrequencyType implements OptionSourceInterface
{
    /**
     * Get frequency type function
     */
    public function toOptionArray()
    {
        $options = [
            [
                'label' => __('None'),
                'value' => 0
            ],
            [
                'label' => __('Every URL Hit'),
                'value' => 1
            ],
            [
                'label' => __('Once in Session'),
                'value' => 2
            ],
            [
                'label' => __('In a Day'),
                'value' => 3
            ],
            [
                'label' => __('Only one time'),
                'value' => 4
            ],
        ];

        return $options;
    }
}
