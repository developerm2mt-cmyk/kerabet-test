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

namespace Webkul\Popup\Ui\Component\Listing\Columns;

use Magento\Ui\Component\Listing\Columns\Column;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Framework\UrlInterface;

class TemplateActions extends Column
{
    /**
     * @var constant
     *
     * Template Edit Url
     */
    public const EDIT_URL = 'popup/template/edit';

    /**
     * @var constant
     *
     * Template Delete Url
     */
    public const DELETE_URL = 'popup/template/delete';

    /**
     * @var UrlInterface
     */
    protected $urlBuilder;

    /**
     * @param ContextInterface $context
     * @param UiComponentFactory $uiComponentFactory
     * @param UrlInterface $urlBuilder
     * @param string $editUrl
     * @param string $deleteUrl
     * @param array $components
     * @param array $data
     */

    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        UrlInterface $urlBuilder,
        $editUrl = self::EDIT_URL,
        $deleteUrl = self::DELETE_URL,
        array $components = [],
        array $data = []
    ) {
        $this->urlBuilder = $urlBuilder;
        $this->editUrl = $editUrl;
        $this->deleteUrl = $deleteUrl;
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    /**
     * Prepare DataSource
     *
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            $storeId = $this->context->getFilterParam('store_id');
            foreach ($dataSource['data']['items'] as &$item) {
                $item[$this->getData('name')]['edit'] = [
                    'href' => $this->urlBuilder->getUrl(
                        $this->editUrl,
                        ['id' => $item['entity_id'], 'store' => $storeId]
                    ),
                    'target' => '_blank',
                    'label' => __('Edit'),
                    'hidden' => false
                ];
                $item[$this->getData('name')]['delete']   = [
                    'href'  => $this->urlBuilder->getUrl(
                        $this->deleteUrl,
                        ['id' => $item['entity_id'], 'store' => $storeId]
                    ),
                    'target' => '_blank',
                    'label' => __('Delete')
                ];
            }
        }
        return $dataSource;
    }
}
