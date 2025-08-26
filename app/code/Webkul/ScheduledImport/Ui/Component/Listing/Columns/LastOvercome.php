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

class LastOvercome extends Column
{
    /**
     * Prepare Data Source.
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            $fieldName = 'is_success';
            foreach ($dataSource['data']['items'] as &$item) {
                if ($item[$fieldName] == ScheduledImportCodesInterface::OVERCOME_FAILED) {
                    $item[$fieldName] = _('Failed');
                } elseif ($item[$fieldName] == ScheduledImportCodesInterface::OVERCOME_SUCCESS) {
                    $item[$fieldName] = __('Successful');
                } elseif ($item[$fieldName] == ScheduledImportCodesInterface::OVERCOME_PENDING) {
                    $item[$fieldName] = __('Pending');
                } else {
                    $item[$fieldName] = __('N/A');
                }
            }
        }

        return $dataSource;
    }
}
