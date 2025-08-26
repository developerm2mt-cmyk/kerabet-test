<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_StoreOptimization
 * @author    Webkul Software Private Limited
 * @copyright Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */

namespace Webkul\StoreOptimization\Model\Config\Source;

/**
 * Option to choose compression type
 */
class EncodingType
{

    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $manager;
    
    /**
     * Construct.
     *
     * @param \Magento\Framework\Module\Manager $manager
     */
    public function __construct(
        \Magento\Framework\Module\Manager $manager
    ) {
        $this->manager = $manager;
    }

    /**
     * Options getter.
     *
     * @return array
     */
    public function toOptionArray()
    {
        $data = [
            ['value' => 'auto', 'label' => __('Auto')],
            ['value' => 'lossy', 'label' => __('Lossy Compression')],
            ['value' => 'lossless', 'label' => __('Lossless Compression')]
        ];
        return $data;
    }
}
