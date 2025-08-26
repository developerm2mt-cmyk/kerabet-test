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

namespace Webkul\ScheduledImport\Ui\Component\Listing\Columns;

use Magento\Ui\Component\Listing\Columns\Column;
use Webkul\ScheduledImport\Api\ScheduledImportCodesInterface;

class ImportBehaviour extends Column
{
    /**
     * Prepare Data Source.
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            $fieldName = 'behavior';
            foreach ($dataSource['data']['items'] as &$item) {
                if ($item[$fieldName] == ScheduledImportCodesInterface::BEHAVIOUR_APPEND) {
                    $item[$fieldName] = __('Add/Update');
                } elseif ($item[$fieldName] == ScheduledImportCodesInterface::BEHAVIOUR_REPLACE) {
                    $item[$fieldName] = __('Replace');
                } elseif ($item[$fieldName] == ScheduledImportCodesInterface::BEHAVIOUR_DELETE) {
                    $item[$fieldName] = __('Delete');
                }
            }
        }

        return $dataSource;
    }
}
