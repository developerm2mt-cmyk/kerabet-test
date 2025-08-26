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
class FooterCotent extends Action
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
        $block = $layout->createBlock(\Magento\Cms\Block\Block::class);
        $block->setBlockId('footer-7-content');

        $resultRaw->setContents($block->toHtml());
        return $resultRaw;
    }
}
