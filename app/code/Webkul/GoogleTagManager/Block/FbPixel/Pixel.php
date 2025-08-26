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

namespace Webkul\GoogleTagManager\Block\FbPixel;

use Webkul\GoogleTagManager\Helper\Data as TagManagerHelper;

class Pixel extends \Magento\Framework\View\Element\Html\Links
{
    /**
     * Google Tag Manager data
     *
     * @var \Webkul\GoogleTagManager\Helper\Data
     */
    private $tagManagerHelper = null;

    /**
     * @param TagManagerHelper                                  $tagManagerHelper
     * @param \Magento\Framework\Json\Helper\Data               $jsonHelper
     * @param \Magento\Framework\View\Element\Template\Context  $context
     * @param array                                             $data
     */
    public function __construct(
        TagManagerHelper $tagManagerHelper,
        \Magento\Framework\Json\Helper\Data $jsonHelper,
        \Magento\Framework\View\Element\Template\Context $context,
        array $data = []
    ) {
        $this->tagManagerHelper = $tagManagerHelper;
        $this->jsonHelper = $jsonHelper;
        parent::__construct($context, $data);
    }

    /**
     * Get Helper
     *
     * @return Webkul\GoogleTagManager\Helper\Data
     */
    public function getHelper()
    {
        return $this->tagManagerHelper;
    }

    /**
     * Get Json Helper
     *
     * @return \Magento\Framework\Json\Helper\Data
     */
    public function getJsonHelper()
    {
        return $this->jsonHelper;
    }
}
