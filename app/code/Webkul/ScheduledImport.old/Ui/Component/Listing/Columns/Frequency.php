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

class Frequency extends Column
{
    /**
     * Prepare Data Source.
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            $fieldName = 'freq';
            foreach ($dataSource['data']['items'] as &$item) {
                if ($item[$fieldName] == ScheduledImportCodesInterface::FREQUENCY_DAILY) {
                    $item[$fieldName] = __('Daily');
                } elseif ($item[$fieldName] == ScheduledImportCodesInterface::FREQUENCY_WEEKLY) {
                    $item[$fieldName] = __('Weekly');
                } elseif ($item[$fieldName] == ScheduledImportCodesInterface::FREQUENCY_MONTHLY) {
                    $item[$fieldName] = __('Monthly');
                } else {
                    $item[$fieldName] = '';
                }
            }
        }

        return $dataSource;
    }
}
