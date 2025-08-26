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

namespace Webkul\Popup\Block\Adminhtml\Popup;

use Magento\Catalog\Block\Adminhtml\Category\Tree;

class LayoutSetting extends Tree
{

    /**
     * __construct
     *
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Catalog\Model\ResourceModel\Category\Tree $categoryTree
     * @param \Magento\Framework\Registry $registry
     * @param \Magento\Catalog\Model\CategoryFactory $categoryFactory
     * @param \Magento\Framework\Json\EncoderInterface $jsonEncoder
     * @param \Magento\Framework\DB\Helper $resourceHelper
     * @param \Magento\Backend\Model\Auth\Session $backendSession
     * @param \Webkul\Popup\Model\NewsletterFactory $newsletterFactory
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Catalog\Model\ResourceModel\Category\Tree $categoryTree,
        \Magento\Framework\Registry $registry,
        \Magento\Catalog\Model\CategoryFactory $categoryFactory,
        \Magento\Framework\Json\EncoderInterface $jsonEncoder,
        \Magento\Framework\DB\Helper $resourceHelper,
        \Magento\Backend\Model\Auth\Session $backendSession,
        \Webkul\Popup\Model\NewsletterFactory $newsletterFactory,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $categoryTree,
            $registry,
            $categoryFactory,
            $jsonEncoder,
            $resourceHelper,
            $backendSession,
            $data
        );
        $this->registry = $registry;
        $this->newsletterFactory = $newsletterFactory;
    }

    /**
     * _prepareLayout
     */
    protected function _prepareLayout()
    {
        $this->setTemplate("popup/layoutSetting.phtml");
    }

    /**
     * Get newsletter template data
     *
     * @return array|null
     */
    public function getNewsletterData()
    {
        $newsletterTemp = '';
        $popupId = $this->getRequest()->getParam('id');
        if ($popupId) {
            $collection = $this->newsletterFactory->create()->getCollection()
            ->addFieldToFilter('popup_id', $popupId);

            if ($collection->getSize() > 0) {
                $newsletterTemp = $collection->getFirstItem();
            }
            return $newsletterTemp;
        }
    }
}
