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

namespace Webkul\Popup\Controller\Savepopup;

use Magento\Framework\App\Action\Action;
use Webkul\Popup\Model\PopupDataListFactory;

class Index extends Action
{
    /**
     * @var Webkul\Popup\Model\PopupDataListFactory
     */
    protected $popupDataList;

    /**
     * @var \Magento\Framework\Json\Helper\Data
     */
    protected $jsonHelper;

    /**
     * @param \Magento\Framework\App\Action\Context $context
     * @param PopupDataListFactory $popupDataListFactory
     * @param \Magento\Framework\Json\Helper\Data $jsonHelper
     */
    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        PopupDataListFactory $popupDataListFactory,
        \Magento\Framework\Json\Helper\Data $jsonHelper
    ) {
        parent::__construct($context);
        $this->popupDataListFactory = $popupDataListFactory;
        $this->jsonHelper = $jsonHelper;
    }
    
    /**
     * Execute
     *
     * @return \Magento\Framework\View\Result\PageFactory
     */
    public function execute()
    {
        $result = [
            'error' => false,
            'message' => ''
        ];
        try {
            $popupDataList = $this->popupDataListFactory->create();
            $data = $this->getRequest()->getPostValue();
            $popupData['popup_data'] = json_encode($data, JSON_FORCE_OBJECT);
            $popupData['popup_form_name'] = ucfirst(str_replace('_', ' ', $data['popup_name']));
            $popupDataList->setData($popupData);
            $popupDataList->save();
            return $this->jsonResponse($result);
        } catch (\Exception $e) {
            $result = [
                'error' => true,
                'message' => $e->getMessage()
            ];
            return $this->jsonResponse($result);
        }
    }

    /**
     * Create json response
     *
     * @param string $response
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function jsonResponse($response = '')
    {
        return $this->getResponse()->representJson(
            $this->jsonHelper->jsonEncode($response)
        );
    }
}
