<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Webkul\RedirectSolution\Controller\Index;

use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Controller\Result\Forward;
use Magento\Framework\Controller\Result\ForwardFactory;
use Magento\Framework\View\Result\Page as ResultPage;
use Magento\Cms\Helper\Page;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\RequestInterface;
use Magento\Customer\Model\Session;
use Magento\Framework\UrlInterface;
use Magento\Framework\App\Response\RedirectInterface;

/**
 * Home page. Needs to be accessible by POST because of the store switching.
 */
class Index extends \Magento\Cms\Controller\Index\Index
{
    private $url;
    protected $customerSession;
    private $redirect;
    protected $request;
    protected $scopeConfig;
    protected $page;
    /**
     * Index constructor.
     *
     * @param Context $context
     * @param ForwardFactory $resultForwardFactory
     * @param ScopeConfigInterface|null $scopeConfig
     * @param Page|null $page
     */
    public function __construct(
        Context $context,
        ForwardFactory $resultForwardFactory,
        RedirectInterface $redirect,
        requestInterface $request,
        Session $customerSession,
        UrlInterface $url,
        ScopeConfigInterface $scopeConfig = null,
        Page $page = null
    ) {
        $this->resultForwardFactory = $resultForwardFactory;
        $this->scopeConfig = $scopeConfig ? : ObjectManager::getInstance()->get(ScopeConfigInterface::class);
        $this->page = $page ? : ObjectManager::getInstance()->get(Page::class);
        $this->customerSession = $customerSession;
        $this->request = $request;
        $this->url = $url;
        $this->redirect = $redirect;
        parent::__construct($context, $resultForwardFactory, $scopeConfig, $page);
    }

    /**
     * Renders CMS Home page
     *
     * @param string|null $coreRoute
     *
     * @return bool|ResponseInterface|Forward|ResultInterface|ResultPage
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function execute($coreRoute = null)
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
 
        $resultRedirectFactory = $objectManager->get('\Magento\Framework\Controller\Result\RedirectFactory');
        
        if ($this->request->getFullActionName() != 'customer_account_login') {
            // Check if the customer is not logged in
            if (!$this->customerSession->isLoggedIn()) {
                // Redirect to the login page
                return $resultRedirectFactory->create()->setPath('customer/account/login'); 
            }
        }      
        $pageId = $this->scopeConfig->getValue(Page::XML_PATH_HOME_PAGE, ScopeInterface::SCOPE_STORE);
        $resultPage = $this->page->prepareResultPage($this, $pageId);
        if (!$resultPage) {
            /** @var Forward $resultForward */
            $resultForward = $this->resultForwardFactory->create();
            $resultForward->forward('defaultIndex');
            return $resultForward;
        }
        return $resultPage;
    }
}
