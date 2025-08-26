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

use Closure;
use Magento\Customer\Model\Url as PostUrl;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\UrlInterface;
use Mageplaza\RequiredLogin\Helper\Data as HelperData;

/**
 * Class Url
 * @package Mageplaza\RequiredLogin\Plugin\Model
 */
class Url
{
    /**
     * @var HelperData
     */
    protected $_helperData;

    /**
     * @var RequestInterface
     */
    protected $_request;

    /**
     * @var UrlInterface
     */
    protected $_urlBuilder;

    /**
     * Url constructor.
     *
     * @param HelperData $helperData
     * @param RequestInterface $request
     * @param UrlInterface $urlBuilder
     */
    public function __construct(
        HelperData $helperData,
        RequestInterface $request,
        UrlInterface $urlBuilder
    ) {
        $this->_helperData = $helperData;
        $this->_request = $request;
        $this->_urlBuilder = $urlBuilder;
    }

    /**
     * @param PostUrl $subject
     * @param Closure $proceed
     *
     * @return mixed|string
     * @SuppressWarnings(Unused)
     */
    public function aroundGetLoginPostUrl(PostUrl $subject, Closure $proceed)
    {
        $isForce = $this->_request->getParam('isForce');
        if ($this->_helperData->isEnabled() && $isForce) {
            $params = [];
            $referer = $this->_request->getParam('referer');

            if ($referer) {
                $params = [
                    'referer' => $referer,
                    'isForce' => true
                ];
            }

            return $this->_urlBuilder->getUrl('customer/account/loginPost', $params);
        }

        return $proceed();
    }
}
