<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_ScheduledImport
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */

namespace Webkul\ScheduledImport\Ui\Component\Listing\Options;

use Webkul\ScheduledImport\Api\ScheduledImportCodesInterface;

class Frequency implements \Magento\Framework\Data\OptionSourceInterface
{
    /**
     * @inheritDoc
     */
    public function toOptionArray()
    {
        return [
            [
                'value' => ScheduledImportCodesInterface::FREQUENCY_DAILY,
                'label' => __('Daily')
            ],
            [
                'value' => ScheduledImportCodesInterface::FREQUENCY_WEEKLY,
                'label' => __('Weekly')
            ],
            [
                'value' => ScheduledImportCodesInterface::FREQUENCY_MONTHLY,
                'label' => __('Monthly')
            ]
        ];
    }
}
