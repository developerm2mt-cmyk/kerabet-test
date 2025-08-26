<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_GoogleTagManager
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */

namespace Webkul\GoogleTagManager\Model\Config\Source;

/**
 * Used in creating options for getting product type value.
 */
class Impressions
{
    /**
     * @var \Magento\Catalog\Model\ProductTypes\ConfigInterface
     */
    protected $_config;

    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $manager;
    /**
     * Construct.
     *
     * @param \Magento\Catalog\Model\ProductTypes\ConfigInterface $config
     */
    public function __construct(
        \Magento\Framework\Module\Manager $manager,
        \Magento\Catalog\Model\ProductTypes\ConfigInterface $config
    ) {
        $this->manager = $manager;
        $this->_config = $config;
    }
    /**
     * Options getter.
     *
     * @return array
     */
    public function toOptionArray()
    {
        $data = [
            ['value' => 'category', 'label' => __('Category')],
            ['value' => 'wishlist', 'label' => __('Wishlist')],
            ['value' => 'compare', 'label' => __('Compare')],
            ['value' => 'search', 'label' => __('Search')],
            ['value' => 'advancesearch', 'label' => __('Advance Search')],
            ['value' => 'related', 'label' => __('Related Products')],
            ['value' => 'upsell', 'label' => __('Upsell Products')],
            // ['value' => 'crosssell', 'label' => __('Crossell Products')]
        ];
        return $data;
    }
}
