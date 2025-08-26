<?php
/**
 * Google Tag Manager
 *
 * @category  Webkul
 * @package   Webkul_GoogleTagManager
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Webkul\GoogleTagManager\Block\System\Config\Form\Field\Export;

/**
 * Class Export Container
 */
class Container extends \Magento\Config\Block\System\Config\Form\Field
{
    /**
     * Retrieve element HTML markup
     *
     * @param \Magento\Framework\Data\Form\Element\AbstractElement $element
     * @return string
     */
    protected function _getElementHtml(\Magento\Framework\Data\Form\Element\AbstractElement $element)
    {
        /** @var \Magento\Backend\Block\Widget\Button $buttonBlock  */
        $buttonBlock = $this->getForm()->getLayout()->createBlock(
            \Magento\Backend\Block\Widget\Button::class
        );

        $params = [
            'website' => $buttonBlock->getRequest()->getParam('website')
        ];

        $data = [
            'id' => 'container-export',
            'label' => $this->getLabel(),
            'onclick' => "setLocation('" . $this->getContainerUrl($params) . "')",
        ];

        $html = $buttonBlock->setData($data)->toHtml();
        return $html;
    }

    /**
     * @return \Magento\Framework\Phrase
     */
    private function getLabel()
    {
        return  __('Export GTM Container');
    }

    /**
     * @param array $params
     *
     * @return string
     */
    private function getContainerUrl($params = [])
    {
        return $this->getUrl('googletagmanager/googletagmanager/container', $params);
    }
}
