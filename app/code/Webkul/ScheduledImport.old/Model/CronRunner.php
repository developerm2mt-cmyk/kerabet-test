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

class CronRunner
{
    /**
     * @var \Magento\ScheduledImportExport\Model\Scheduled\OperationFactory
     */
    protected $scheduledImportFactory;

    /**
     * @param \Webkul\ScheduledImport\Model\ScheduledImportFactory $scheduledImportFactory
     */
    public function __construct(
        \Webkul\ScheduledImport\Model\ScheduledImportFactory $scheduledImportFactory
    ) {
        $this->scheduledImportFactory = $scheduledImportFactory;
    }

    /**
    * do Scheduled Job Run
    * @param object $scheduledImport
    * @return void
    */
    public function doScheduledJobRun($scheduledImport)
    {
        $jobCode = $scheduledImport->getJobCode();

        if ($jobCode) {
            $id = substr($jobCode, 17);
            $scheduledImport = $this->scheduledImportFactory->create()->load($id);

            $result = false;
            if ($scheduledImport && ($scheduledImport->getStatus())) {
                // $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
                // $logger = $objectManager->get('Psr\Log\LoggerInterface');
                // $min = date("i");
                // $change = 0;
                // $logger->info("MIN: {$min}");
                // while ($change != 7) {
                //     if (date("i") > $min) {
                //         $min = date("i");
                //         $change ++;
                //         $logger->info("MIN: {$min}");
                //     }
                // }
                $result = $scheduledImport->doScheduledJobRun();
                // if ($result) {
                //     $scheduledImport->doReindexAndCleanCache();
                // }
            }
            // $logger->info("MIN Completed");
            return $result;
        }

        return false;
    }
}
