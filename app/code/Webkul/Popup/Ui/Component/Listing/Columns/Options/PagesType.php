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

class PagesType implements OptionSourceInterface
{
    /**
     * Get Pages type function
     */
    public function toOptionArray()
    {
        $options = [
            [
                'label' => __('None'),
                'value' => 0
            ],
            [
                'label' => __('All Pages'),
                'value' => 1
            ],
            [
                'label' => __('Specific Page'),
                'value' => 2
            ],
        ];

        return $options;
    }
}
