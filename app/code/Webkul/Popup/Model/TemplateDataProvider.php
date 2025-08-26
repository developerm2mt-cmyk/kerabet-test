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
use Webkul\Popup\Model\ResourceModel\Template\CollectionFactory as TemplateCollectionFactory;

class TemplateDataProvider extends AbstractDataProvider
{
    /**
     * @var TemplateCollectionFactory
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
     * @param TemplateCollectionFactory $collectionFactory
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        RequestInterface $requestInterface,
        TemplateCollectionFactory $collectionFactory,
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

        foreach ($items as $template) {
            $this->_loadedData[$id] = $template;
        }
        return $this->_loadedData;
    }
}
