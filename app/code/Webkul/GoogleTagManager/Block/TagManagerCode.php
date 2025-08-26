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

namespace Webkul\GoogleTagManager\Block;

use Magento\Framework\View\Element\Template\Context;
use Webkul\GoogleTagManager\Helper\Data as TagManagerHelper;

/**
 * Google Tag Manager Page Block
 */
class TagManagerCode extends \Magento\Framework\View\Element\Template
{
    /**
     * Google Tag Manager data
     *
     * @var \Webkul\GoogleTagManager\Helper\Data
     */
    private $tagManagerHelper = null;

    /**
     * @param Context          $context
     * @param TagManagerHelper $tagManagerHelper
     * @param array            $data
     */
    public function __construct(
        Context $context,
        TagManagerHelper $tagManagerHelper,
        array $data = []
    ) {
        $this->tagManagerHelper = $tagManagerHelper;
        parent::__construct($context, $data);
    }

    /**
     * Get Account Id
     *
     * @return string
     */
    public function getAccountId()
    {
        return $this->tagManagerHelper->getAccountId();
    }

    /**
     * Render tag manager JS
     *
     * @return string
     */
    protected function _toHtml()
    {
        if (!$this->tagManagerHelper->isEnabled()) {
            return '';
        }
        return parent::_toHtml();
    }
}
