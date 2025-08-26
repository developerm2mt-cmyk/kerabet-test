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
use Webkul\Popup\Model\PopupFactory;
use Webkul\Popup\Model\NewsletterFactory;

class Delete extends Action
{
    /**
     * @var \Webkul\Popup\Model\PopupFactory
     */
    protected $popupFactory;

    /**
     * @var Webkul\Popup\Model\NewsletterFactory
     */
    private $newsletterFactory;

    /**
     * @param Action\Context $context
     * @param PopupFactory $popupFactory
     * @param NewsletterFactory $newsletterFactory
     */
    public function __construct(
        Action\Context $context,
        PopupFactory $popupFactory,
        NewsletterFactory $newsletterFactory
    ) {
        parent::__construct($context);
        $this->popupFactory = $popupFactory;
        $this->newsletterFactory = $newsletterFactory;
    }

    /**
     * Delete action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $id = (int) $this->getRequest()->getParam('id');
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($id) {
            try {
                $collection = $this->popupFactory->create()->load($id);
                $collection->delete();

                //delete collection of newsletter
                $newsletter = $this->newsletterFactory->create();
                $newsletter->getCollection()->addFieldToFilter('popup_id', $id);
                $newsletter->delete();

                $this->messageManager->addSuccess(__('Popup deleted successfully'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addError($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
            }
        }
        $this->messageManager->addError(__('Popup does not exist'));
        return $resultRedirect->setPath('*/*/');
    }

    /**
     * @inheritdoc
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Webkul_Popup::popup_delete');
    }
}
