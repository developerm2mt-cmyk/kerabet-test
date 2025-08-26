<?php

namespace Sm\MegaMenu\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Theme\Block\Html\Header;
use Magento\Framework\Controller\Result\JsonFactory;

class HeaderMobile extends Action
{
    protected $header;
    protected $jsonFactory;

    public function __construct(
        Context $context,
        Header $header,
        JsonFactory $jsonFactory
    ) {
        $this->header = $header;
        $this->jsonFactory = $jsonFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $html = '<div class="navigation-mobile-container" id="navigation-mobile-container">';
        $html .= $this->header->getChildHtml('navigation.mobile');
        $html .= '</div>';
        $result = $this->jsonFactory->create();
        return $result->setData(['html' => $html]);
    }
}
