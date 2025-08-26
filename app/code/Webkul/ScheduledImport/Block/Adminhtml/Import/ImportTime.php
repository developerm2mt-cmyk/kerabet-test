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

declare(strict_types=1);

namespace Webkul\ScheduledImport\Block\Adminhtml\Import;

use Magento\Framework\Registry;

class ImportTime extends \Magento\Backend\Block\Template
{
    /**
     * @var Magento\Framework\Registry $coreRegistry
     */
    private $coreRegistry;

    /**
     * @var Template
     */
    protected $_template = 'import/import_time.phtml';

    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Registry $coreRegistry
    ) {
        $this->coreRegistry = $coreRegistry;
        parent::__construct($context);
    }

    /**
     * get form data
     * @return mixed
     */
    public function getFormData()
    {
        $id = $this->getRequest()->getParam('id');
        if ($id) {
            $importData = $this->coreRegistry->registry('webkul_scheduledimport_import');
            if ($importData) {
                return $importData;
            }
        }

        return false;
    }
}
