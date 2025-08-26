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

namespace Webkul\ScheduledImport\Api\Data;

interface ScheduledImportInterface extends \Magento\Framework\Api\ExtensibleDataInterface
{
    /**
     * Table Fields
     */
    const ENTITY_ID = 'entity_id';
    const IS_ENABLED = 'is_enabled';
    const FORCE_IMPORT = 'force_import';
    const FREQ = 'freq';
    const DETAILS = 'details';
    const EMAIL_TEMPLATE = 'email_template';
    const STATUS = 'status';
    const EMAIL_RECEIVER = 'email_receiver';
    const LAST_RUN_DATE = 'last_run_date';
    const EMAIL_SENDER = 'email_sender';
    const EMAIL_COPY = 'email_copy';
    const OPERATION_TYPE = 'operation_type';
    const NAME = 'name';
    const ENTITY_TYPE = 'entity_type';
    const FILE_INFO = 'file_info';
    const BEHAVIOR = 'behavior';
    const IS_SUCCESS = 'is_success';
    const START_TIME = 'start_time';
    const ENTITY_ATTRIBUTES = 'entity_attributes';
    const EMAIL_COPY_METHOD = 'email_copy_method';
    const CREATED_AT = 'created_at';

    /**
     * Get entity_id
     * @return string|null
     */
    public function getEntityId();

    /**
     * Set entity_id
     * @param string $entityId
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEntityId($entityId);

    /**
     * Retrieve existing extension attributes object or create a new one.
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportExtensionInterface|null
     */
    public function getExtensionAttributes();

    /**
     * Set an extension attributes object.
     * @param \Webkul\ScheduledImport\Api\Data\ScheduledImportExtensionInterface $extensionAttributes
     * @return $this
     */
    public function setExtensionAttributes(
        \Webkul\ScheduledImport\Api\Data\ScheduledImportExtensionInterface $extensionAttributes
    );

    /**
     * Get name
     * @return string|null
     */
    public function getName();

    /**
     * Set name
     * @param string $name
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setName($name);

    /**
     * Get operation_type
     * @return string|null
     */
    public function getOperationType();

    /**
     * Set operation_type
     * @param string $operationType
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setOperationType($operationType);

    /**
     * Get entity_type
     * @return string|null
     */
    public function getEntityType();

    /**
     * Set entity_type
     * @param string $entityType
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEntityType($entityType);

    /**
     * Get behavior
     * @return string|null
     */
    public function getBehavior();

    /**
     * Set behavior
     * @param string $behavior
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setBehavior($behavior);

    /**
     * Get start_time
     * @return string|null
     */
    public function getStartTime();

    /**
     * Set start_time
     * @param string $startTime
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setStartTime($startTime);

    /**
     * Get freq
     * @return string|null
     */
    public function getFreq();

    /**
     * Set freq
     * @param string $freq
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setFreq($freq);

    /**
     * Get force_import
     * @return string|null
     */
    public function getForceImport();

    /**
     * Set force_import
     * @param string $forceImport
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setForceImport($forceImport);

    /**
     * Get file_info
     * @return string|null
     */
    public function getFileInfo();

    /**
     * Set file_info
     * @param string $fileInfo
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setFileInfo($fileInfo);

    /**
     * Get details
     * @return string|null
     */
    public function getDetails();

    /**
     * Set details
     * @param string $details
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setDetails($details);

    /**
     * Get entity_attributes
     * @return string|null
     */
    public function getEntityAttributes();

    /**
     * Set entity_attributes
     * @param string $entityAttributes
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEntityAttributes($entityAttributes);

    /**
     * Get status
     * @return string|null
     */
    public function getStatus();

    /**
     * Set status
     * @param string $status
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setStatus($status);

    /**
     * Get is_success
     * @return string|null
     */
    public function getIsSuccess();

    /**
     * Set is_success
     * @param string $isSuccess
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setIsSuccess($isSuccess);

    /**
     * Get last_run_date
     * @return string|null
     */
    public function getLastRunDate();

    /**
     * Set last_run_date
     * @param string $lastRunDate
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setLastRunDate($lastRunDate);

    /**
     * Get email_receiver
     * @return string|null
     */
    public function getEmailReceiver();

    /**
     * Set email_receiver
     * @param string $emailReceiver
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEmailReceiver($emailReceiver);

    /**
     * Get email_sender
     * @return string|null
     */
    public function getEmailSender();

    /**
     * Set email_sender
     * @param string $emailSender
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEmailSender($emailSender);

    /**
     * Get email_template
     * @return string|null
     */
    public function getEmailTemplate();

    /**
     * Set email_template
     * @param string $emailTemplate
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEmailTemplate($emailTemplate);

    /**
     * Get email_copy
     * @return string|null
     */
    public function getEmailCopy();

    /**
     * Set email_copy
     * @param string $emailCopy
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEmailCopy($emailCopy);

    /**
     * Get email_copy_method
     * @return string|null
     */
    public function getEmailCopyMethod();

    /**
     * Set email_copy_method
     * @param string $emailCopyMethod
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setEmailCopyMethod($emailCopyMethod);

    /**
     * Get created_at
     * @return string|null
     */
    public function getCreatedAt();

    /**
     * Set created_at
     * @param string $createdAt
     * @return \Webkul\ScheduledImport\Api\Data\ScheduledImportInterface
     */
    public function setCreatedAt($createdAt);
}
