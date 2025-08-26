<?php
namespace Sm\MegaMenu\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\View\LayoutFactory;
use Magento\Store\Block\Switcher;
use Sm\Market\Helper\Data;

/**
 * Class HeaderScript
 * @package Sm\MegaMenu\Controller\Index
 */
class HeaderScript extends Action
{
    /**
     * @var LayoutFactory
     */
    protected $layoutFactory;
    protected $smhelper;

    /**
     * HeaderScript constructor.
     * @param Context $context
     * @param LayoutFactory $layoutFactory
     */
    public function __construct(
        Context $context,
        LayoutFactory $layoutFactory,
        Data $smhelper
    ) {
        $this->layoutFactory = $layoutFactory;
        $this->smhelper = $smhelper;
        parent::__construct($context);
    }

    /**
     * @return mixed
     */
    public function execute()
    {
        //$menuStyle = $this->smhelper->getGeneral('menu_style');
        $menuStyle = $this->smhelper;
        $style = $this->getRequest()->getParam('style', 'default');
        $resultRaw = $this->resultFactory->create(ResultFactory::TYPE_RAW);

        $layout = $this->layoutFactory->create();

        $block = $layout->createBlock(\Magento\Theme\Block\Html\Header::class)
            ->setData('config',$menuStyle)
            ->setTemplate("Magento_Theme::html/header-style/".$style.".phtml")
            ->toHtml();
        $resultRaw->setContents($block);
        return $resultRaw;
    }
}
