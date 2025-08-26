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

class EnableDisable extends Column
{
    /**
     * Prepare Data Source.
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            $fieldName = 'status';
            foreach ($dataSource['data']['items'] as &$item) {
                if ($item[$fieldName] == ScheduledImportCodesInterface::ENABLED) {
                    $item[$fieldName] = __('Enabled');
                } else {
                    $item[$fieldName] = __('Disabled');
                }
            }
        }

        return $dataSource;
    }
}
