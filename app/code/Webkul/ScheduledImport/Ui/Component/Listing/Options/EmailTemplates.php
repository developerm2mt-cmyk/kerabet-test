<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_ScheduledImport
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */

namespace Webkul\ScheduledImport\Ui\Component\Listing\Options;

class EmailTemplates implements \Magento\Framework\Data\OptionSourceInterface
{
    /**
     * @var $templateFactory
     */
    protected $templateFactory;

    /**
     * Constructor
     * @param Magento\Config\Model\Config\Source\Email\TemplateFactory $templateFactory
     */
    public function __construct(
        \Magento\Config\Model\Config\Source\Email\TemplateFactory $templateFactory
    ) {
        $this->templateFactory = $templateFactory;
    }

    /**
     * @inheritDoc
     */
    public function toOptionArray()
    {
        return $this->templateFactory->create()
            ->setPath('scheduledimport_email_scheduled_import_template')
            ->toOptionArray();
    }
}
