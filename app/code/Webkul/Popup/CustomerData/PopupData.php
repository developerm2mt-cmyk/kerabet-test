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
namespace Webkul\Popup\CustomerData;

use Magento\Customer\CustomerData\SectionSourceInterface;

class PopupData implements SectionSourceInterface
{
    /**
     * @param \Webkul\Popup\Helper\Data $helper
     */
    public function __construct(
        \Webkul\Popup\Helper\Data $helper
    ) {
        $this->helper = $helper;
    }

    /**
     * @inheritdoc
     */
    public function getSectionData()
    {
        $popupData = $this->helper->getTemplateData();
        return $popupData;
    }
}
