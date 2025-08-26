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

class EmailStore implements \Magento\Framework\Data\OptionSourceInterface
{
    /**
     * @var $emailIdentity
     */
    protected $emailIdentity;

    /**
     * Constructor
     * @param Magento\Config\Model\Config\Source\Email\Identity $emailIdentity
     */
    public function __construct(
        \Magento\Config\Model\Config\Source\Email\Identity $emailIdentity
    ) {
        $this->emailIdentity = $emailIdentity;
    }

    /**
     * @inheritDoc
     */
    public function toOptionArray()
    {
        return $this->emailIdentity->toOptionArray();
    }
}
