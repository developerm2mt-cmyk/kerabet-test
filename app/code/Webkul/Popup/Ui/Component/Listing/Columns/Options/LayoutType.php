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

namespace Webkul\Popup\Ui\Component\Listing\Columns\Options;

use Magento\Backend\App\Action;
use Magento\Framework\Data\OptionSourceInterface;
use Webkul\Popup\Model\ResourceModel\Template\CollectionFactory;

class LayoutType extends Action implements OptionSourceInterface
{
    /**
     * @var \Webkul\Popup\Model\ResourceModel\Template\CollectionFactory
     */
    protected $templateFactory;

    /**
     * @param Action\Context $context
     * @param CollectionFactory $templateFactory
     */
    public function __construct(
        Action\Context $context,
        CollectionFactory $templateFactory
    ) {
        parent::__construct($context);
        $this->templateFactory = $templateFactory;
    }
    /**
     * Get layout types function
     */
    public function toOptionArray()
    {
        $collection = $this->templateFactory->create()->getData();
        $options = [];
        foreach ($collection as $tmpl) {
            if ($tmpl['status']==1) {
                $options[] = [
                    'label' => $tmpl['template_name'],
                    'value' => $tmpl['entity_id']
                ];
            }
        }
        
        return $options;
    }

    /**
     * Execute
     */
    public function execute()
    {
        return $this->toOptionArray();
    }
}
