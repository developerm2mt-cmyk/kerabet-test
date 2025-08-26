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

namespace Mageplaza\RequiredLogin\Plugin;

use Closure;
use Magento\Customer\Model\Account\Redirect as LoggedRedirect;
use Magento\Customer\Model\Session;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Redirect as ResultRedirect;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Module\Manager;
use Magento\Framework\Url\DecoderInterface;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;
use Mageplaza\RequiredLogin\Helper\Data as HelperData;
use Mageplaza\RequiredLogin\Model\Config\Source\ApplyRedirect;
use Mageplaza\RequiredLogin\Model\Config\Source\Redirect as RedirectConfig;

/**
 * Class Redirect
 * @package Mageplaza\RequiredLogin\Observer
 */
class Redirect
{
    /**
     * @var Session
     */
    protected $_session;

    /**
     * @var HelperData
     */
    protected $_helperData;

    /**
     * @var StoreManagerInterface
     */
    protected $_storeManager;

    /**
     * @var RequestInterface
     */
    protected $_request;

    /**
     * @var ResultFactory
     */
    protected $resultFactory;

    /**
     * @var DecoderInterface
     */
    protected $_urlDecoder;

    /**
     * @var UrlInterface
     */
    protected $_urlBuilder;

    /**
     * @var Manager
     */
    protected $moduleManager;

    /**
     * Redirect constructor.
     *
     * @param Session $session
     * @param HelperData $helperData
     * @param StoreManagerInterface $storeManager
     * @param RequestInterface $request
     * @param ResultFactory $resultFactory
     * @param DecoderInterface $urlDecoder
     * @param UrlInterface $urlBuilder
     * @param Manager $moduleManager
     */
    public function __construct(
        Session $session,
        HelperData $helperData,
        StoreManagerInterface $storeManager,
        RequestInterface $request,
        ResultFactory $resultFactory,
        DecoderInterface $urlDecoder,
        UrlInterface $urlBuilder,
        Manager $moduleManager
    ) {
        $this->_session = $session;
        $this->_helperData = $helperData;
        $this->_storeManager = $storeManager;
        $this->_request = $request;
        $this->resultFactory = $resultFactory;
        $this->_urlDecoder = $urlDecoder;
        $this->_urlBuilder = $urlBuilder;
        $this->moduleManager = $moduleManager;
    }

    /**
     * @param LoggedRedirect $subject
     * @param Closure $proceed
     *
     * @return ResultRedirect|ResultInterface|mixed
     * @throws NoSuchEntityException
     */
    public function aroundGetRedirect(LoggedRedirect $subject, Closure $proceed)
    {
        $isForce = $this->_request->getParam('isForce');

        /** @var ResultRedirect $result */
        if ($this->_helperData->isEnabled()
            && ($isForce || $this->_helperData->getApplyRedirect() === ApplyRedirect::ALL_LOGIN)) {
            $url = $this->getRedirectUrl();
            $this->_session->setBeforeAuthUrl($url);

            $result = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
            $result->setUrl($this->_session->getBeforeAuthUrl(true));

            return $result;
        }

        return $proceed();
    }

    /**
     * @return mixed|string
     */
    public function getPreviousUrl()
    {
        $referer = $this->_request->getParam('referer');

        if (strlen(strstr($referer, '_')) > 0) {
            $referer = str_replace('_', '/', $referer);
        }

        if ($referer) {
            $referer = $this->_urlDecoder->decode($referer);
            preg_match('/logoutSuccess/', $referer, $matches, PREG_OFFSET_CAPTURE);
            if (!empty($matches)) {
                $referer = str_replace('logoutSuccess', '', $referer);
            }
        }

        if (!$referer
            && $this->moduleManager->isEnabled('Mageplaza_CustomerApproval')
            && !$this->_helperData->getConfigValue('mpcustomerapproval/general/auto_approve')) {
            $referer = $this->_helperData->getUrl('customer/account/login', ['_secure' => true]);
        }

        return $referer;
    }

    /**
     * @return mixed|string
     * @throws NoSuchEntityException
     */
    public function getRedirectUrl()
    {
        $url = '';
        $config = $this->_helperData->getRedirectTo();

        switch ($config) {
            case RedirectConfig::CUSTOMER_URL:
                $url = $this->_helperData->getUrlConfig();
                break;
            case RedirectConfig::CUSTOMER_DASHBOARD:
                $url = $this->_urlBuilder->getUrl('customer/account/login');
                break;
            case RedirectConfig::HOME_PAGE:
                $url = $this->_storeManager->getStore()->getBaseUrl();
                break;
            case RedirectConfig::PREVIOUS_PAGE:
                $referer = $this->_request->getParam('referer');
                if (is_null($referer)) {
                    $url = $this->_urlBuilder->getUrl('customer/account/login');
                } else {
                    $url = $this->getPreviousUrl();
                }
                break;
        }

        return $url;
    }
}
