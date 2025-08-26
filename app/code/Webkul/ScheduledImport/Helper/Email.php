<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_ScheduledImport
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Webkul\ScheduledImport\Helper;

class Email extends \Magento\Framework\App\Helper\AbstractHelper
{
    const XML_PATH_EMAIL_DEMO = 'scheduledimport/email/scheduled_import_template';

    /**
     * @var $inlineTranslation
     */
    protected $inlineTranslation;

    /**
     * @var $transportBuilder
     */
    protected $transportBuilder;

    /**
     * @var $template
     */
    protected $template;

    /**
     * @var $storeManager
     */
    protected $storeManager;

    /**
     * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
     */
    protected $scopeConfig;

    /**
     * @param Magento\Framework\App\Helper\Context              $context
     * @param Magento\Framework\Translate\Inline\StateInterface $inlineTranslation
     * @param Magento\Framework\Mail\Template\TransportBuilder  $transportBuilder
     * @param Magento\Store\Model\StoreManagerInterface         $storeManager
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Framework\Translate\Inline\StateInterface $inlineTranslation,
        \Webkul\ScheduledImport\Model\Mail\TransportBuilder $transportBuilder,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
    ) {
        parent::__construct($context);
        $this->inlineTranslation = $inlineTranslation;
        $this->transportBuilder = $transportBuilder;
        $this->storeManager = $storeManager;
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * getReceiverEmail
     * @param string $emailReceiver
     * @param int $storeId
     * @return string
     */
    public function getReceiverEmail($emailReceiver, $storeId)
    {
        return $this->scopeConfig->getValue(
            'trans_email/ident_'.$emailReceiver.'/email',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * getReceiverEmail
     * @param string $emailReceiver
     * @param int $storeId
     * @return string
     */
    public function getReceiverName($emailReceiver, $storeId)
    {
        return $this->scopeConfig->getValue(
            'trans_email/ident_'.$emailReceiver.'/name',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * sendErrorLogEmail
     * @param array $vars
     * @param array $data
     * @return void
     */
    public function sendErrorLogEmail($vars, $data)
    {
        $storeId = $data['storeId'];
        $copyTo = $data['copyTo'];
        $copyMethod = $data['copyMethod'];
        $emailTemplate = $data['emailTemplate'];
        $emailSender = $data['emailSender'];
        $emailReceiver = $data['emailReceiver'];
        $receiverEmail = $this->getReceiverEmail($emailReceiver, $storeId);
        $receiverName = $this->getReceiverName($emailReceiver, $storeId);
        $this->printLog('issue while importing '.json_encode($vars));
        $this->transportBuilder->setTemplateIdentifier(
            $emailTemplate
        )->setTemplateOptions(
            [
                'area' => \Magento\Backend\App\Area\FrontNameResolver::AREA_CODE,
                'store' => $storeId,
            ]
        )->setTemplateVars(
            $vars
        )->setFrom(
            $emailSender
        )->addTo(
            $receiverEmail,
            $receiverName
        );

        if ($copyTo && $copyMethod == 'bcc') {
            foreach ($copyTo as $email) {
                if ($email) {
                    $this->transportBuilder->addBcc($email);
                }
            }
        }

        $transport = $this->transportBuilder->getTransport();
        $transport->sendMessage();

        if ($copyTo && $copyMethod == 'copy') {
            foreach ($copyTo as $email) {
                if ($email) {
                    $this->transportBuilder->setTemplateIdentifier(
                        $emailTemplate
                    )->setTemplateOptions(
                        [
                            'area' => \Magento\Backend\App\Area\FrontNameResolver::AREA_CODE,
                            'store' => $storeId,
                        ]
                    )->setTemplateVars(
                        $vars
                    )->setFrom(
                        $emailSender
                    )->addTo(
                        $email
                    )->getTransport()->sendMessage();
                }
            }
        }
    }
    private function printLog($message)
    {
    // $writer = new \Zend\Log\Writer\Stream(BP . '/var/log/AAQQ.log');
    // $logger = new \Zend\Log\Logger();
    $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/webkul_cron_issue.log');
    $logger = new \Zend_Log();
    $logger->addWriter($writer);
    $logger->info('LoggerData - '.print_r($message, true));
    }
}
