<?php
/**
 * Google Tag Manager
 *
 * @category  Webkul
 * @package   Webkul_GoogleTagManager
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */

namespace Webkul\GoogleTagManager\Controller\Adminhtml\Googletagmanager;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Filesystem\DirectoryList;

/**
 * Class Container action which exports json file
 */
class Container extends \Magento\Backend\App\Action implements HttpGetActionInterface
{
    /**
     * Authorization level of a basic admin session
     */
    const ADMIN_RESOURCE = 'Webkul_GoogleTagManager::config_googleTagManager';

    /**
     * @var \Magento\Backend\App\Response\Http\FileFactory
     */
    protected $fileFactory;

    /**
     * @var \Magento\PageCache\Model\Config
     */
    protected $config;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\App\Response\Http\FileFactory $fileFactory
     * @param \Magento\PageCache\Model\Config $config
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\App\Response\Http\FileFactory $fileFactory,
        \Magento\PageCache\Model\Config $config,
        \Webkul\GoogleTagManager\Helper\Data $gtmHelper
    ) {
        parent::__construct($context);
        $this->config = $config;
        $this->fileFactory = $fileFactory;
        $this->gtmHelper = $gtmHelper;
    }

    /**
     * Export Configuration as .json
     *
     * @return \Magento\Framework\App\ResponseInterface
     */
    public function execute()
    {
        $fileName = 'webkulgtm.json';
        $analyticsId = $this->gtmHelper->getGoogleAnalyticsId();
        $content = $this->getContent($analyticsId);
        return $this->fileFactory->create($fileName, $content, DirectoryList::VAR_DIR);
    }
    
    private function getContent($analyticsId)
    {
        return
        '{
            "exportFormatVersion": 2,
            "exportTime": "2020-06-24 11:31:33",
            "containerVersion": {
                "path": "accounts/6001464811/containers/31734370/versions/1",
                "accountId": "6001464811",
                "containerId": "31734370",
                "containerVersionId": "1",
                "name": "version 1",
                "description": "added triggers and tags for Google Analytics and Enhanced E commerce.",
                "container": {
                    "path": "accounts/6001464811/containers/31734370",
                    "accountId": "6001464811",
                    "containerId": "31734370",
                    "name": "test 2",
                    "publicId": "GTM-TMSD6V6",
                    "usageContext": [
                        "WEB"
                    ],
                    "fingerprint": "1592934487911",
                    "tagManagerUrl": "https://tagmanager.google.com/#/container/accounts/6001464811/containers/31734370/workspaces?apiLink=container"
                },
                "tag": [
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "tagId": "10",
                        "name": "Webkul Google Analytics",
                        "type": "ua",
                        "parameter": [
                            {
                                "type": "BOOLEAN",
                                "key": "overrideGaSettings",
                                "value": "false"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "trackType",
                                "value": "TRACK_PAGEVIEW"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "gaSettings",
                                "value": "{{Google Analytics Id}}"
                            }
                        ],
                        "fingerprint": "1592996087464",
                        "firingTriggerId": [
                            "2147479553",
                            "7",
                            "8",
                            "6"
                        ],
                        "tagFiringOption": "ONCE_PER_EVENT",
                        "monitoringMetadata": {
                            "type": "MAP"
                        }
                    },
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "tagId": "11",
                        "name": "webkul addtocart",
                        "type": "ua",
                        "parameter": [
                            {
                                "type": "BOOLEAN",
                                "key": "nonInteraction",
                                "value": "false"
                            },
                            {
                                "type": "BOOLEAN",
                                "key": "overrideGaSettings",
                                "value": "false"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "eventCategory",
                                "value": "Cart"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "trackType",
                                "value": "TRACK_EVENT"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "gaSettings",
                                "value": "{{Google Analytics Id}}"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "eventAction",
                                "value": "Add to Cart"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "eventLabel",
                                "value": "Add to Cart"
                            }
                        ],
                        "fingerprint": "1592996746470",
                        "firingTriggerId": [
                            "3"
                        ],
                        "tagFiringOption": "ONCE_PER_EVENT",
                        "monitoringMetadata": {
                            "type": "MAP"
                        }
                    },
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "tagId": "12",
                        "name": "Webkul Impression",
                        "type": "ua",
                        "parameter": [
                            {
                                "type": "BOOLEAN",
                                "key": "nonInteraction",
                                "value": "false"
                            },
                            {
                                "type": "BOOLEAN",
                                "key": "overrideGaSettings",
                                "value": "false"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "eventCategory",
                                "value": "Catalog"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "trackType",
                                "value": "TRACK_EVENT"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "gaSettings",
                                "value": "{{Google Analytics Id}}"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "eventAction",
                                "value": "Impression"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "eventLabel",
                                "value": "Impression"
                            }
                        ],
                        "fingerprint": "1592996810861",
                        "firingTriggerId": [
                            "4"
                        ],
                        "tagFiringOption": "ONCE_PER_EVENT",
                        "monitoringMetadata": {
                            "type": "MAP"
                        }
                    },
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "tagId": "13",
                        "name": "webkul product detail",
                        "type": "ua",
                        "parameter": [
                            {
                                "type": "BOOLEAN",
                                "key": "nonInteraction",
                                "value": "false"
                            },
                            {
                                "type": "BOOLEAN",
                                "key": "overrideGaSettings",
                                "value": "false"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "eventCategory",
                                "value": "Product"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "trackType",
                                "value": "TRACK_EVENT"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "gaSettings",
                                "value": "{{Google Analytics Id}}"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "eventAction",
                                "value": "Product View"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "eventLabel",
                                "value": "Product View"
                            }
                        ],
                        "fingerprint": "1592996898266",
                        "firingTriggerId": [
                            "5"
                        ],
                        "tagFiringOption": "ONCE_PER_EVENT",
                        "monitoringMetadata": {
                            "type": "MAP"
                        }
                    }
                ],
                "trigger": [
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "triggerId": "3",
                        "name": "webkul addtocart",
                        "type": "CUSTOM_EVENT",
                        "customEventFilter": [
                            {
                                "type": "EQUALS",
                                "parameter": [
                                    {
                                        "type": "TEMPLATE",
                                        "key": "arg0",
                                        "value": "{{_event}}"
                                    },
                                    {
                                        "type": "TEMPLATE",
                                        "key": "arg1",
                                        "value": "addToCart"
                                    }
                                ]
                            }
                        ],
                        "fingerprint": "1592935295830"
                    },
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "triggerId": "4",
                        "name": "webkul impression",
                        "type": "CUSTOM_EVENT",
                        "customEventFilter": [
                            {
                                "type": "EQUALS",
                                "parameter": [
                                    {
                                        "type": "TEMPLATE",
                                        "key": "arg0",
                                        "value": "{{_event}}"
                                    },
                                    {
                                        "type": "TEMPLATE",
                                        "key": "arg1",
                                        "value": "impression"
                                    }
                                ]
                            }
                        ],
                        "fingerprint": "1592935361538"
                    },
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "triggerId": "5",
                        "name": "webkul product details",
                        "type": "CUSTOM_EVENT",
                        "customEventFilter": [
                            {
                                "type": "EQUALS",
                                "parameter": [
                                    {
                                        "type": "TEMPLATE",
                                        "key": "arg0",
                                        "value": "{{_event}}"
                                    },
                                    {
                                        "type": "TEMPLATE",
                                        "key": "arg1",
                                        "value": "productDetails"
                                    }
                                ]
                            }
                        ],
                        "fingerprint": "1592935430439"
                    },
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "triggerId": "6",
                        "name": "window loaded",
                        "type": "WINDOW_LOADED",
                        "fingerprint": "1592935477545"
                    },
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "triggerId": "7",
                        "name": "dom ready",
                        "type": "DOM_READY",
                        "fingerprint": "1592935502204"
                    },
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "triggerId": "8",
                        "name": "page view",
                        "type": "PAGEVIEW",
                        "fingerprint": "1592935527726"
                    }
                ],
                "variable": [
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "variableId": "9",
                        "name": "Google Analytics Id",
                        "type": "gas",
                        "parameter": [
                            {
                                "type": "TEMPLATE",
                                "key": "cookieDomain",
                                "value": "auto"
                            },
                            {
                                "type": "BOOLEAN",
                                "key": "useEcommerceDataLayer",
                                "value": "true"
                            },
                            {
                                "type": "BOOLEAN",
                                "key": "doubleClick",
                                "value": "false"
                            },
                            {
                                "type": "BOOLEAN",
                                "key": "setTrackerName",
                                "value": "false"
                            },
                            {
                                "type": "BOOLEAN",
                                "key": "useDebugVersion",
                                "value": "false"
                            },
                            {
                                "type": "BOOLEAN",
                                "key": "useHashAutoLink",
                                "value": "false"
                            },
                            {
                                "type": "BOOLEAN",
                                "key": "decorateFormsAutoLink",
                                "value": "false"
                            },
                            {
                                "type": "BOOLEAN",
                                "key": "enableLinkId",
                                "value": "false"
                            },
                            {
                                "type": "BOOLEAN",
                                "key": "enableEcommerce",
                                "value": "true"
                            },
                            {
                                "type": "TEMPLATE",
                                "key": "trackingId",
                                "value": "'.$analyticsId.'"
                            }
                        ],
                        "fingerprint": "1592995968363"
                    }
                ],
                "builtInVariable": [
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "type": "PAGE_URL",
                        "name": "Page URL"
                    },
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "type": "PAGE_HOSTNAME",
                        "name": "Page Hostname"
                    },
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "type": "PAGE_PATH",
                        "name": "Page Path"
                    },
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "type": "REFERRER",
                        "name": "Referrer"
                    },
                    {
                        "accountId": "6001464811",
                        "containerId": "31734370",
                        "type": "EVENT",
                        "name": "Event"
                    }
                ],
                "fingerprint": "1592996996217",
                "tagManagerUrl": "https://tagmanager.google.com/#/versions/accounts/6001464811/containers/31734370/versions/1?apiLink=version"
            }
        }';
    }
}
