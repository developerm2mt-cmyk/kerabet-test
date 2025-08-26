<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_Popup
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Webkul\Popup\Block\Popup;

use Magento\Framework\View\Element\Template;

class GetPopup extends Template
{
    /**
     * @var array
     */
    protected $jsLayout;
    
    /**
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Webkul\Popup\Helper\Data $helper
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Webkul\Popup\Helper\Data $helper,
        array $data = []
    ) {
        $this->helper = $helper;
        $this->jsLayout = isset($data['jsLayout']) && is_array($data['jsLayout']) ? $data['jsLayout'] : [];
        parent::__construct($context, $data);
    }

    /**
     * Get Layout
     *
     * @return string
     */
    public function getJsLayout()
    {
        return \Zend_Json::encode($this->jsLayout);
    }

    /**
     * GetPopupData
     *
     * @return array
     */
    public function getPopupData()
    {
        if ($this->helper->getModuleMode()) {
            return $this->helper->getTemplateData();
        }
        return [];
    }

    /**
     * GetGroupId
     *
     * @return string
     */
    public function getGroupId()
    {
        return $this->helper->getGroupId();
    }
}
