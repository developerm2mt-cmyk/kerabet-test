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

namespace Webkul\Popup\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use \Webkul\Popup\Model\PopupReportFactory;

class Data extends AbstractHelper
{
    /**
     * @var \Webkul\Popup\Model\TemplateFactory
     */
    private $templateFactory;

    /**
     * @var \Webkul\Popup\Model\PopupReportFactory
     */
    private $popupReportFactory;

    /**
     * @var \Magento\Cms\Model\Template\FilterProvider
     */
    private $_filterProvider;

    /**
     * @var \Magento\Customer\Model\Session
     */
    private $_customerSession;

    /**
     * @param \Magento\Framework\App\Helper\Context $context
     * @param \Magento\Cms\Model\Template\FilterProvider $filterProvider
     * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
     * @param \Webkul\Popup\Model\TemplateFactory $templateFactory
     * @param \Webkul\Popup\Model\ResourceModel\Popup\CollectionFactory $popupFactory
     * @param \Webkul\Popup\Model\ResourceModel\Newsletter\CollectionFactory $newsletterFactory
     * @param PopupReportFactory $popupReportFactory
     * @param \Magento\Customer\Model\Session $customerSession
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Cms\Model\Template\FilterProvider $filterProvider,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Webkul\Popup\Model\ResourceModel\Template\Collection $templateFactory,
        \Webkul\Popup\Model\ResourceModel\Popup\CollectionFactory $popupFactory,
        \Webkul\Popup\Model\ResourceModel\Newsletter\Collection $newsletterFactory,
        PopupReportFactory $popupReportFactory,
        \Magento\Customer\Model\Session $customerSession
    ) {
        parent::__construct($context);
        $this->_filterProvider = $filterProvider;
        $this->scopeConfig = $scopeConfig;
        $this->templateFactory = $templateFactory;
        $this->popupFactory = $popupFactory;
        $this->newsletterFactory = $newsletterFactory;
        $this->popupReportFactory = $popupReportFactory;
        $this->_customerSession = $customerSession;
    }

    /**
     * This method is used to return the the customer group id.
     *
     * @return int
     */
    public function getGroupId()
    {
        if ($this->_customerSession->isLoggedIn()) {
            return $this->_customerSession->getCustomer()->getGroupId();
        } else {
            return 0;
        }
    }

    /**
     * Get template data
     *
     * @return array
     */
    public function getTemplateData()
    {
        $now = new \DateTime();
        $collection = $this->templateFactory;
        $popupTable = $collection->getTable('wk_popup');
        $newsletterTable = $collection->getTable('wk_layout_template');
        $collection->getSelect()->join(
            ['pt' => $popupTable],
            'main_table.entity_id = pt.layout_type',
        );
        $newsletterCollection = $this->newsletterFactory;
        $newsletterCollection->getSelect()->join(
            ['pt' => $popupTable],
            'pt.entity_id = main_table.popup_id',
        );
        $output['popupInfo'] = $collection->getData();
        $totalPopupInfo = count($output['popupInfo']);
        for ($i=0; $i<$totalPopupInfo; $i++) {
            $output['popupInfo'][$i]['template_html'] = $this->_filterProvider
            ->getPageFilter()
            ->filter($output['popupInfo'][$i]['template_html']);
        }
        $output['popupLayoutInfo'] = $newsletterCollection->getData();
        return $output;
    }

    /**
     * Get popup data
     *
     * @param int $id
     * @return array
     */
    public function getPopupData($id)
    {
        $items = $this->popupFactory->create()->addFieldToFilter('layout_type', ['eq' => $id])->getData();
        $this->_loadedData = [];

        foreach ($items as $popup) {
            $this->_loadedData = $popup;
        }
        return $this->_loadedData;
    }

    /**
     * Get newsletter data
     *
     * @param int $id
     * @return array
     */
    public function getNewsletterData($id)
    {
        $items = $this->newsletterFactory->create()->addFieldToFilter('popup_id', ['eq' => $id])->getData();
        $this->_loadedData = [];

        foreach ($items as $new) {
            $this->_loadedData = $new;
        }
        return $this->_loadedData;
    }

    /**
     * Get Popup Report data
     *
     * @param int $id
     * @return array
     */
    public function getPopupReportData($id)
    {
        $popupReportCollection = $this->popupReportFactory->create();
        $items = $popupReportCollection->getCollection()->addFieldToFilter('popup_id', $id)
        ->setOrder('entity_id', 'DESC')
        ->setPageSize(6)
        ->getData();
        return $items;
    }

    /**
     * Get module mode
     *
     * @return int
     */
    public function getModuleMode()
    {
        return $this->scopeConfig->getValue(
            'popup/general_settings/display_popup'
        );
    }
}
