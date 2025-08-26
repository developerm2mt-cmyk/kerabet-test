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

class PopupAnimationEntrenceType implements OptionSourceInterface
{
    /**
     * Get popup animation entrence type function
     */
    public function toOptionArray()
    {
        $options = [
            [
                'label' => __('None'),
                'value' => 0
            ],
            [
                'label' => __('BounceIn'),
                'value' => __('bounceIn')
            ],
            [
                'label' => __('BounceInDown'),
                'value' => __('bounceInDown')
            ],
            [
                'label' => __('BounceInLeft'),
                'value' => __('bounceInLeft')
            ],
            [
                'label' => __('BounceInRight'),
                'value' => __('bounceInRight')
            ],
            [
                'label' => __('BounceInUp'),
                'value' => __('bounceInUp')
            ],
        ];

        return $options;
    }
}
