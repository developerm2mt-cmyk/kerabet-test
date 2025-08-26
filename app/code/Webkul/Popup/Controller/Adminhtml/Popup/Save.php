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

use \Magento\Backend\App\Action;
use \Magento\Backend\App\Action\Context;
use Webkul\Popup\Model\PopupFactory;
use Webkul\Popup\Model\NewsletterFactory;
use Magento\Framework\Controller\ResultFactory;

class Save extends Action
{
    /**
     * @var Webkul\Popup\Model\PopupFactory
     */
    private $popupFactory;

    /**
     * @var Webkul\Popup\Model\NewsletterFactory
     */
    private $newsletterFactory;

    /**
     * @param Context $context
     * @param PopupFactory $popupFactory
     * @param NewsletterFactory $newsletterFactory
     */
    public function __construct(
        Context $context,
        PopupFactory $popupFactory,
        NewsletterFactory $newsletterFactory
    ) {
        parent::__construct($context);
        $this->popupFactory = $popupFactory;
        $this->newsletterFactory = $newsletterFactory;
    }

    /**
     * Execute
     *
     * @return \Magento\Framework\View\Result\PageFactory
     */
    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        $formData = $data['information'];
        if (!empty($data)) {
            try {
                $popupData = $this->popupFactory->create();

                if (isset($data['entity_id'])) {
                    $popupData = $popupData->load($data['entity_id']);
                    $formData['entity_id'] = $data['entity_id'];
                }
                if ($formData['end_date'] < $formData['start_date']) {
                    $this->messageManager->addError(__('End date should be greater than Start date'));
                    /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                    $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
                    return $resultRedirect->setPath('*/*/edit', ['id' => $formData['entity_id']]);
                }
                if (isset($formData['layout_type']) && is_array($formData['layout_type'])) {
                    $formData['layout_type'] = implode(',', $formData['layout_type']);
                } elseif (isset($formData['layout_type']) && !is_array($formData['layout_type'])) {
                    $formData['layout_type'] = $formData['layout_type'];
                } else {
                    $formData['layout_type'] = '';
                }

                if (!empty($formData['customer_group']) && isset($formData['customer_group'])) {
                    $customer_group = $formData['customer_group'];
                    $formData['customer_group'] = implode(',', $customer_group);
                } else {
                    $this->messageManager->addError(__('Please select at least one customer group.'));
                    /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                    $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
                    return $resultRedirect->setPath('*/*/');
                }
                $popupData->setData($formData);
                $popupData->save();
                $popupId = $popupData->getId();
                if (!empty($data['layout_setting'])) {
                    $layout_info = $data['layout_setting'];
                    $this->templateFn($layout_info, $popupId);
                } else {
                    $layout_info = '';
                    $this->templateFn($layout_info, $popupId);
                }
                $this->messageManager->addSuccess(__('Popup has been successfully saved.'));
                /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addError(__($e->getMessage()));
            }
        }
    }

    /**
     * Template Function
     *
     * @param array $layout
     * @param int $popup_id
     */
    public function templateFn($layout, $popup_id)
    {
        if ($layout == '' || empty($layout)) {
            $newsletter = $this->newsletterFactory->create();
            $newsletterFormData['popup_id'] = $popup_id;
            $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
            if ($newsletterData) {
                $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
            }
            $newsletter->setData($newsletterFormData);
            $newsletter->save();
        } else {
            switch ($layout['layout_template']) {
                case 'newsletter':
                    $newsletterFormData = $layout['newsletter'];
                    $newsletter = $this->newsletterFactory->create();
                    $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
                    if ($newsletterData) {
                        $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
                        $empty_arr = ['','','','','','','','','','','','','','','','','','','','','',''];
                        list($newsletterFormData['offer_close_btn_color'], $newsletterFormData['yesNo_bg_img'],
                        $newsletterFormData['yes_url'], $newsletterFormData['yes_title'],
                        $newsletterFormData['follow_bg_img'], $newsletterFormData['follow_facebook_url'],
                        $newsletterFormData['follow_twitter_url'], $newsletterFormData['follow_instagram_url'],
                        $newsletterFormData['follow_linkedin_url'], $newsletterFormData['follow_youtube_url'],
                        $newsletterFormData['follow_other_title'], $newsletterFormData['follow_other_icon'],
                        $newsletterFormData['follow_other_url'], $newsletterFormData['video_url'],
                        $newsletterFormData['details_video_url'], $newsletterFormData['close_color_status'],
                        $newsletterFormData['close_color'], $newsletterFormData['close_url'],
                        $newsletterFormData['close_title'], $newsletterFormData['cookies_bg_img'],
                        $newsletterFormData['rate_site_like_img'],
                        $newsletterFormData['rate_site_dislike_img']) = $empty_arr;
                    }
                    $newsletterFormData['popup_id'] = $popup_id;
                    $newsletter->setData($newsletterFormData);
                    $newsletter->save();
                    break;
                case 'login_popup':
                    $newsletterFormData = $layout['login_popup'];
                    $newsletter = $this->newsletterFactory->create();
                    $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
                    if ($newsletterData) {
                        $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
                        $empty_arr = ['','','','','','','','','','','','','','','','','','','','','',''];
                        list($newsletterFormData['offer_close_btn_color'], $newsletterFormData['yesNo_bg_img'],
                        $newsletterFormData['yes_url'], $newsletterFormData['yes_title'],
                        $newsletterFormData['follow_bg_img'], $newsletterFormData['follow_facebook_url'],
                        $newsletterFormData['follow_twitter_url'], $newsletterFormData['follow_instagram_url'],
                        $newsletterFormData['follow_linkedin_url'], $newsletterFormData['follow_youtube_url'],
                        $newsletterFormData['follow_other_title'], $newsletterFormData['follow_other_icon'],
                        $newsletterFormData['follow_other_url'], $newsletterFormData['video_url'],
                        $newsletterFormData['details_video_url'], $newsletterFormData['close_color_status'],
                        $newsletterFormData['close_color'], $newsletterFormData['close_url'],
                        $newsletterFormData['close_title'], $newsletterFormData['cookies_bg_img'],
                        $newsletterFormData['rate_site_like_img'],
                        $newsletterFormData['rate_site_dislike_img']) = $empty_arr;
                    }
                    $newsletterFormData['popup_id'] = $popup_id;
                    $newsletter->setData($newsletterFormData);
                    $newsletter->save();
                    break;
                case 'offer_popup':
                    $newsletterFormData = $layout['offer_popup'];
                    $newsletter = $this->newsletterFactory->create();
                    $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
                    if ($newsletterData) {
                        $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
                        $empty_arr = ['','','','','','','','','','','','','','','',
                        '','','','','','','','','','','','',''];
                        list($newsletterFormData['heading'], $newsletterFormData['description'],
                        $newsletterFormData['submit_title'], $newsletterFormData['yesNo_bg_img'],
                        $newsletterFormData['yes_url'], $newsletterFormData['yes_title'],
                        $newsletterFormData['follow_bg_img'], $newsletterFormData['follow_facebook_url'],
                        $newsletterFormData['follow_twitter_url'], $newsletterFormData['follow_instagram_url'],
                        $newsletterFormData['follow_linkedin_url'], $newsletterFormData['follow_youtube_url'],
                        $newsletterFormData['follow_other_title'], $newsletterFormData['follow_other_icon'],
                        $newsletterFormData['follow_other_url'], $newsletterFormData['video_url'],
                        $newsletterFormData['details_video_url'], $newsletterFormData['close_color_status'],
                        $newsletterFormData['close_color'], $newsletterFormData['close_url'],
                        $newsletterFormData['close_title'], $newsletterFormData['cookies_bg_img'],
                        $newsletterFormData['rate_site_like_img'],
                        $newsletterFormData['rate_site_dislike_img'],
                        $newsletterFormData['close_label_status'], $newsletterFormData['close_label_title'],
                        $newsletterFormData['close_status'], $newsletterFormData['element_align']) = $empty_arr;
                    }
                    $newsletterFormData['popup_id'] = $popup_id;
                    $newsletter->setData($newsletterFormData);
                    $newsletter->save();
                    break;
                case 'yesNo_popup':
                    $newsletterFormData = $layout['yesNo_popup'];
                    $newsletter = $this->newsletterFactory->create();
                    $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
                    if ($newsletterData) {
                        $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
                        $empty_arr = ['','','','','','','','','','','','','','','','','','','',''];
                        list($newsletterFormData['submit_title'], $newsletterFormData['offer_close_btn_color'],
                        $newsletterFormData['follow_bg_img'], $newsletterFormData['follow_facebook_url'],
                        $newsletterFormData['follow_twitter_url'], $newsletterFormData['follow_instagram_url'],
                        $newsletterFormData['follow_linkedin_url'], $newsletterFormData['follow_youtube_url'],
                        $newsletterFormData['follow_other_title'], $newsletterFormData['follow_other_icon'],
                        $newsletterFormData['follow_other_url'], $newsletterFormData['video_url'],
                        $newsletterFormData['details_video_url'], $newsletterFormData['close_color_status'],
                        $newsletterFormData['close_color'], $newsletterFormData['close_url'],
                        $newsletterFormData['close_title'], $newsletterFormData['cookies_bg_img'],
                        $newsletterFormData['rate_site_like_img'],
                        $newsletterFormData['rate_site_dislike_img']) = $empty_arr;
                    }
                    $newsletterFormData['popup_id'] = $popup_id;
                    $newsletter->setData($newsletterFormData);
                    $newsletter->save();
                    break;
                case 'follow_popup':
                    $newsletterFormData = $layout['follow_popup'];
                    $newsletter = $this->newsletterFactory->create();
                    $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
                    if ($newsletterData) {
                        $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
                        $empty_arr = ['','','','','','','','','','','','','','','',''];
                        list($newsletterFormData['submit_title'], $newsletterFormData['offer_close_btn_color'],
                        $newsletterFormData['yesNo_bg_img'], $newsletterFormData['yes_url'],
                        $newsletterFormData['yes_title'], $newsletterFormData['video_url'],
                        $newsletterFormData['details_video_url'], $newsletterFormData['close_color_status'],
                        $newsletterFormData['close_color'], $newsletterFormData['close_url'],
                        $newsletterFormData['close_title'], $newsletterFormData['cookies_bg_img'],
                        $newsletterFormData['rate_site_like_img'],
                        $newsletterFormData['rate_site_dislike_img'],
                        $newsletterFormData['close_label_status'],
                        $newsletterFormData['close_label_title']) = $empty_arr;
                    }
                    $newsletterFormData['popup_id'] = $popup_id;
                    $newsletter->setData($newsletterFormData);
                    $newsletter->save();
                    break;
                case 'video_popup':
                    $newsletterFormData = $layout['video_popup'];
                    $newsletter = $this->newsletterFactory->create();
                    $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
                    if ($newsletterData) {
                        $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
                        $empty_arr = ['','','','','','','','','','','','','','','','','','','','','','','',''];
                        list($newsletterFormData['submit_title'], $newsletterFormData['offer_close_btn_color'],
                        $newsletterFormData['yesNo_bg_img'], $newsletterFormData['yes_url'],
                        $newsletterFormData['yes_title'], $newsletterFormData['follow_bg_img'],
                        $newsletterFormData['follow_facebook_url'],
                        $newsletterFormData['follow_twitter_url'],
                        $newsletterFormData['follow_instagram_url'],
                        $newsletterFormData['follow_linkedin_url'],
                        $newsletterFormData['follow_youtube_url'],
                        $newsletterFormData['follow_other_title'],
                        $newsletterFormData['follow_other_icon'],
                        $newsletterFormData['follow_other_url'],
                        $newsletterFormData['details_video_url'],  $newsletterFormData['close_url'],
                        $newsletterFormData['close_title'], $newsletterFormData['cookies_bg_img'],
                        $newsletterFormData['rate_site_like_img'],
                        $newsletterFormData['rate_site_dislike_img'],
                        $newsletterFormData['close_label_status'],
                        $newsletterFormData['close_color_status'],
                        $newsletterFormData['close_label_title'],
                        $newsletterFormData['element_align']) = $empty_arr;
                    }
                    $newsletterFormData['popup_id'] = $popup_id;
                    $newsletter->setData($newsletterFormData);
                    $newsletter->save();
                    break;
                case 'details_video_popup':
                    $newsletterFormData = $layout['details_video_popup'];
                    $newsletter = $this->newsletterFactory->create();
                    $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
                    if ($newsletterData) {
                        $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
                        $empty_arr = ['','','','','','','','','','','','','','','','','','','','','',''];
                        list($newsletterFormData['submit_title'], $newsletterFormData['offer_close_btn_color'],
                        $newsletterFormData['yesNo_bg_img'], $newsletterFormData['yes_url'],
                        $newsletterFormData['yes_title'], $newsletterFormData['follow_bg_img'],
                        $newsletterFormData['follow_facebook_url'],
                        $newsletterFormData['follow_twitter_url'],
                        $newsletterFormData['follow_instagram_url'],
                        $newsletterFormData['follow_linkedin_url'],
                        $newsletterFormData['follow_youtube_url'],
                        $newsletterFormData['follow_other_title'],
                        $newsletterFormData['follow_other_icon'],
                        $newsletterFormData['follow_other_url'],
                        $newsletterFormData['video_url'], $newsletterFormData['cookies_bg_img'],
                        $newsletterFormData['rate_site_like_img'],
                        $newsletterFormData['rate_site_dislike_img'],
                        $newsletterFormData['close_label_status'],
                        $newsletterFormData['close_color_status'],
                        $newsletterFormData['close_label_title'],
                        $newsletterFormData['element_align']) = $empty_arr;
                    }
                    $newsletterFormData['popup_id'] = $popup_id;
                    $newsletter->setData($newsletterFormData);
                    $newsletter->save();
                    break;
                case 'cookies_popup':
                    $newsletterFormData = $layout['cookies_popup'];
                    $newsletter = $this->newsletterFactory->create();
                    $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
                    if ($newsletterData) {
                        $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
                        $empty_arr = ['','','','','','','','','','','','','','','','','','','',''];
                        list($newsletterFormData['submit_title'], $newsletterFormData['offer_close_btn_color'],
                        $newsletterFormData['yesNo_bg_img'], $newsletterFormData['follow_bg_img'],
                        $newsletterFormData['follow_facebook_url'], $newsletterFormData['follow_twitter_url'],
                        $newsletterFormData['follow_instagram_url'],
                        $newsletterFormData['follow_linkedin_url'],
                        $newsletterFormData['follow_youtube_url'],
                        $newsletterFormData['follow_other_title'],
                        $newsletterFormData['follow_other_icon'], $newsletterFormData['follow_other_url'],
                        $newsletterFormData['video_url'], $newsletterFormData['details_video_url'],
                        $newsletterFormData['close_color_status'], $newsletterFormData['close_color'],
                        $newsletterFormData['rate_site_like_img'],
                        $newsletterFormData['rate_site_dislike_img'], $newsletterFormData['close_label_status'],
                        $newsletterFormData['close_label_title']) = $empty_arr;
                    }
                    $newsletterFormData['popup_id'] = $popup_id;
                    $newsletter->setData($newsletterFormData);
                    $newsletter->save();
                    break;
                case 'rate_site_popup':
                    $newsletterFormData = $layout['rate_site_popup'];
                    $newsletter = $this->newsletterFactory->create();
                    $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
                    if ($newsletterData) {
                        $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
                    }
                    $newsletterFormData['popup_id'] = $popup_id;
                    $newsletter->setData($newsletterFormData);
                    $newsletter->save();
                    break;
                case 'rate_products_popup':
                    $newsletterFormData = $layout['rate_products_popup'];
                    $newsletter = $this->newsletterFactory->create();
                    $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
                    if ($newsletterData) {
                        $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
                    }
                    $newsletterFormData['popup_id'] = $popup_id;
                    $newsletter->setData($newsletterFormData);
                    $newsletter->save();
                    break;
                case 'abandonment_cart_popup':
                    $newsletterFormData = $layout['abandonment_cart_popup'];
                    $newsletter = $this->newsletterFactory->create();
                    $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
                    if ($newsletterData) {
                        $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
                    }
                    $newsletterFormData['popup_id'] = $popup_id;
                    $newsletter->setData($newsletterFormData);
                    $newsletter->save();
                    break;
                default:
                    $newsletter = $this->newsletterFactory->create();
                    $newsletterFormData['popup_id'] = $popup_id;
                    $newsletterData = $newsletter->getCollection()->addFieldToFilter('popup_id', $popup_id)->getData();
                    if ($newsletterData) {
                        $newsletterFormData['entity_id'] = $newsletterData[0]['entity_id'];
                    }
                    $newsletter->setData($newsletterFormData);
                    $newsletter->save();
                    break;
            }
        }
    }

    /**
     * Check for is allowed
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Webkul_Popup::add_popup');
    }
}
