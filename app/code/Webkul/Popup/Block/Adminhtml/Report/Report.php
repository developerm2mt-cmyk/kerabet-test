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

namespace Webkul\Popup\Block\Adminhtml\Report;

class Report extends \Magento\Backend\Block\Template
{
    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Framework\App\ResourceConnection $resource
     * @param \Webkul\Popup\Helper\Data $helper
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\App\ResourceConnection $resource,
        \Webkul\Popup\Helper\Data $helper,
        array $data = []
    ) {
        $this->helper = $helper;
        $this->resource = $resource;
        parent::__construct($context, $data);
    }

    /**
     * _prepareLayout
     */
    protected function _prepareLayout()
    {
        $this->setTemplate("report/report.phtml");
    }

    /**
     * @inheritdoc
     */
    public function getReportData()
    {
        $popupId = $this->getRequest()->getParam('id');
        return $this->helper->getPopupReportData($popupId);
    }
}
