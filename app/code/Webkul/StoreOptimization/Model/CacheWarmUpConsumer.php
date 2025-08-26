<?php
/**
 * Webkul Software
 *
 * @category  Webkul
 * @package   Webkul_StoreOptimization
 * @author    Webkul Software Private Limited
 * @copyright Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */

namespace Webkul\StoreOptimization\Model;

use Magento\Framework\MessageQueue\ConsumerConfiguration;

/**
 * Class CacheWarmUpConsumer cache warmup
 */
class CacheWarmUpConsumer extends ConsumerConfiguration
{
    public const CONSUMER_NAME = "cache.warmup.topic";

    public const QUEUE_NAME = "cache.warmup.topic";

    /**
     * @var \Webkul\StoreOptimization\Helper\Image
     */
    protected $imageHelper;

    /**
     * @var Magento\Framework\HTTP\Client\Curl
     */
    protected $curl;

    /**
     * @param \Webkul\StoreOptimization\Helper\Image $imageHelper
     * @param Magento\Framework\HTTP\Client\Curl $curl
     */
    public function __construct(
        \Webkul\StoreOptimization\Helper\Image $imageHelper,
        \Magento\Framework\HTTP\Client\Curl $curl
    ) {
        $this->imageHelper = $imageHelper;
        $this->curl = $curl;
    }

    /**
     * Consumer process start
     *
     * @param string $messagesBody
     * @return string
     */
    public function process($messagesBody = null)
    {
        try {
            $messagesBody = $this->imageHelper->decodeJson($messagesBody);
            
            $this->imageHelper->createWarmupLog("Queue Started");
            foreach ($messagesBody as $modelData) {
                $modelData = (array)$modelData;
                $cacheUrl = $modelData["url"];
                if ($this->imageHelper->getIsImageOptimizationEnable() &&
                    $this->imageHelper->getImageCompressionType() == "webp") {

                    $this->curl->addHeader("ACCEPT", "image/webp");
                }
                $this->curl->get($cacheUrl);
                $this->imageHelper->createWarmupLog("Url Cached: ". $cacheUrl);

            }
        } catch (\Exception $e) {
            $this->imageHelper->createWarmupLog("Exception: ". $e->getMessage());
        }
    }
}
