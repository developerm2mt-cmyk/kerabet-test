<?php
/**
 * Mageplaza
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Mageplaza.com license that is
 * available through the world-wide-web at this URL:
 * https://www.mageplaza.com/LICENSE.txt
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade this extension to newer
 * version in the future.
 *
 * @category    Mageplaza
 * @package     Mageplaza_RequiredLogin
 * @copyright   Copyright (c) Mageplaza (https://www.mageplaza.com/)
 * @license     https://www.mageplaza.com/LICENSE.txt
 */

namespace Mageplaza\RequiredLogin\Plugin\Model;

use Magento\Customer\Model\Registration as Subject;
use Mageplaza\RequiredLogin\Helper\Data as HelperData;

/**
 * Class Registration
 * @package Mageplaza\RequiredLogin\Plugin\Model
 */
class Registration
{
    /**
     * @var HelperData
     */
    protected $_helperData;

    /**
     * Registration constructor.
     *
     * @param HelperData $helperData
     */
    public function __construct(HelperData $helperData)
    {
        $this->_helperData = $helperData;
    }

    /**
     * @param Subject $subject
     * @param $result
     *
     * @return bool
     * @SuppressWarnings(Unused)
     */
    public function afterIsAllowed(Subject $subject, $result)
    {
        if ($this->_helperData->isEnableCreateAccount()) {
            return false;
        }

        return $result;
    }
}
