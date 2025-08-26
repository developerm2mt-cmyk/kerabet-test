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

namespace Webkul\Popup\Model;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Magento\Framework\App\RequestInterface;
use Webkul\Popup\Model\ResourceModel\Popup\CollectionFactory as PopupCollectionFactory;

class PopupDataProvider extends AbstractDataProvider
{
    /**
     * @var PopupCollectionFactory
     */
    protected $collectionFactory;
    /**
     * @var String
     */
    protected $_loadedData;
    /**
     * @var RequestInterface
     */
    protected $request;
    
    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param RequestInterface $requestInterface
     * @param PopupCollectionFactory $collectionFactory
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        RequestInterface $requestInterface,
        PopupCollectionFactory $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
        $this->request = $requestInterface;
        $this->collection = $collectionFactory->create();
    }

    /**
     * Get data
     *
     * @return array
     */
    public function getData()
    {
        $id = $this->request->getParam('id');
        if (isset($this->_loadedData)) {
            return $this->_loadedData;
        }
        $items = $this->collection->addFieldToFilter('entity_id', ['eq' => $id])->getData();
        $this->_loadedData = [];

        foreach ($items as $item) {
            $data = $item;
            $data['information']['popup_name'] = $item['popup_name'];
            $data['information']['status'] = $item['status'];
            $data['information']['customer_group'] = $item['customer_group'];
            $data['information']['start_date'] = $item['start_date'];
            $data['information']['end_date'] = $item['end_date'];
            if (!is_array($item['layout_type'])) {
                $item['layout_type'] = explode(',', $item['layout_type']);
            }
            $data['information']['layout_type'] = $item['layout_type'];
            $data['information']['display_device'] = $item['display_device'];
            $data['information']['pages'] = $item['pages'];
            $data['information']['specific_page_url'] =
            isset($item['specific_page_url']) ? $item['specific_page_url'] : '';
            $data['information']['rejex_patter_url'] =
            isset($item['rejex_patter_url']) ? $item['rejex_patter_url'] : '';
            $data['information']['selected_category_url'] =
            isset($item['selected_category_url']) ? $item['selected_category_url'] : '';
            $data['information']['popup_position'] = $item['popup_position'];
            $data['information']['popup_animation_entrence'] = $item['popup_animation_entrence'];
            $data['information']['popup_animation_exit'] = $item['popup_animation_exit'];
            $data['information']['popup_avail'] = $item['popup_avail'];
            $data['information']['per_top_scroll'] = isset($item['per_top_scroll']) ? $item['per_top_scroll'] : '';
            $data['information']['match_class_css'] = isset($item['match_class_css']) ? $item['match_class_css'] : '';
            $data['information']['match_id'] = isset($item['match_id']) ? $item['match_id'] : '';
            $data['information']['frequency'] = $item['frequency'];
            $data['information']['close_popup'] = $item['close_popup'];
            $data['information']['close_popup_esc'] = $item['close_popup_esc'];
            $this->_loadedData[$id] = $data;
        }
        return $this->_loadedData;
    }
}
