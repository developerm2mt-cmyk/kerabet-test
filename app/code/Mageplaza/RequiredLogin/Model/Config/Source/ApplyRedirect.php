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

namespace Mageplaza\RequiredLogin\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;

/**
 * Class ApplyRedirect
 * @package Mageplaza\RequiredLogin\Model\Config\Source
 */
class ApplyRedirect implements ArrayInterface
{
    const ONLY_REQUIRE_LOGIN = 1;
    const ALL_LOGIN = 2;

    /**
     * @return array
     */
    public function toOptionArray()
    {
        return [
            ['value' => self::ONLY_REQUIRE_LOGIN, 'label' => __('Only require login')],
            ['value' => self::ALL_LOGIN, 'label' => __('All login on site')],
        ];
    }
}
