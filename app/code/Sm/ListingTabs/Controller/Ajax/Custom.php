<?php
namespace Sm\ListingTabs\Controller\Ajax;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\LayoutFactory;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\App\RequestInterface;

class Custom extends Action
{
    protected $layoutFactory;
    protected $jsonFactory;
    protected $request;

    public function __construct(
        Context $context,
        LayoutFactory $layoutFactory,
        JsonFactory $jsonFactory,
        RequestInterface $request
    ) {
        $this->layoutFactory = $layoutFactory;
        $this->jsonFactory = $jsonFactory;
        $this->request = $request;
        parent::__construct($context);
    }

    public function execute()
    {
        $resultJson = $this->jsonFactory->create();

        try {
            $params = $this->getRequest()->getPostValue();

            $layout = $this->layoutFactory->create();

            /** @var \Sm\ListingTabs\Block\ListingTabs $block */
            $block = $layout->createBlock(\Sm\ListingTabs\Block\ListingTabs::class);
            $block->setTemplate('Sm_ListingTabs::default.phtml');
            

            // You can pass these values from JS or set defaults here
            $block->setData([
                'mt_custom'=> true,
                'title' => $params['title'] ?? '',
                'type_show' => $params['type_show'] ?? 'slider',
                'type_listing' => $params['type_listing'] ?? 'all',
                'display_countdown' => $params['display_countdown'] ?? 0,
                'under_price' => $params['under_price'] ?? 5,
                'type_filter' => $params['type_filter'] ?? 'categories',
                'field_tabs' => $params['field_tabs'] ?? '',
                'category_select' => $params['category_select'] ?? '',
                'category_tabs' => $params['category_tabs'] ?? '4128',
                'order_by' => $params['order_by'] ?? 'created_at',
                'order_dir' => $params['order_dir'] ?? 'DESC',
                'limitation' => $params['limitation'] ?? 10,
                'attribute' => $params['attribute'] ?? 'es_carrusel_1',
            ]);

            


            // $list = $block->getList(); 

            // $block->setData('list', $list);

            $html = $block->toHtml();

            return $resultJson->setData([
                'success' => true,
                'html' => $html
            ]);
        } catch (\Exception $e) {
            return $resultJson->setData([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
}
