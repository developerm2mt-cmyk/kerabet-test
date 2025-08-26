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

namespace Webkul\GoogleTagManager\ViewModel;

use Webkul\GoogleTagManager\Helper\Data as TagManagerHelper;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * ViewModel class
 */
class Helper implements ArgumentInterface
{
    /**
     * @var TagManagerHelper
     */
    private $gtmHelper;

    /**
     * @param TagManagerHelper $urlHelper
     */
    public function __construct(TagManagerHelper $gtmHelper)
    {
        $this->gtmHelper = $gtmHelper;
    }

    public function getGtmHelper()
    {
        return $this->gtmHelper;
    }
}
