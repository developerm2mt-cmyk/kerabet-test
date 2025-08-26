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
namespace Webkul\StoreOptimization\Helper;

use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Customer\Model\Session;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Directory\Model\CurrencyConfig;
use Magento\Directory\Helper\Data as DirectoryHelper;

/**
 * StoreOptimization image helper.
 */
class Image extends \Magento\Framework\App\Helper\AbstractHelper
{

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $_storeManager;

    /**
     * @var \Webkul\StoreOptimization\Logger\Logger
     */
    protected $optimizerLogger;

    /**
     * @var \Webkul\StoreOptimization\Logger\CacheWarmerLog
     */
    protected $warmupLogger;
    
    /**
     * @var \Magento\Framework\Json\Helper\Data
     */
    protected $jsonHelper;

    /**
     * @var \Magento\Framework\App\RequestInterface
     */
    protected $request;

    /**
     * Init function
     *
     * @param \Magento\Framework\App\Helper\Context $context
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     * @param \Webkul\StoreOptimization\Logger\Logger $optimizerLogger
     * @param \Webkul\StoreOptimization\Logger\CacheWarmerLog $warmupLogger
     * @param \Magento\Framework\Json\Helper\Data $jsonHelper
     * @param \Magento\Framework\App\RequestInterface $httpRequest
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Webkul\StoreOptimization\Logger\Logger $optimizerLogger,
        \Webkul\StoreOptimization\Logger\CacheWarmerLog $warmupLogger,
        \Magento\Framework\Json\Helper\Data $jsonHelper,
        \Magento\Framework\App\RequestInterface $httpRequest
    ) {
        parent::__construct($context);
        $this->_storeManager = $storeManager;
        $this->optimizerLogger = $optimizerLogger;
        $this->warmupLogger = $warmupLogger;
        $this->jsonHelper = $jsonHelper;
        $this->request = $httpRequest;
    }

    /**
     * Get is image optimization enabled
     *
     * @return boolean
     */
    public function getIsImageOptimizationEnable()
    {
        return $this->scopeConfig->getValue(
            'wkoptimization/image_optimization/active',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get image compression type
     *
     * @return boolean
     */
    public function getImageCompressionType()
    {
        return $this->scopeConfig->getValue(
            'wkoptimization/image_optimization/type',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
    
    /**
     * Get image compress quality
     *
     * @return int
     */
    public function getImageQuality()
    {
        return (int)$this->scopeConfig->getValue(
            'wkoptimization/image_optimization/quality',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get Image Encoding
     *
     * @return string
     */
    public function getImageEncoding()
    {
        return $this->scopeConfig->getValue(
            'wkoptimization/image_optimization/encoding',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Is webp supported in broswer
     *
     * @return boolean
     */
    public function isWebpSupportedInBrowser()
    {
        $browserDetails  = $this->getBrowser();
        $domain = $this->request->getServer('HTTP_ACCEPT');
        
        $webpPattern = "/image\/webp/i";
        if (preg_match($webpPattern, $domain)) {
            return true;
        } elseif ($browserDetails['name'] =='Safari' && $browserDetails['version'] >= 14) {
            return true;
        }
        return false;
    }

    /**
     * Get browser details
     *
     * @return array
     */
    public function getBrowser()
    {
        $u_agent = $this->request->getServer('HTTP_USER_AGENT');
        $bname = 'Unknown';
        $platform = 'Unknown';
        $version= "";
      
        //First get the platform?
        if (preg_match('/linux/i', $u_agent)) {
            $platform = 'linux';
        } elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
            $platform = 'mac';
        } elseif (preg_match('/windows|win32/i', $u_agent)) {
            $platform = 'windows';
        }
      
        // get the name of the useragent yes seperately and for good reason
        if (preg_match('/Firefox/i', $u_agent)) {
            $bname = 'Mozilla Firefox';
            $ub = "Firefox";
        } elseif (preg_match('/OPR/i', $u_agent)) {
            $bname = 'Opera';
            $ub = "Opera";
        } elseif (preg_match('/Chrome/i', $u_agent) && !preg_match('/Edge/i', $u_agent)) {
            $bname = 'Google Chrome';
            $ub = "Chrome";
        } elseif (preg_match('/Safari/i', $u_agent) && !preg_match('/Edge/i', $u_agent)) {
            $bname = 'Safari';
            $ub = "Safari";
        } elseif (preg_match('/Edge/i', $u_agent)) {
            $bname = 'Edge';
            $ub = "Edge";
        }
      
        // finally get the correct version number
        $known = ['Version', $ub, 'other'];
        $pattern = '#(?<browser>' . join('|', $known) .
        ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
        // see how many we have
        // if (!preg_match_all($pattern, $u_agent, $matches));
        preg_match_all($pattern, $u_agent, $matches);
        $i = count($matches['browser']);
        if ($i != 1) {
          //we will have two since we are not using 'other' argument yet
          //see if version is before or after the name
            if (strripos($u_agent, "Version") < strripos($u_agent, $ub)) {
                    $version= $matches['version'][0];
            } else {
                $version= $matches['version'][1];
            }
        } else {
            $version= $matches['version'][0];
        }
      
        // check if we have a number
        if ($version==null || $version=="") {
            $version="?";
        }
      
        return [
          'userAgent' => $u_agent,
          'name'      => $bname,
          'version'   => $version,
          'platform'  => $platform,
          'pattern'    => $pattern
        ];
    }

    /**
     * JSON encode
     *
     * @param array $data
     * @return string
     */
    public function encodeJson($data)
    {
        return $this->jsonHelper->jsonEncode($data);
    }

    /**
     * JSON decode
     *
     * @param string $data
     * @return array
     */
    public function decodeJson($data)
    {
        return $this->jsonHelper->jsonDecode($data);
    }

    /**
     * Get store by store id
     *
     * @param int $id
     * @return \Magento\Store\Api\Data\StoreInterface
     */
    public function getStoreById($id)
    {
        return $this->_storeManager->getStore($id);
    }

    /**
     * Create Warmup urls log
     *
     * @param string $log
     * @return void
     */
    public function createWarmupLog($log)
    {
        $this->warmupLogger->info($log);
    }

    /**
     * Create log
     *
     * @param mixed $log
     * @return void
     */
    public function createLog($log)
    {
        $this->optimizerLogger->info($log);
    }

    /**
     * Get Image Option
     *
     * @return array
     */
    public function getImageOptions()
    {
        return [
            'png' => [
                'encoding' => $this->getImageEncoding(),
                'near-lossless' => 60,
                'quality' => $this->getImageQuality(),
                'sharp-yuv' => true,
            ],
            'jpeg' => [
                'encoding' => $this->getImageEncoding(),
                'quality' => $this->getImageQuality(),
                'auto-limit' => true,
                'sharp-yuv' => true,
            ]
        ];
    }
}
