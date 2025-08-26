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
namespace Webkul\ImportPos\Helper;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Translate\Inline\StateInterface $inlineTranslation,
        \Magento\Framework\Mail\Template\TransportBuilder $transportBuilder
    ) {
        $this->_storeManager = $storeManager;
        $this->_inlineTranslation = $inlineTranslation;
        $this->_transportBuilder = $transportBuilder;
        parent::__construct($context);
    }

    /**
     * function to get Config Data.
     * @return string
     */
    public function getConfig($field)
    {
        if ($field) {
            return $this->scopeConfig
                ->getValue(
                    $field,
                    \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
                    $this->getStoreId()
                );
        }
    }

    /**
     * function to get Store Id.
     * @return int
     */
    public function getStoreId()
    {
        return $this->_storeManager->getStore()->getId();
    }

    /**
     * function to get Store Id.
     * @return int
     */
    public function getWebsiteId()
    {
        return $this->_storeManager->getStore()->getWebsiteId();
    }

    public function sendIncorrectCustomerEmail($email)
    {
        if (empty($email)) {
            return;
        }

        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE;
        // $email_template = 'customer_invalid_email_template';
        $email_template = $this->getConfig('pos/email/login_failed_email');

        $senderName = $this->scopeConfig->getValue('trans_email/ident_support/name', $storeScope);
        $senderEmail = $this->scopeConfig->getValue('trans_email/ident_support/email', $storeScope);

        $templateVars = [];
        $templateOptions = [
            'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
            'store' => $this->getStoreId()
        ];

        $from = ['email' => $senderEmail, 'name' => $senderName];
        $to = ['email' => $email, 'name' => ''];
        $this->_inlineTranslation->suspend();
        $transport = $this->_transportBuilder
            ->setTemplateIdentifier($email_template)
            ->setTemplateOptions($templateOptions)
            ->setTemplateVars($templateVars)
            ->setFrom($from)
            ->addTo($to['email'])
            ->getTransport();
        $transport->sendMessage();
        $this->_inlineTranslation->resume();
    }
}
