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

namespace Mageplaza\RequiredLogin\Block;

use Magento\Cms\Model\Page as CmsPage;
use Magento\Customer\Model\Context;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Http\Context as HttpContext;
use Magento\Framework\App\Response\Http;
use Magento\Framework\App\Response\HttpInterface;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\Phrase;
use Magento\Framework\View\Element\Template;
use Mageplaza\RequiredLogin\Helper\Data as HelperData;
use Mageplaza\RequiredLogin\Model\Config\Source\ApplyFor;

/**
 * Class Deal
 * @package Mageplaza\RequiredLogin\Block
 */
class Action extends Template
{
    protected $_template = 'Mageplaza_RequiredLogin::action.phtml';

    /**
     * @var HelperData
     */
    protected $_helperData;

    /**
     * @var CmsPage
     */
    protected $_cmsPage;

    /**
     * @var Session
     */
    protected $_session;

    /**
     * @var Http
     */
    protected $_response;

    /**
     * @var ManagerInterface
     */
    protected $_messageManager;

    /**
     * @var HttpContext
     */
    protected $_context;

    /**
     * Action constructor.
     *
     * @param Template\Context $context
     * @param HelperData $helperData
     * @param CmsPage $cmsPage
     * @param Session $session
     * @param Http $response
     * @param ManagerInterface $messageManager
     * @param HttpContext $httpContext
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        HelperData $helperData,
        CmsPage $cmsPage,
        Session $session,
        Http $response,
        ManagerInterface $messageManager,
        HttpContext $httpContext,
        array $data = []
    ) {
        $this->_helperData = $helperData;
        $this->_cmsPage = $cmsPage;
        $this->_session = $session;
        $this->_response = $response;
        $this->_messageManager = $messageManager;
        $this->_context = $httpContext;

        parent::__construct($context, $data);
    }

    /**
     * Get full action name
     *
     * @return mixed
     */
    public function getFullActionName()
    {
        return $this->_request->getFullActionName();
    }

    /**
     * @return Phrase|mixed
     */
    public function getMessage()
    {
        $message = $this->_helperData->getMessage();

        return $message ?: __('This page requires login to access. Please login first.');
    }

    /**
     * Check Apply For
     *
     * @return bool
     */
    public function checkActionPage()
    {
        $config = $this->_helperData->getApplyFor();
        $action = $this->getRequest()->getFullActionName();

        if (($action === 'catalogsearch_advanced_result' && in_array(ApplyFor::CATALOG_SEARCH_PAGE, $config, true))
            || ($action === 'onestepcheckout_index_index' && in_array(ApplyFor::CHECKOUT_ONE_PAGE, $config, true))
            || ($action === 'multishipping_checkout_login' && in_array(ApplyFor::CHECKOUT_ONE_PAGE, $config, true))
        ) {
            return true;
        }

        return in_array($action, $config, true);
    }

    /**
     * Check Apply For Cms
     *
     * @return bool
     */
    public function checkCmsPage()
    {
        $config = explode(',', $this->_helperData->getApplyForCms());
        $cmsPage = $this->_cmsPage->getIdentifier();

        return in_array($cmsPage, $config, true);
    }

    /**
     * Check Apply for Custom Page = include paths
     *
     * @return bool
     */
    public function checkIncludePaths()
    {
        $includePaths = $this->_helperData->getIncludePages();

        return $this->checkPaths($includePaths);
    }

    /**
     * Check Apply for Custom Page = exclude paths
     *
     * @return bool
     */
    public function checkExcludePaths()
    {
        $excludePaths = $this->_helperData->getExcludePages();

        return $this->checkPaths($excludePaths);
    }

    /**
     * @param string $paths
     *
     * @return bool
     */
    public function checkPaths($paths)
    {
        if ($paths) {
            $currentPath = $this->getRequest()->getRequestUri();

            $arrayPaths = explode("\n", $paths);
            $pathsUrl = array_map('trim', $arrayPaths);

            foreach ($pathsUrl as $path) {
                if ($path
                    && (strpos($currentPath, $path) !== false || $this->checkRegularExpression($path, $currentPath))
                ) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @param mixed $pattern
     * @param string $currentPath
     *
     * @return bool
     */
    public function checkRegularExpression($pattern, $currentPath)
    {
        $start = substr($pattern, 0, 1);
        $end = substr($pattern, -1);
        $pos = strpos($pattern, '\/');

        if ($pos === false) {
            $pattern = '/' . str_replace('/', '\/', substr($pattern, 1, -1)) . '/';
        }

        if ($start === '/' && $end === '/') {
            if (preg_match($pattern, $currentPath)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check matching rule
     *
     * @return bool
     */
    public function checkMatchingRule()
    {
        if ($this->checkExcludePaths()) {
            return false;
        }

        if ($this->checkActionPage() || $this->checkCmsPage() || $this->checkIncludePaths()) {
            return true;
        }

        return false;
    }

    /**
     * Action redirect to login page
     *
     * @return bool|Http|HttpInterface
     */
    public function redirectLogin()
    {
        $check = $this->_request->getParam('check');

        if ($check === '1') {
            $this->_messageManager->addNoticeMessage($this->getMessage());
        }

        if ($this->getRequest()->getFullActionName() === 'customer_account_login') {
            return false;
        }

        $isCustomerLoggedIn = $this->_context->getValue(Context::CONTEXT_AUTH);

        if (!$isCustomerLoggedIn && $this->checkMatchingRule()) {
            $currentUrl = $this->getUrl('*/*/*', ['_current' => true, '_use_rewrite' => true]);
            $url = base64_encode($currentUrl);

            if (strlen(strstr(base64_encode($currentUrl), '/')) > 0) {
                $url = str_replace('/', '_', base64_encode($currentUrl));
            }

            $loginUrl = $this->getUrl('customer/account/login', ['referer' => $url, 'isForce' => true, 'check' => 1]);
            $this->_messageManager->addNoticeMessage($this->getMessage());

            return $this->_response->setRedirect($loginUrl);
        }

        return false;
    }
}
