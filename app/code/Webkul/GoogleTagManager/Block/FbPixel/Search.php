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

use Magento\CatalogSearch\Helper\Data;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

class Search extends Template
{
    /**
     * Catalog search data
     *
     * @var Data
     */
    protected $catalogSearchData;

    /**
     * @param Context $context
     * @param Data    $catalogSearchData
     * @param \Webkul\GoogleTagManager\Helper\Data $tagManagerHelper
     * @param array   $data
     */
    public function __construct(
        Context $context,
        Data $catalogSearchData,
        \Webkul\GoogleTagManager\Helper\Data $tagManagerHelper,
        array $data = []
    ) {
        $this->catalogSearchData = $catalogSearchData;
        $this->tagManagerHelper = $tagManagerHelper;
        parent::__construct(
            $context,
            $data
        );
    }

    public function getSearchQuery()
    {
        return $this->catalogSearchData->getEscapedQueryText();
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
}
