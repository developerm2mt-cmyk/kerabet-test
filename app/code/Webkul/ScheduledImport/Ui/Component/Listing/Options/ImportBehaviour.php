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

class ImportBehaviour implements \Magento\Framework\Data\OptionSourceInterface
{
    /**
     * @inheritDoc
     */
    public function toOptionArray()
    {
        return [
            [
                'value' => ScheduledImportCodesInterface::BEHAVIOUR_APPEND,
                'label' => __('Add/Update')
            ],
            [
                'value' => ScheduledImportCodesInterface::BEHAVIOUR_REPLACE,
                'label' => __('Replace')
            ],
            [
                'value' => ScheduledImportCodesInterface::BEHAVIOUR_DELETE,
                'label' => __('Delete')
            ]
        ];
    }
}
