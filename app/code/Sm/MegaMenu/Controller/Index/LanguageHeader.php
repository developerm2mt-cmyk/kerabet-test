<?php
namespace Sm\MegaMenu\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\View\LayoutFactory;
use Magento\Store\Block\Switcher;
/**
 * Class HeaderScript
 * @package Sm\MegaMenu\Controller\Index
 */
class LanguageHeader extends Action
{
    /**
     * @var LayoutFactory
     */
    protected $layoutFactory;
    protected $switcher;

    /**
     * HeaderScript constructor.
     * @param Context $context
     * @param LayoutFactory $layoutFactory
     */
    public function __construct(
        Context $context,
        LayoutFactory $layoutFactory,
        Switcher $switcher
    ) {
        $this->layoutFactory = $layoutFactory;
        $this->switcher = $switcher;
        parent::__construct($context);
    }

    /**
     * @return mixed
     */
    public function execute()
    {
        $resultRaw = $this->resultFactory->create(ResultFactory::TYPE_RAW);
        $layout = $this->layoutFactory->create();
        $block = $layout->createBlock(Switcher::class)
            ->setData('block',$this->switcher)
            ->setTemplate("Magento_Store::switch/languages.phtml")
            ->toHtml();
        $resultRaw->setContents($block);
        return $resultRaw;
    }
}
