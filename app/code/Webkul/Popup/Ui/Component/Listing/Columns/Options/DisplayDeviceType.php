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

class DisplayDeviceType implements OptionSourceInterface
{
    /**
     * Get Website, Mobile and Both function
     */
    public function toOptionArray()
    {
        $options = [
            [
                'label' => __('Website'),
                'value' => 0
            ],
            [
                'label' => __('Mobile'),
                'value' => 1
            ],
            [
                'label' => __('Website and Mobile'),
                'value' => 2
            ],
        ];

        return $options;
    }
}
