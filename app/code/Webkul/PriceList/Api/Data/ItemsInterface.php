<?php
/**
 * Webkul Software.
 *
 * @category Webkul
 * @package Webkul_PriceList
 * @author Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license https://store.webkul.com/license.html
 */


namespace Webkul\PriceList\Api\Data;

interface ItemsInterface
{

    public const ID = 'id';

    public const ENTITY_TYPE = 'entity_type';

    public const PARENT_ID = 'parent_id';

    public const ENTITY_VALUE = 'entity_value';

    /**
     * Set Id
     *
     * @param int $id
     * @return Webkul\PriceList\Api\Data\ItemsInterface
     */
    public function setId($id);
    /**
     * Get Id
     *
     * @return int
     */
    public function getId();
    /**
     * Set EntityType
     *
     * @param int $entityType
     * @return Webkul\PriceList\Api\Data\ItemsInterface
     */
    public function setEntityType($entityType);
    /**
     * Get EntityType
     *
     * @return int
     */
    public function getEntityType();
    /**
     * Set ParentId
     *
     * @param int $parentId
     * @return Webkul\PriceList\Api\Data\ItemsInterface
     */
    public function setParentId($parentId);
    /**
     * Get ParentId
     *
     * @return int
     */
    public function getParentId();
    /**
     * Set EntityValue
     *
     * @param int $entityValue
     * @return Webkul\PriceList\Api\Data\ItemsInterface
     */
    public function setEntityValue($entityValue);
    /**
     * Get EntityValue
     *
     * @return int
     */
    public function getEntityValue();
}
