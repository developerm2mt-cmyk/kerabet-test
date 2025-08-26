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

class EnableDisable implements \Magento\Framework\Data\OptionSourceInterface
{
    /**
     * @inheritDoc
     */
    public function toOptionArray()
    {
        return [
            [
                'value' => ScheduledImportCodesInterface::ENABLED,
                'label' => __('Enabled')
            ],
            [
                'value' => ScheduledImportCodesInterface::DISABLED,
                'label' => __('Disabled')
            ]
        ];
    }
}
