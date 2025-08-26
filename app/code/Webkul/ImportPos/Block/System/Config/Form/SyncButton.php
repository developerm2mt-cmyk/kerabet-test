<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_ImportPos
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Webkul\ImportPos\Block\System\Config\Form;

use Magento\Framework\App\Filesystem\DirectoryList;

class SyncButton extends \Magento\Config\Block\System\Config\Form\Field
{
    const BUTTON_TEMPLATE = 'system/config/sync_button.phtml';

    /**
     * Agreement constructor
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param array                                            $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Webkul\ImportPos\Helper\Data $helper,
        array $data = []
    ) {
        $this->helper = $helper;
        parent::__construct($context, $data);
    }

    /**
     * Set template to itself.
     *
     * @return $this
     */
    protected function _prepareLayout()
    {
        parent::_prepareLayout();
        if (!$this->getTemplate()) {
            $this->setTemplate(static::BUTTON_TEMPLATE);
        }

        return $this;
    }
    /**
     * Render button.
     *
     * @param \Magento\Framework\Data\Form\Element\AbstractElement $element
     *
     * @return string
     */
    public function render(\Magento\Framework\Data\Form\Element\AbstractElement $element)
    {
        // Remove scope label
        $element->unsScope()->unsCanUseWebsiteValue()->unsCanUseDefaultValue();

        return parent::render($element);
    }

    /**
     * last customer Id
     *
     * @return string
     */
    public function getLastCustomerId()
    {
        return $this->getHelper()->getConfig('pos_import/customer/customer_last_index');
    }

    /**
     * Return ajax url for button.
     *
     * @return string
     */
    public function getAjaxUrl()
    {
        return $this->getUrl('importpos/import/customer');
    }

    /**
     * Return ImportPos helper.
     *
     * @return Webkul\ImportPos\Helper\Data
     */
    public function getHelper()
    {
        return $this->helper;
    }

    /**
     * Get the button.
     *
     * @param \Magento\Framework\Data\Form\Element\AbstractElement $element
     *
     * @return string
     */
    protected function _getElementHtml(\Magento\Framework\Data\Form\Element\AbstractElement $element)
    {
        return $this->_toHtml();
    }

    /**
     * Return button label.
     *
     * @return string
     */
    public function getButtonLabel()
    {
        return __('Synchronize');
    }
}
