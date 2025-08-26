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

use \Magento\Backend\App\Action;
use \Magento\Backend\App\Action\Context;
use Webkul\Popup\Model\TemplateFactory;
use Magento\Framework\Controller\ResultFactory;

class Save extends Action
{
    /**
     * @var TemplateFactory $templateFactory
     */
    private $templateFactory;

    /**
     * @param Context $context
     * @param TemplateFactory $templateFactory
     */
    public function __construct(
        Context $context,
        TemplateFactory $templateFactory
    ) {
        parent::__construct($context);
        $this->templateFactory = $templateFactory;
    }
    
    /**
     * Execute
     *
     * @return \Magento\Framework\View\Result\PageFactory
     */
    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        if (!empty($data)) {
            try {
                $templateData = $this->templateFactory->create();
                if (!empty($data['entity_id'])) {
                    $templateData = $templateData->load($data['entity_id']);

                } else {
                    unset($data['entity_id']);
                }
                $data['field_status'] = 0;
                $templateData->setData($data);
                $templateData->save();
                $this->messageManager->addSuccess(__('Template has been successfully saved.'));
            } catch (\Exception $e) {
                $this->messageManager->addError(__($e->getMessage()));
            }
            /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
            $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
            return $resultRedirect->setPath('*/*/');

        }
    }

    /**
     * Check page is allowed
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Webkul_Popup::add_template');
    }
}
