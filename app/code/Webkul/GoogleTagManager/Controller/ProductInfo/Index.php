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
    namespace  Webkul\GoogleTagManager\Controller\ProductInfo;

    use Magento\Customer\Controller\AbstractAccount;
    use Magento\Framework\App\Action\Action;
    use Magento\Framework\App\Action\Context;

class Index extends Action
{
    protected $checkoutSession;
    public function __construct(
        Context $context,
        \Webkul\GoogleTagManager\Helper\Data $helper,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
    ) {
        $this->checkoutSession = $checkoutSession;
        $this->helper = $helper;
        $this->resultJsonFactory = $resultJsonFactory;
        parent::__construct($context);
    }
    public function execute()
    {
        $data = [
            'pixel' => null,
            'gtm' => [
                    'add' => null,
                    'remove' => null
                ]
            ];
        if ($this->helper->getConfigValue('addtocart')) {
            $data['pixel'] = $this->checkoutSession->getPixelAddToCartData();
        }
        if ($this->helper->getEnhancedStatus('addtocart')) {
            $data['gtm']['add'] = $this->checkoutSession->getGTMAddToCartData();
        }
        if ($this->helper->getEnhancedStatus('removefromcart')) {
            $data['gtm']['remove'] = $this->checkoutSession->getGTMRemoveFromCartData();
        }

        $this->helper->unSetAddToCartData();
        $resultJson = $this->resultJsonFactory->create();
        $resultJson->setData($data);
        return $resultJson;
    }
}
