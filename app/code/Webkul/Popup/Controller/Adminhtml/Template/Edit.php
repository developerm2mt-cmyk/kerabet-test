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
use Magento\Framework\Controller\ResultFactory;

class Edit extends Action
{
    /**
     * @var \Magento\Framework\Registry
     */
    private $coreRegistry;

    /**
     * @var \Webkul\Popup\Model\TemplateFactory
     */
    private $templateFactory;

    /**
     * @var Magento\Framework\View\Result\PageFactory
     */
    private $resultPageFactory;

    /**
     * @param \Magento\Framework\Registry $coreRegistry
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
     * @param \Webkul\Popup\Model\TemplateFactory $templateFactory
     */
    public function __construct(
        \Magento\Framework\Registry $coreRegistry,
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory,
        \Webkul\Popup\Model\TemplateFactory $templateFactory
    ) {
        $this->coreRegistry = $coreRegistry;
        $this->templateFactory = $templateFactory;
        $this->resultPageFactory = $resultPageFactory;
        parent::__construct($context);
    }

    /**
     * Execute
     */
    public function execute()
    {
        $templateId = (int) $this->getRequest()->getParam('id');
        $templateData = $this->templateFactory->create();

        if ($templateId) {
            $templateData = $templateData->load($templateId);
            $templateTitle = '';
            if (!$templateData->getEntityId()) {
                $this->messageManager->addError(__('Template data no longer exist.'));
                /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
                return $resultRedirect->setPath('*/*/');
            }
        }
        $this->coreRegistry->register('template_data', $templateData);
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $title = $templateId ? __('Edit Template').$templateTitle : __('Add Template');
        $resultPage->getConfig()->getTitle()->prepend($title);
        return $resultPage;
    }

    /**
     * Check page is allowed
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Webkul_Popup::add_template');
    }
}
