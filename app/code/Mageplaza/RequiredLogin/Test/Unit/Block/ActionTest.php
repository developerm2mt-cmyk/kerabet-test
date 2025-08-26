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

namespace Mageplaza\RequiredLogin\Test\Unit\Block;

use Magento\Cms\Model\Page as CmsPage;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Http\Context as HttpContext;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Response\Http;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Template;
use Mageplaza\RequiredLogin\Block\Action;
use Mageplaza\RequiredLogin\Helper\Data as HelperData;
use PHPUnit\Framework\TestCase;
use PHPUnit_Framework_MockObject_MockObject;

/**
 * Class ActionTest
 * @package Mageplaza\RequiredLogin\Test\Unit\Block
 */
class ActionTest extends TestCase
{
    /**
     * @var Template\Context|PHPUnit_Framework_MockObject_MockObject
     */
    private $context;

    /**
     * @var HelperData|PHPUnit_Framework_MockObject_MockObject
     */
    private $_helperData;

    /**
     * @var CmsPage|PHPUnit_Framework_MockObject_MockObject
     */
    private $_cmsPage;

    /**
     * @var Session|PHPUnit_Framework_MockObject_MockObject
     */
    private $_session;

    /**
     * @var Http|PHPUnit_Framework_MockObject_MockObject
     */
    private $_response;

    /**
     * @var ManagerInterface|PHPUnit_Framework_MockObject_MockObject
     */
    private $_messageManager;

    /**
     * @var HttpContext|PHPUnit_Framework_MockObject_MockObject
     */
    private $_httpContext;

    /**
     * @var RequestInterface|PHPUnit_Framework_MockObject_MockObject
     */
    private $_request;

    /**
     * @var UrlInterface|PHPUnit_Framework_MockObject_MockObject
     */
    private $_urlBuilder;

    /**
     * @var Action
     */
    private $object;


    protected function setUp(): void
    {
        $this->context         = $this->getMockBuilder(Template\Context::class)->disableOriginalConstructor()->getMock();
        $this->_helperData     = $this->getMockBuilder(HelperData::class)->disableOriginalConstructor()->getMock();
        $this->_cmsPage        = $this->getMockBuilder(CmsPage::class)->disableOriginalConstructor()->getMock();
        $this->_session        = $this->getMockBuilder(Session::class)->disableOriginalConstructor()->getMock();
        $this->_response       = $this->getMockBuilder(Http::class)->disableOriginalConstructor()->getMock();
        $this->_messageManager = $this->getMockBuilder(ManagerInterface::class)->getMock();
        $this->_httpContext    = $this->getMockBuilder(HttpContext::class)->disableOriginalConstructor()->getMock();
        $this->_request        = $this->getMockBuilder(RequestInterface::class)->setMethods([
            'getFullActionName',
            'getRequestUri'
        ])->getMockForAbstractClass();
        $this->_urlBuilder     = $this->getMockBuilder(UrlInterface::class)->setMethods(['getUrl'])->getMockForAbstractClass();
        $this->context->expects($this->any())->method('getRequest')->willReturn($this->_request);
        $this->context->expects($this->any())->method('getUrlBuilder')->willReturn($this->_urlBuilder);

        $this->object = new Action(
            $this->context,
            $this->_helperData,
            $this->_cmsPage,
            $this->_session,
            $this->_response,
            $this->_messageManager,
            $this->_httpContext,
            []
        );
    }

    public function testAdminInstance()
    {
        $this->assertInstanceOf(Action::class, $this->object);
    }

    public function testRedirectLoginInLoginPage()
    {
        $fullActionName = 'customer_account_login';

        $this->_request->method('getFullActionName')->willReturn($fullActionName);

        $this->assertEquals(false, $this->object->redirectLogin());
    }

    /**
     * @param $currentPath
     * @param $includePage
     *
     * @dataProvider getMockPathData
     */
    public function testRedirectLogin($currentPath, $includePage)
    {
        $fullActionName = 'catalog_category_view';
        $this->_request->method('getFullActionName')->willReturn($fullActionName);

        $message = 'Please login';
        $this->_helperData->method('getMessage')->willReturn($message);

        $excludePages = '';
        $this->_helperData->method('getExcludePages')->willReturn($excludePages);

        $this->_helperData->method('getIncludePages')->willReturn($includePage);
        $this->_request->method('getRequestUri')->willReturn($currentPath);

        $apply = ['catalog_category_view'];
        $this->_helperData->method('getApplyFor')->willReturn($apply);

        $cms = 'home';
        $this->_helperData->method('getApplyForCms')->willReturn($cms);

        $currentUrl = 'http://example.com/women/tops-women.html';
        $this->_urlBuilder
            ->expects($this->at(0))
            ->method('getUrl')
            ->with('*/*/*', ['_current' => true, '_use_rewrite' => true])
            ->willReturn($currentUrl);

        $loginUrl = 'http://example.com/customer/account/login/referer/';
        $this->_urlBuilder
            ->expects($this->at(1))
            ->method('getUrl')
            ->with('customer/account/login', ['referer' => base64_encode($currentUrl), 'isForce' => true, 'check' => 1])
            ->willReturn($loginUrl);

        $this->_response->expects($this->atLeastOnce())->method('setRedirect')->with($loginUrl)->willReturnSelf();

        $this->assertEquals($this->_response, $this->object->redirectLogin());
    }

    /**
     * @return array
     */
    public function getMockPathData()
    {
        return [
            [
                'current_path' => '/women/tops-women.html',
                'path'         => '/women'
            ],
            [
                'current_path' => '/women/tops-women.html',
                'path'         => '/men*\/.*/'
            ],
        ];
    }
}
