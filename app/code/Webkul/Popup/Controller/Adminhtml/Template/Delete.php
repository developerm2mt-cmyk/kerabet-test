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

namespace Webkul\Popup\Controller\Adminhtml\Template;

use Magento\Backend\App\Action;
use Webkul\Popup\Model\TemplateFactory;

class Delete extends Action
{
    /**
     * @var \Webkul\Popup\Model\TemplateFactory
     */
    protected $templateFactory;

    /**
     * @param Action\Context $context
     * @param \Webkul\Popup\Model\TemplateFactory $templateFactory
     */
    public function __construct(
        Action\Context $context,
        TemplateFactory $templateFactory
    ) {
        parent::__construct($context);
        $this->templateFactory = $templateFactory;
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
                $collection = $this->templateFactory->create()->load($id);
                if (count($collection->getData()) > 0) {
                    if ($collection->getData()['field_status']==0) {
                        $collection->delete();
                        $this->messageManager->addSuccess(__('Template deleted successfully'));
                    } else {
                        $this->messageManager->addError(__("This can't be delete. Please select another one."));
                    }
                }
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addError($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
            }
        }
    }

    /**
     * @inheritdoc
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Webkul_Popup::template_delete');
    }
}
