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

use Webkul\ScheduledImport\Api\ScheduledImportCodesInterface;

class EmailMethods implements \Magento\Framework\Data\OptionSourceInterface
{
    /**
     * @var $emailMethod
     */
    protected $emailMethod;

    /**
     * Constructor
     * @param Magento\Config\Model\Config\Source\Email\Method $emailMethod
     */
    public function __construct(
        \Magento\Config\Model\Config\Source\Email\Method $emailMethod
    ) {
        $this->emailMethod = $emailMethod;
    }

    /**
     * @inheritDoc
     */
    public function toOptionArray()
    {
        return $this->emailMethod->toOptionArray();
    }
}
