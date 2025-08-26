<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_StoreOptimization
 * @author    Webkul Software Private Limited
 * @copyright Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Webkul\StoreOptimization\Controller\Adminhtml\Warmup;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Customer\Model\Session;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\ResultFactory;

class Index extends Action
{
    /**
     * @var PageFactory
     */
    protected $_resultPageFactory;

    /**
     * @var Magento\Customer\Model\Session
     */
    protected $_customerSession;

    /**
     * @var Magento\Framework\Registry
     */
    protected $_coreRegistry ;

    /**
     * @var Webkul\StoreOptimization\Helper\Image
     */
    protected $imageHelper ;

    /**
     * @var \Magento\UrlRewrite\Model\ResourceModel\UrlRewriteCollectionFactory
     */
    protected $urlCollectionFactory;

    /**
     * @var \Magento\Framework\MessageQueue\PublisherInterface
     */
    protected $publisher;

    /**
     *
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param Session $customerSession
     * @param \Webkul\StoreOptimization\Helper\Image $imageHelper
     * @param \Magento\Framework\Registry $coreRegistry
     * @param \Magento\UrlRewrite\Model\ResourceModel\UrlRewriteCollectionFactory $urlCollectionFactory
     * @param \Magento\Framework\MessageQueue\PublisherInterface $publisher
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        Session $customerSession,
        \Webkul\StoreOptimization\Helper\Image $imageHelper,
        \Magento\Framework\Registry $coreRegistry,
        \Magento\UrlRewrite\Model\ResourceModel\UrlRewriteCollectionFactory $urlCollectionFactory,
        \Magento\Framework\MessageQueue\PublisherInterface $publisher
    ) {
    
        $this->_customerSession = $customerSession;
        $this->_resultPageFactory = $resultPageFactory;
        $this->imageHelper = $imageHelper;
        $this->_coreRegistry = $coreRegistry;
        $this->urlCollectionFactory = $urlCollectionFactory;
        $this->publisher = $publisher;
        parent::__construct($context);
    }
    
    /**
     * @inheritDoc
     */
    public function execute()
    {
        $collection = $this->urlCollectionFactory->create();
        $collectionData = $collection->getData();
        $queueData = [];
        foreach ($collectionData as $modelData) {
            $baseUrl = $this->imageHelper->getStoreById($modelData["store_id"])->getBaseUrl();
            $cacheUrl = $baseUrl.=$modelData["request_path"];
            $queueData[$cacheUrl] = ["url" => $cacheUrl];
        }
        $queueSize = count($queueData);
        if ($queueSize > 5000) {
            $queueData = array_chunk($queueData, 5000);
            foreach ($queueData as $queueChunks) {
                $this->publisher->publish('cache.warmup.topic', $this->imageHelper->encodeJson($queueChunks));
            }
        } else {
            $this->publisher->publish('cache.warmup.topic', $this->imageHelper->encodeJson($queueData));
        }
        $data = ["message" => __("Added %1 unique url's to queue", $queueSize)];
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $resultJson->setData($data);

        return $resultJson;
    }

    /**
     * Check for is allowed
     *
     * @return boolean
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Webkul_StoreOptimization::settings');
    }
}
