<?php
namespace Sm\ListingTabs\Plugin;

use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\App\Request\CsrfValidator;

class CsrfValidatorPlugin
{
    public function aroundValidate(
        CsrfValidator $subject,
        \Closure $proceed,
        RequestInterface $request,
        ActionInterface $action
    ) {
        if ($request->getFullActionName() === 'listingtabs_ajax_custom') {
            return; // skip CSRF validation for this action
        }

        $proceed($request, $action); // fallback to normal validation
    }
}
