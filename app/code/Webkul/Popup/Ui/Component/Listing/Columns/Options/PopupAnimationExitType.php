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

class PopupAnimationExitType implements OptionSourceInterface
{
    /**
     * Get popup animation exit type function
     */
    public function toOptionArray()
    {
        $options = [
            [
                'label' => __('None'),
                'value' => 0
            ],
            [
                'label' => __('BounceOut'),
                'value' => __('bounceOut')
            ],
            [
                'label' => __('BounceOutDown'),
                'value' => __('bounceOutDown')
            ],
            [
                'label' => __('BounceOutLeft'),
                'value' => __('bounceOutLeft')
            ],
            [
                'label' => __('BounceOutRight'),
                'value' => __('bounceOutRight')
            ],
            [
                'label' => __('BounceOutUp'),
                'value' => __('bounceOutUp')
            ],
        ];

        return $options;
    }
}
