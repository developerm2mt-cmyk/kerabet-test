<?php
namespace Sm\MegaMenu\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\View\LayoutFactory;

/**
 * Class HeaderScript
 * @package Sm\MegaMenu\Controller\Index
 */
class LogoTheme extends Action
{
    /**
     * @var LayoutFactory
     */
    protected $layoutFactory;

    /**
     * HeaderScript constructor.
     * @param Context $context
     * @param LayoutFactory $layoutFactory
     */
    public function __construct(
        Context $context,
        LayoutFactory $layoutFactory
    ) {
        $this->layoutFactory = $layoutFactory;
        parent::__construct($context);
    }

    /**
     * @return mixed
     */
    public function execute()
    {
        $resultRaw = $this->resultFactory->create(ResultFactory::TYPE_RAW);

        $layout = $this->layoutFactory->create();
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $configLoader = $objectManager->get(\Magento\Theme\Block\Html\Header\Logo::class);
        \Magento\Framework\App\ObjectManager::getInstance()->get('Psr\Log\LoggerInterface')->info("logo url ".$configLoader->getLogoSrc());
        $block = $layout->createBlock(\Magento\Theme\Block\Html\Header\Logo::class)->setTemplate("Magento_Theme::html/header/logo.phtml");

        $resultRaw->setContents($block->toHtml());
        return $resultRaw;
    }
}
