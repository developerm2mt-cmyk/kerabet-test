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
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;

class NewAction extends Action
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
     * @param Context $context
     * @param \Magento\Framework\Registry $coreRegistry
     * @param \Webkul\Popup\Model\PopupFactory $popupFactory
     */

    public function __construct(
        Context $context,
        \Magento\Framework\Registry $coreRegistry,
        \Webkul\Popup\Model\PopupFactory $popupFactory
    ) {
        parent::__construct($context);
        $this->coreRegistry = $coreRegistry;
        $this->popupFactory = $popupFactory;
    }

    /**
     * Execute
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_FORWARD);
        $title = __('Add Popup');
        $resultPage->forward('edit');
        return $resultPage;
    }

    /**
     * Check for is allowed
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Webkul_Popup::add_popup');
    }
}
