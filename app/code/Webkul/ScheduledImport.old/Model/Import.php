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

namespace Webkul\ScheduledImport\Model;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\ImportExport\Model\Import\ErrorProcessing\ProcessingErrorAggregatorInterface;

class Import extends \Magento\ImportExport\Model\Import
{
    /**
     * do scheduled import
     * @param \Webkul\ScheduledImport\Model\ScheduledImport $scheduledImport
     * @return bool
     */
    public function doScheduledImport(\Webkul\ScheduledImport\Model\ScheduledImport $scheduledImport)
    {
        $sourceFile = $scheduledImport->getSourceFile($this);

        if ($sourceFile) {
            $validationStrategy = $scheduledImport->getForceImport()
                ? ProcessingErrorAggregatorInterface::VALIDATION_STRATEGY_SKIP_ERRORS
                : ProcessingErrorAggregatorInterface::VALIDATION_STRATEGY_STOP_ON_ERROR;

            $this->setData(self::FIELD_NAME_VALIDATION_STRATEGY, $validationStrategy);

            $this->createHistoryReport($sourceFile, $scheduledImport->getEntityType());

            $result = $this->validateSource(
                \Magento\ImportExport\Model\Import\Adapter::findAdapterFor(
                    $sourceFile,
                    $this->_filesystem->getDirectoryWrite(DirectoryList::VAR_DIR),
                    $this->getData(\Magento\ImportExport\Model\Import::FIELD_FIELD_SEPARATOR)
                )
            );

            if ($result
                || $scheduledImport->getForceImport()
                && !$this->getErrorAggregator()->hasFatalExceptions()
            ) {
                $result = $this->importSource();
            }

            if ($result) {
                $this->invalidateIndex();
            }

            return (bool)$result;
        }

        return false;
    }

    /**
     * Initialize
     * @param \Webkul\ScheduledImport\Model\ScheduledImport $scheduledImport
     * @return $this
     */
    public function initialize(\Webkul\ScheduledImport\Model\ScheduledImport $scheduledImport)
    {
        $fileInfo = $scheduledImport->getFileInfo();
        if (!is_array($fileInfo)) {
            $fileInfo = [];
        }
        $this->setData(
            array_merge(
                $fileInfo,
                [
                    'entity' => $scheduledImport->getEntityType(),
                    'behavior' => $scheduledImport->getBehavior(),
                    'operation_type' => $scheduledImport->getOperationType(),
                    'run_at' => $scheduledImport->getStartTime(),
                    'scheduled_operation_id' => $scheduledImport->getId(),
                ]
            )
        );

        return $this;
    }
}
