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

declare(strict_types=1);

namespace Webkul\ScheduledImport\Model;

use Magento\Framework\Api\AttributeValueFactory;
use Magento\Framework\Api\ExtensionAttributesFactory;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\Config\ValueInterface;
use Symfony\Component\Process\PhpExecutableFinder;
use Magento\Framework\Shell;

class ScheduledImport extends \Magento\Framework\Model\AbstractExtensibleModel implements
    \Magento\Framework\DataObject\IdentityInterface,
    \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
{
    /**
     * cache tag of schedules import
     * @var CACHE_TAG
     */
    const CACHE_TAG = 'webkul_scheduled_import';

    /**
     * @var $_cacheTag
     */
    protected $_cacheTag = 'webkul_scheduled_import';

    /**
     * @var $_eventPrefix
     */
    protected $_eventPrefix = 'webkul_scheduled_import';

    /**
     * Log directory
     */
    const LOG_DIR = 'import_export/';

    /**
     * File history directory
     */
    const FILE_HISTORY_DIR = 'history/';

    /**
     * Cron job id
     */
    const CRON_PATH = 'crontab/webkul_schedule_import/jobs/scheduled_import_%d/%s';

    /**
     * Cron model
     */
    const CRON_MODEL = 'Webkul\ScheduledImport\Model\CronRunner::doScheduledJobRun';

    /**
     * @var $dataHelper
     */
    protected $dataHelper;

    /**
     * @var $extendedCoreImport
     */
    protected $extendedCoreImport;

    /**
     * @var $filesystem
     */
    protected $filesystem;

    /**
     * @var [type]
     */
    protected $logger;

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var $emailHelper
     */
    protected $emailHelper;

    /**
     * @var $configValueFactory
     */
    protected $configValueFactory;

    /**
     * @var $phpExecutableFinder
     */
    protected $phpExecutableFinder;

    /**
     * @var $shellBackground
     */
    protected $shellBackground;

    /**
     * @param \Magento\Framework\Model\Context $context
     * @param \Magento\Framework\Registry $registry
     * @param ExtensionAttributesFactory $extensionFactory
     * @param AttributeValueFactory $customAttributeFactory
     * @param \Webkul\ScheduledImport\Helper\Data $dataHelper
     * @param \Webkul\ScheduledImport\Model\ImportFactory $extendedCoreImport
     * @param \Magento\Framework\Filesystem $filesystem
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     * @param \Psr\Log\LoggerInterface $logger
     * @param \Magento\Framework\App\Config\ValueFactory $configValueFactory
     * @param \Webkul\ScheduledImport\Helper\Email $emailHelper
     * @param PhpExecutableFinder $phpExecutableFinder
     * @param Shell $shellBackground
     * @param \Magento\Framework\Model\ResourceModel\AbstractResource $resource
     * @param \Magento\Framework\Data\Collection\AbstractDb $resourceCollection
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\Model\Context $context,
        \Magento\Framework\Registry $registry,
        ExtensionAttributesFactory $extensionFactory,
        AttributeValueFactory $customAttributeFactory,
        \Webkul\ScheduledImport\Helper\Data $dataHelper,
        \Webkul\ScheduledImport\Helper\Email $emailHelper,
        \Webkul\ScheduledImport\Model\ImportFactory $extendedCoreImport,
        \Magento\Framework\Filesystem $filesystem,
        \Psr\Log\LoggerInterface $logger,
        PhpExecutableFinder $phpExecutableFinder,
        Shell $shellBackground,
        \Magento\Framework\App\Config\ValueFactory $configValueFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Model\ResourceModel\AbstractResource $resource = null,
        \Magento\Framework\Data\Collection\AbstractDb $resourceCollection = null,
        array $data = []
    ) {
        $this->dataHelper = $dataHelper;
        $this->extendedCoreImport = $extendedCoreImport;
        $this->filesystem = $filesystem;
        $this->logger = $logger;
        $this->storeManager = $storeManager;
        $this->emailHelper = $emailHelper;
        $this->configValueFactory = $configValueFactory;
        $this->phpExecutableFinder = $phpExecutableFinder;
        $this->shellBackground = $shellBackground;
        parent::__construct(
            $context,
            $registry,
            $extensionFactory,
            $customAttributeFactory,
            $resource,
            $resourceCollection,
            $data
        );
    }

    /**
     * Constructor
     */
    protected function _construct()
    {
        $this->_init(\Webkul\ScheduledImport\Model\ResourceModel\ScheduledImport::class);
    }

    /**
     * @inheritdoc
     * @return string
     */
    public function getIdentities()
    {
        return [self::CACHE_TAG . '_' . $this->getId()];
    }

    /**
     * @inheritdoc
     * @return string
     */
    public function getDefaultValues()
    {
        $values = [];
        return $values;
    }

    /**
     * Get entity_id
     * @return string|null
     */
    public function getEntityId()
    {
        return $this->getData(self::ENTITY_ID);
    }

    /**
     * Set entity_id
     * @param string $entityId
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEntityId($entityId)
    {
        return $this->setData(self::ENTITY_ID, $entityId);
    }

    /**
     * Retrieve existing extension attributes object or create a new one
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportExtensionInterface|null
     */
    public function getExtensionAttributes()
    {
        return $this->_getExtensionAttributes();
    }

    /**
     * Set an extension attributes object
     * @param \Webkul\ScheduledImport\Api\Data\ScheduledImportExtensionInterface $extensionAttributes
     * @return $this
     */
    public function setExtensionAttributes(
        \Webkul\ScheduledImport\Api\Data\ScheduledImportExtensionInterface $extensionAttributes
    ) {
        return $this->_setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get name
     * @return string|null
     */
    public function getName()
    {
        return $this->getData(self::NAME);
    }

    /**
     * Set name
     * @param string $name
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setName($name)
    {
        return $this->setData(self::NAME, $name);
    }
    /**
     * Get operation_type
     * @return string|null
     */
    public function getOperationType()
    {
        return $this->getData(self::OPERATION_TYPE);
    }

    /**
     * Set operation_type
     * @param string $operationType
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setOperationType($operationType)
    {
        return $this->setData(self::OPERATION_TYPE, $operationType);
    }

    /**
     * Get entity_type
     * @return string|null
     */
    public function getEntityType()
    {
        return $this->getData(self::ENTITY_TYPE);
    }

    /**
     * Set entity_type
     * @param string $entityType
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEntityType($entityType)
    {
        return $this->setData(self::ENTITY_TYPE, $entityType);
    }

    /**
     * Get behavior
     * @return string|null
     */
    public function getBehavior()
    {
        return $this->getData(self::BEHAVIOR);
    }

    /**
     * Set behavior
     * @param string $behavior
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setBehavior($behavior)
    {
        return $this->setData(self::BEHAVIOR, $behavior);
    }

    /**
     * Get start_time
     * @return string|null
     */
    public function getStartTime()
    {
        return $this->getData(self::START_TIME);
    }

    /**
     * Set start_time
     * @param string $startTime
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setStartTime($startTime)
    {
        return $this->setData(self::START_TIME, $startTime);
    }

    /**
     * Get freq
     * @return string|null
     */
    public function getFreq()
    {
        return $this->getData(self::FREQ);
    }

    /**
     * Set freq
     * @param string $freq
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setFreq($freq)
    {
        return $this->setData(self::FREQ, $freq);
    }

    /**
     * Get force_import
     * @return string|null
     */
    public function getForceImport()
    {
        return $this->getData(self::FORCE_IMPORT);
    }

    /**
     * Set force_import
     * @param string $forceImport
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setForceImport($forceImport)
    {
        return $this->setData(self::FORCE_IMPORT, $forceImport);
    }

    /**
     * Get file_info
     * @return string|null
     */
    public function getFileInfo()
    {
        return $this->getData(self::FILE_INFO);
    }

    /**
     * Set file_info
     * @param string $fileInfo
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setFileInfo($fileInfo)
    {
        return $this->setData(self::FILE_INFO, $fileInfo);
    }

    /**
     * Get details
     * @return string|null
     */
    public function getDetails()
    {
        return $this->getData(self::DETAILS);
    }

    /**
     * Set details
     * @param string $details
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setDetails($details)
    {
        return $this->setData(self::DETAILS, $details);
    }

    /**
     * Get entity_attributes
     * @return string|null
     */
    public function getEntityAttributes()
    {
        return $this->getData(self::ENTITY_ATTRIBUTES);
    }

    /**
     * Set entity_attributes
     * @param string $entityAttributes
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEntityAttributes($entityAttributes)
    {
        return $this->setData(self::ENTITY_ATTRIBUTES, $entityAttributes);
    }

    /**
     * Get status
     * @return string|null
     */
    public function getStatus()
    {
        return $this->getData(self::STATUS);
    }

    /**
     * Set status
     * @param string $status
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setStatus($status)
    {
        return $this->setData(self::STATUS, $status);
    }

    /**
     * Get is_success
     * @return string|null
     */
    public function getIsSuccess()
    {
        return $this->getData(self::IS_SUCCESS);
    }

    /**
     * Set is_success
     * @param string $isSuccess
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setIsSuccess($isSuccess)
    {
        return $this->setData(self::IS_SUCCESS, $isSuccess);
    }

    /**
     * Get last_run_date
     * @return string|null
     */
    public function getLastRunDate()
    {
        return $this->getData(self::LAST_RUN_DATE);
    }

    /**
     * Set last_run_date
     * @param string $lastRunDate
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setLastRunDate($lastRunDate)
    {
        return $this->setData(self::LAST_RUN_DATE, $lastRunDate);
    }

    /**
     * Get email_receiver
     * @return string|null
     */
    public function getEmailReceiver()
    {
        return $this->getData(self::EMAIL_RECEIVER);
    }

    /**
     * Set email_receiver
     * @param string $emailReceiver
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEmailReceiver($emailReceiver)
    {
        return $this->setData(self::EMAIL_RECEIVER, $emailReceiver);
    }

    /**
     * Get email_sender
     * @return string|null
     */
    public function getEmailSender()
    {
        return $this->getData(self::EMAIL_SENDER);
    }

    /**
     * Set email_sender
     * @param string $emailSender
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEmailSender($emailSender)
    {
        return $this->setData(self::EMAIL_SENDER, $emailSender);
    }

    /**
     * Get email_template
     * @return string|null
     */
    public function getEmailTemplate()
    {
        return $this->getData(self::EMAIL_TEMPLATE);
    }

    /**
     * Set email_template
     * @param string $emailTemplate
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEmailTemplate($emailTemplate)
    {
        return $this->setData(self::EMAIL_TEMPLATE, $emailTemplate);
    }

    /**
     * Get email_copy
     * @return string|null
     */
    public function getEmailCopy()
    {
        return $this->getData(self::EMAIL_COPY);
    }

    /**
     * Set email_copy
     * @param string $emailCopy
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEmailCopy($emailCopy)
    {
        return $this->setData(self::EMAIL_COPY, $emailCopy);
    }

    /**
     * Get email_copy_method
     * @return string|null
     */
    public function getEmailCopyMethod()
    {
        return $this->getData(self::EMAIL_COPY_METHOD);
    }

    /**
     * Set email_copy_method
     * @param string $emailCopyMethod
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEmailCopyMethod($emailCopyMethod)
    {
        return $this->setData(self::EMAIL_COPY_METHOD, $emailCopyMethod);
    }

    /**
     * Get created_at
     * @return string|null
     */
    public function getCreatedAt()
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * Set created_at
     * @param string $createdAt
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setCreatedAt($createdAt)
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }

    /**
     * after load
     * @return $this
     */
    protected function _afterLoad()
    {
        $fileInfo = $this->getFileInfo();
        if (trim($fileInfo)) {
            $this->setFileInfo($this->dataHelper->unserialize($fileInfo));
        }

        $attrsInfo = $this->getEntityAttributes();
        if ($attrsInfo && trim($attrsInfo)) {
            $this->setEntityAttributes($this->dataHelper->unserialize($attrsInfo));
        }

        return parent::_afterLoad();
    }

    /**
     * before save
     * @return $this
     */
    public function beforeSave()
    {
        $fileInfo = $this->getFileInfo();

        if (is_array($fileInfo) && $fileInfo) {
            $this->setFileInfo($this->dataHelper->serialize($fileInfo));
        }

        $attrsInfo = $this->getEntityAttributes();
        if (is_array($attrsInfo) && $attrsInfo) {
            $this->setEntityAttributes($this->dataHelper->serialize($attrsInfo));
        }

        return parent::beforeSave();
    }

    /**
     * Add task to cron after save
     *
     * @return $this
     */
    public function afterSave()
    {
        if ($this->getStatus() == 1) {
            $request = \Magento\Framework\App\ObjectManager::getInstance()
                ->get(\Magento\Framework\App\Request\Http::class);

            if ($request->getModuleName() && $request->getActionName() && $request->getRouteName()) {
                $this->addCron();
            }
        } else {
            $this->removeCron();
        }
        return parent::afterSave();
    }

    /**
     * Delete cron task
     *
     * @return $this
     */
    public function afterDelete()
    {
        $this->removeCron();
        return parent::afterDelete();
    }

    /**
     * doScheduledJobRun
     * @param void
     * @return boolean
     */
    public function doScheduledJobRun()
    {
        $needLogged = false;
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $localeResolver = $objectManager->get('\Magento\Framework\Locale\ResolverInterface');
        $logger = $objectManager->get('Psr\Log\LoggerInterface');
        $logger->info('doScheduledJobRun called');

        $locale = $localeResolver->getLocale();
        $localeResolver->setLocale('en_US');
        $localeResolver->setDefaultLocale('en_US');
        $runDate = $this->dataHelper->getCurrentDateTime();
        $runDateTimestamp = $this->dataHelper->getGMTTimestampFromDateTime($runDate);

        $this->setLastRunDate($runDateTimestamp);

        $coreImport = $this->getExtendedCoreImport();
        $coreImport->setRunDate($runDateTimestamp);

        $result = false;
        try {
            $logger->info('start import');
            $result = $coreImport->doScheduledImport($this);
            $logger->info('end import');
            if ($result) {
                // $this->doReindexAndCleanCache();
            }
        } catch (\Exception $e) {
            $logger->info('Exception: '.$e->getMessage());
            $coreImport->addLogComment($e->getMessage());
        }
        $logger->info('end');
        $logDirectory = $this->filesystem->getDirectoryWrite(DirectoryList::VAR_DIR);
        $filePath = $this->getHistoryFilePath();

        if ($logDirectory->isExist($logDirectory->getRelativePath($filePath))) {
            $filePath = __('File has been not created');
        }

        if (!$result || isset($e) && is_object($e)) {
            $coreImport->addLogComment(__('Something went wrong and the operation failed.'));

            $logger->info('Exception_Test1: '.$coreImport->getFormatedLogTrace());

            $this->sendEmailNotification(
                [
                    'operationName' => $this->getName(),
                    'trace' => nl2br($coreImport->getFormatedLogTrace()),
                    'entity' => $this->getEntityType(),
                    'dateAndTime' => $runDate,
                    'fileName' => $filePath,
                ]
            );
            $needLogged = true;
            $flag = true;
        }

        if ($coreImport->getErrorAggregator() && $coreImport->getErrorAggregator()->getErrorsCount()) {
            $needLogged = true;

            if ($result) {
                $errors = $coreImport->getErrorAggregator()->getAllErrors();
                $errorCodes = [];
                foreach ($errors as $error) {
                    $errorCodes[] = $error->getErrorCode();
                }

                if (!empty($errorCodes)) {
                    $res = $coreImport->getErrorAggregator()->getRowsGroupedByErrorCode($errorCodes);

                    $i = 0;
                    $trace = [];
                    foreach ($res as $resVal) {
                        $trace[] = '<br><b>Code:</b> '.$errorCodes[$i].'<br>'.'<b>Error In Rows:</b> '.implode(", ",$resVal);
                        $i++;
                    }

                    if (!empty($trace)) {
                        $trace = implode("<br>", $trace);

                        $logger->info('Exception_Test2: '.$trace);

                        $this->sendEmailNotification(
                            [
                                'operationName' => $this->getName(),
                                'trace' => $trace,
                                'entity' => $this->getEntityType(),
                                'dateAndTime' => $runDate,
                                'fileName' => $filePath,
                            ]
                        );
                    }
                }
            }
        }

        if ($needLogged) {
            $this->logger->debug($coreImport->getFormatedLogTrace());
        }

        $this->setIsSuccess($result);
        $this->save();
        $localeResolver->setLocale($locale);
        $localeResolver->setDefaultLocale($locale);

        if ($result) {
            // $this->doReindexAndCleanCache();
        }

        return $result;
    }

    /**
     * getExtendedCoreImport
     * @return object
     */
    public function getExtendedCoreImport()
    {
        $extendedCoreImport = $this->extendedCoreImport->create();
        return $extendedCoreImport->initialize($this);
    }

    /**
     * get source file
     * @param Magento\ImportExport\Model\Import $coreImport
     * @return string
     */
    public function getSourceFile(
        \Magento\ImportExport\Model\Import $coreImport
    ) {
        $fileInfo = $this->getFileInfo();
        if (empty($fileInfo['file_name']) || empty($fileInfo['file_path'])) {
            throw new \Magento\Framework\Exception\LocalizedException(
                __('We can\'t read the file source because the file name is empty.')
            );
        }

        $coreImport->addLogComment(__('Reading import file'));
        $coreImport->addLogComment(__('PHP Version: '.PHP_VERSION_ID));

        $extension = pathinfo($fileInfo['file_name'], PATHINFO_EXTENSION);
        $filePath = $fileInfo['file_name'];
        $filePath = rtrim($fileInfo['file_path'], '\\/') . '/' . $filePath;
        $tmpFile = DirectoryList::TMP . '/' .uniqid() . '.' . $extension;

        try {
            $tmpFilePath = $this->readFileData($filePath, $tmpFile);
        } catch (\Magento\Framework\Exception\FileSystemException $e) {
            throw new \Magento\Framework\Exception\LocalizedException(__('We can\'t read the import file.'));
        }

        $coreImport->addLogComment(__('Save history file content "%1"', $this->getHistoryFilePath()));
        $this->saveImportHistory($tmpFilePath);
        return $tmpFilePath;
    }

    /**
     * read File Data
     * @param string $source
     * @param string $destination
     * @return string
     */
    public function readFileData($source, $destination)
    {
        $tmpDirectory = $this->filesystem->getDirectoryWrite(DirectoryList::VAR_DIR);

        $fileInfo = $this->getFileInfo();
        $rootDirectory = $this->filesystem->getDirectoryRead(DirectoryList::ROOT);
        if (!$rootDirectory->isExist($source)) {
            throw new \Magento\Framework\Exception\LocalizedException(__('Import path %1 not exists', $source));
        }
        $contents = $rootDirectory->readFile($rootDirectory->getRelativePath($source));
        $result = $tmpDirectory->writeFile($destination, $contents);

        if (!$result) {
            throw new \Magento\Framework\Exception\LocalizedException(__('We can\'t read the file.'));
        }

        return $tmpDirectory->getAbsolutePath($destination);
    }

    /**
     * getHistoryFilePath
     * @param void
     * @return string
     */
    public function getHistoryFilePath()
    {
        $logDirectory = $this->filesystem->getDirectoryWrite(DirectoryList::VAR_DIR);
        $dirPath = self::LOG_DIR . self::FILE_HISTORY_DIR . $this->dataHelper->getDateObject()->date('Y/m/d') . '/';
        $logDirectory->create($dirPath);

        $fileName = join('_', [$this->getRunTime(), $this->getOperationType(), $this->getEntityType()]);

        $fileInfo = $this->getFileInfo();
        if (isset($fileInfo['file_format'])) {
            $extension = $fileInfo['file_format'];
        } elseif (isset($fileInfo['file_name'])) {
            $extension = pathinfo($fileInfo['file_name'], PATHINFO_EXTENSION);
        } else {
            throw new \Magento\Framework\Exception\LocalizedException(__('Unknown file format'));
        }

        return $logDirectory->getAbsolutePath($dirPath . $fileName . '.' . $extension);
    }

    /**
     * save import history
     * @param string $source
     * @return $this
     */
    public function saveImportHistory($source)
    {
        $logDirectory = $this->filesystem->getDirectoryWrite(DirectoryList::VAR_DIR);
        $filePath = $logDirectory->getRelativePath($this->getHistoryFilePath());

        try {
            $logDirectory->writeFile($filePath, $source);
        } catch (\Magento\Framework\Exception\FileSystemException $e) {
            throw new \Magento\Framework\Exception\LocalizedException(__('We can\'t save the file history file.'));
        }
        return $this;
    }

    /**
     * Get current time
     * @return string
     */
    public function getRunTime()
    {
        $runDate = $this->getLastRunDate() ? $this->getLastRunDate() : null;
        return $this->dataHelper->getDateObject()->date('H-i', $runDate);
    }

    /**
     * Send email notification
     * @param array $vars
     * @return $this
     */
    public function sendEmailNotification($vars = [])
    {
        $data = [
            'storeId' => $this->storeManager->getStore()->getId(),
            'copyTo' => explode(',', (string)$this->getEmailCopy()),
            'copyMethod' => $this->getEmailCopyMethod(),
            'emailReceiver' => $this->getEmailReceiver(),
            'emailTemplate' => $this->getEmailTemplate(),
            'emailSender' => $this->getEmailSender()
        ];

        $this->emailHelper->sendErrorLogEmail($vars, $data);

        return $this;
    }

    /**
     * Get cron_expr config path
     *
     * @return string
     */
    public function getExprConfigPath()
    {
        return sprintf(self::CRON_PATH, $this->getId(), 'schedule/cron_expr');
    }

    /**
     * Get cron callback model config path
     *
     * @return string
     */
    public function getModelConfigPath()
    {
        return sprintf(self::CRON_PATH, $this->getId(), 'run/model');
    }

    /**
     * Add operation to cron
     *
     * @throws \Magento\Framework\Exception\LocalizedException
     * @return $this
     */
    protected function addCron()
    {
        $frequency = $this->getFreq();
        $time = $this->getStartTime();
        if (!is_array($time)) {
            $time = explode(':', $time);
        }
        $cronExprArray = [
            intval($time[1]),
            intval($time[0]),
            $frequency == \Magento\Cron\Model\Config\Source\Frequency::CRON_MONTHLY ? '1' : '*',
            '*',
            $frequency == \Magento\Cron\Model\Config\Source\Frequency::CRON_WEEKLY ? date('w') : '*',
        ];

        $cronExprString = join(' ', $cronExprArray);
        $exprPath = $this->getExprConfigPath();
        $modelPath = $this->getModelConfigPath();
        try {
            $exprValue = $this->configValueFactory->create()->load($exprPath, 'path');
            $oldCronExprString = $exprValue->getValue();
            if ($oldCronExprString != $cronExprString) {
                $exprValue->setValue($cronExprString)->setPath($exprPath)->save();
                $this->_cacheManager->clean(['crontab']);
            }

            $this->configValueFactory->create()->load(
                $modelPath,
                'path'
            )->setValue(
                self::CRON_MODEL
            )->setPath(
                $modelPath
            )->save();
        } catch (\Exception $e) {
            $this->logger->critical($e);
            throw new \Magento\Framework\Exception\LocalizedException(
                __('We were unable to save the cron expression.')
            );
        }
        return $this;
    }

    /**
     * Remove cron task
     *
     * @throws \Magento\Framework\Exception\LocalizedException
     * @return $this
     */
    protected function removeCron()
    {
        try {
            $this->configValueFactory->create()->load($this->getExprConfigPath(), 'path')->delete();
            $this->configValueFactory->create()->load($this->getModelConfigPath(), 'path')->delete();
        } catch (\Exception $e) {
            $this->logger->critical($e);
            throw new \Magento\Framework\Exception\LocalizedException(__('Unable to delete the cron task.'));
        }
        return $this;
    }

    /**
     * do reindex and clean cache
     * @return void
     */
    public function doReindexAndCleanCache()
    {
        $request = \Magento\Framework\App\ObjectManager::getInstance()
            ->get(\Magento\Framework\App\Request\Http::class);

        $php = $this->phpExecutableFinder->find() ?: 'php';
        if ($request->getModuleName() && $request->getActionName() && $request->getRouteName()) {
            $php = $php.'-cli';
            $command = $php . ' ' . BP . '/bin/magento cache:flush';
            $this->shellBackground->execute($command);

            return;
        }
        
        $command = $php . ' ' . BP . '/bin/magento cache:flush';
        $this->shellBackground->execute($command);

        // return ;

        $command = $php . ' ' . BP . '/bin/magento indexer:reindex catalogsearch_fulltext catalog_category_product inventory catalog_product_category catalog_product_attribute catalog_product_price cataloginventory_stock';
        // $command = $php . ' ' . BP . '/bin/magento indexer:reindex';
        $this->shellBackground->execute($command);
    }
}
