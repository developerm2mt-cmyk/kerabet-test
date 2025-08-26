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

namespace Webkul\Popup\Controller\Index;

use Magento\Framework\App\Action\Action;
use Webkul\Popup\Model\PopupReportFactory;
use Magento\Framework\App\ResourceConnection;

class EndPopupStatus extends Action
{
    /**
     * @param \Magento\Framework\App\Action\Context $context
     * @param PopupReportFactory $dataCollection
     * @param \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
     * @param ResourceConnection $resourceConnection
     */
    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        PopupReportFactory $dataCollection,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        ResourceConnection $resourceConnection
    ) {
        parent::__construct($context);
        $this->_dataCollection = $dataCollection;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->resourceConnection = $resourceConnection;
    }

    /**
     * Execute
     *
     * @return \Magento\Framework\View\Result\PageFactory
     */
    public function execute()
    {
        $response = [
            'error' => false,
            'message' => ''
        ];
        try {
            $paramData = $this->getRequest()->getParams();
            $customerData['popup_id'] = $paramData['popup_id'];
            if (array_key_exists('closeTimer', $paramData)) {
                $this->_averageTime($paramData['closeTimer'], $paramData['popup_id'], $response);
                $result = $this->resultJsonFactory->create();
                return $result->setData($response);
            }
            if (array_key_exists('count', $paramData)) {
                $this->_views($paramData['count'], $paramData['popup_id'], $response);
                $result = $this->resultJsonFactory->create();
                return $result->setData($response);
            }
            if (array_key_exists('click', $paramData)) {
                $this->_clicks($paramData['click'], $paramData['popup_id'], $response);
                $result = $this->resultJsonFactory->create();
                return $result->setData($response);
            }
        } catch (\Exception $e) {
            $response = [
                'error' => true,
                'message' => $e->getMessage()
            ];
            $result = $this->resultJsonFactory->create();
            return $result->setData($response);
        }
    }

    /**
     * Average Time
     *
     * @param string $time
     * @param int $popup_id
     * @param object $response
     */
    public function _averageTime($time, $popup_id, $response)
    {
        $popupCollection = $this->_dataCollection->create();
        
        $query_date = date('Y-m-d h:i:s');
        // Starting day of the month.
        $fromDate =  date('Y-m-01', strtotime($query_date));
        // Last day of the month.
        $toDate = date('Y-m-t', strtotime($query_date));

        $popupResult = $popupCollection->getCollection()
        ->addFieldToFilter('created_at', [
            'from' => $fromDate,
            'to' => $toDate,
            'date' => true])->getData();

        $customerData['average_popup_view_duration'] = $time;
        $popupData = $popupCollection->getCollection()
        ->addFieldToFilter('popup_id', $popup_id)
        ->getLastItem()->getData();
        
        if (count($popupResult) > 0 && $popupData) {
            $customerData['entity_id'] = $popupData['entity_id'];
            $customerData['average_popup_view_duration'] = $this
            ->sumTime($popupData['average_popup_view_duration'], $time);
        }
        $customerData['popup_id'] = $popup_id;
        $popupCollection->setData($customerData);
        $popupCollection->save();
        
        $result = $this->resultJsonFactory->create();
        return $result->setData($response);
    }

    /**
     * Sum Time
     *
     * @param string $time1
     * @param string $time2
     */
    public function sumTime($time1, $time2)
    {
        $times = [$time1, $time2];
        $seconds = 0;
        foreach ($times as $time) {
            list($hour,$minute,$second) = explode(':', $time);
            $seconds += $hour*3600;
            $seconds += $minute*60;
            $seconds += $second;
        }
        $hours = floor($seconds/3600);
        $seconds -= $hours*3600;
        $minutes  = floor($seconds/60);
        $seconds -= $minutes*60;
        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }

    /**
     * Views
     *
     * @param int $views
     * @param int $popup_id
     * @param object $response
     */
    public function _views($views, $popup_id, $response)
    {
        $popupCollection = $this->_dataCollection->create();

        $query_date = date('Y-m-d h:i:s');
        // Starting day of the month.
        $fromDate =  date('Y-m-01', strtotime($query_date));
        // Last day of the month.
        $toDate = date('Y-m-t', strtotime($query_date));

        $popupResult = $popupCollection->getCollection()
        ->addFieldToFilter('created_at', [
            'from' => $fromDate,
            'to' => $toDate,
            'date' => true,
            'popup_id' => $popup_id])->getData();
        
        $customerData['views'] = $views;
        $popupData = $popupCollection
        ->getCollection()
        ->addFieldToFilter('popup_id', $popup_id)
        ->getLastItem()->getData();
        if (count($popupResult) > 0 && $popupData) {
            if (empty($popupData['average_popup_view_duration'])) {
                $customerData['average_popup_view_duration'] = '00:00:00';
            }
            $customerData['entity_id'] = $popupData['entity_id'];
            $customerData['views'] = $popupData['views'] + 1;
        }
        $customerData['popup_id'] = $popup_id;
        $popupCollection->setData($customerData);
        $popupCollection->save();

        $result = $this->resultJsonFactory->create();
        return $result->setData($response);
    }

    /**
     * Clicks
     *
     * @param int $clicks
     * @param int $popup_id
     * @param object $response
     */
    public function _clicks($clicks, $popup_id, $response)
    {
        $popupCollection = $this->_dataCollection->create();

        $query_date = date('Y-m-d h:i:s');
        // Starting day of the month.
        $fromDate =  date('Y-m-01', strtotime($query_date));
        // Last day of the month.
        $toDate = date('Y-m-t', strtotime($query_date));

        $popupResult = $popupCollection->getCollection()
        ->addFieldToFilter('created_at', [
            'from' => $fromDate,
            'to' => $toDate,
            'date' => true,
            'popup_id' => $popup_id])->getData();
        
        $customerData['clicks'] = $clicks;
        $popupData = $popupCollection
        ->getCollection()
        ->addFieldToFilter('popup_id', $popup_id)
        ->getLastItem()->getData();
        if (count($popupResult) > 0 && $popupData) {
            $customerData['entity_id'] = $popupData['entity_id'];
            $customerData['clicks'] = $popupData['clicks'] + 1;
        }
        $customerData['popup_id'] = $popup_id;
        $popupCollection->setData($customerData);
        $popupCollection->save();

        $result = $this->resultJsonFactory->create();
        return $result->setData($response);
    }
}
