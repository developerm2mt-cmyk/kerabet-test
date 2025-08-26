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

namespace Webkul\ScheduledImport\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Webkul\ScheduledImport\Api\ScheduledImportCodesInterface;

class Data extends AbstractHelper
{
    /**
     * @var \Magento\Framework\Serialize\Serializer\Json
     */
    protected $jsonHelper;

    /**
     * @var \Magento\Framework\Stdlib\DateTime\TimezoneInterface
     */
    protected $timezone;

    /**
     * @var \Magento\Framework\Stdlib\DateTime\DateTime
     */
    protected $date;

    /**
     * Constructor
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Framework\Serialize\Serializer\Json $jsonHelper,
        \Magento\Framework\Stdlib\DateTime\TimezoneInterface $timezone,
        \Magento\Framework\Stdlib\DateTime\DateTime $date
    ) {
        $this->jsonHelper = $jsonHelper;
        $this->timezone = $timezone;
        $this->date = $date;
        parent::__construct($context);
    }

    /**
     * json encode
     * @param array $arr
     * @return string
     */
    public function serialize($arr)
    {
        return $this->jsonHelper->serialize($arr);
    }

    /**
     * json decode
     * @param string $str
     * @return array
     */
    public function unserialize($str)
    {
        return $this->jsonHelper->unserialize($str);
    }

    /**
     * get Timezone Time
     * @return string|boolean
     */
    public function getTimezoneTime($date)
    {
        $time = false;
        if (!empty($date)) {
            $time = $this->timezone->date($date)->format('H:i:s');
        }

        return $time;
    }

    /**
     * getCurrentDateTime
     * @return string
     */
    public function getCurrentDateTime()
    {
        return $this->date->date();
    }

    /**
     * get Date Object
     * @return object
     */
    public function getDateObject()
    {
        return $this->date;
    }

    /**
     * getTimestampFromDateTime
     * @param string $datetime
     * @return string
     */
    public function getGMTTimestampFromDateTime($datetime)
    {
        return $this->date->gmtTimestamp($datetime);
    }
}
