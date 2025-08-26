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

namespace Webkul\Popup\Controller\Adminhtml\Popup;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultFactory;

class Edit extends Action
{
    /**
     * @var \Magento\Framework\Registry
     */
    private $coreRegistry;

    /**
     * @var \Webkul\Popup\Model\PopupFactory
     */
    private $popupFactory;

    /**
     * @var Magento\Framework\View\Result\PageFactory
     */
    private $resultPageFactory;

    /**
     * @param \Magento\Framework\Registry $coreRegistry
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
     * @param \Webkul\Popup\Model\PopupFactory $popupFactory
     */
    public function __construct(
        \Magento\Framework\Registry $coreRegistry,
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory,
        \Webkul\Popup\Model\PopupFactory $popupFactory
    ) {
        $this->coreRegistry = $coreRegistry;
        $this->popupFactory = $popupFactory;
        $this->resultPageFactory = $resultPageFactory;
        parent::__construct($context);
    }

    /**
     * Execute
     */
    public function execute()
    {
        $popupId = (int) $this->getRequest()->getParam('id');
        $popupData = $this->popupFactory->create();

        if ($popupId) {
            $popupData = $popupData->load($popupId);
            $popupTitle = '';
            if (!$popupData->getEntityId()) {
                $this->messageManager->addError(__('Popup data no longer exist.'));
                /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
                return $resultRedirect->setPath('*/*/');
            }
        }

        $this->coreRegistry->register('popup_data', $popupData);
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $title = $popupId ? __('Edit Popup').$popupTitle : __('Add Popup');
        $resultPage->getConfig()->getTitle()->prepend($title);
        return $resultPage;
    }

    /**
     * Check page is allowed
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Webkul_Popup::add_popup');
    }
}
