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

namespace Webkul\Popup\Api\Data;

/**
 * @api
 */

interface TemplateInterface
{
    /**
     * @var String
     *
     * constant for keys of data array. Identical to tha name of the greater in snake case
     */
    public const ENTITY_ID = 'entity_id';

    /**
     * @var String
     */
    public const NAME = 'name';

    public const STATUS = 'status';

    /**
     * Get Entity Id
     *
     * @return int|null
     */
    public function getEntityId();

    /**
     * Set Entity Id
     *
     * @param int $entityId
     * @return \Webkul\Popup\Api\Data\TemplateInterface
     */
    public function setEntityId($entityId);

    /**
     * Get template name
     *
     * @return string|null
     */
    public function getName();

    /**
     * Set template name
     *
     * @param string $name
     * @return \Webkul\Popup\Api\Data\TemplateInterface
     */
    public function setName($name);

    /**
     * Get Status.
     *
     * @return int|null
     */
    public function getStatus();

    /**
     * Set Status.
     *
     * @param int $status
     *
     * @return \Webkul\Popup\Api\Data\TemplateInterface
     */
    public function setStatus($status);
}
