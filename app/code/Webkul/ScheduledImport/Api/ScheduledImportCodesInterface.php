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

namespace Webkul\ScheduledImport\Api;

interface ScheduledImportCodesInterface
{
    /** Status Codes */
    const DISABLED = 0;
    const ENABLED = 1;

    /** Frequency Codes */
    const FREQUENCY_DAILY = 'D';
    const FREQUENCY_WEEKLY = 'W';
    const FREQUENCY_MONTHLY = 'M';

    /** Behaviour Codes */
    const BEHAVIOUR_APPEND = 'append';
    const BEHAVIOUR_REPLACE = 'replace';
    const BEHAVIOUR_DELETE = 'delete';

    /** Overcome Codes */
    const OVERCOME_FAILED = 0;
    const OVERCOME_SUCCESS = 1;
    const OVERCOME_PENDING = 2;

    /** Validation Strategy codes*/
    const STOP_ON_ERRORS = 1;
    const SKIP_ERRORS = 2;
}
