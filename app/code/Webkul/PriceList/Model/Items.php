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


namespace Webkul\PriceList\Model;

use Magento\Framework\DataObject\IdentityInterface as IdentityInterface;
use Webkul\PriceList\Api\Data\ItemsInterface as ItemsInterface;

class Items extends \Magento\Framework\Model\AbstractModel implements IdentityInterface, ItemsInterface
{

    public const NOROUTE_ENTITY_ID = 'no-route';

    public const CACHE_TAG = 'webkul_pricelist_items';

    protected $_cacheTag = 'webkul_pricelist_items';

    protected $_eventPrefix = 'webkul_pricelist_items';

    /**
     * set resource model
     */
    public function _construct()
    {
        $this->_init(\Webkul\PriceList\Model\ResourceModel\Items::class);
    }

    /**
     * Load No-Route Indexer.
     *
     * @return $this
     */
    public function noRouteReasons()
    {
        return $this->load(self::NOROUTE_ENTITY_ID, $this->getIdFieldName());
    }

    /**
     * Get identities.
     *
     * @return []
     */
    public function getIdentities()
    {
        return [self::CACHE_TAG.'_'.$this->getId()];
    }

    /**
     * Set Id
     *
     * @param int $id
     * @return Webkul\PriceList\Model\ItemsInterface
     */
    public function setId($id)
    {
        return $this->setData(self::ID, $id);
    }

    /**
     * Get Id
     *
     * @return int
     */
    public function getId()
    {
        return parent::getData(self::ID);
    }

    /**
     * Set EntityType
     *
     * @param int $entityType
     * @return Webkul\PriceList\Model\ItemsInterface
     */
    public function setEntityType($entityType)
    {
        return $this->setData(self::ENTITY_TYPE, $entityType);
    }

    /**
     * Get EntityType
     *
     * @return int
     */
    public function getEntityType()
    {
        return parent::getData(self::ENTITY_TYPE);
    }

    /**
     * Set ParentId
     *
     * @param int $parentId
     * @return Webkul\PriceList\Model\ItemsInterface
     */
    public function setParentId($parentId)
    {
        return $this->setData(self::PARENT_ID, $parentId);
    }

    /**
     * Get ParentId
     *
     * @return int
     */
    public function getParentId()
    {
        return parent::getData(self::PARENT_ID);
    }

    /**
     * Set EntityValue
     *
     * @param int $entityValue
     * @return Webkul\PriceList\Model\ItemsInterface
     */
    public function setEntityValue($entityValue)
    {
        return $this->setData(self::ENTITY_VALUE, $entityValue);
    }

    /**
     * Get EntityValue
     *
     * @return int
     */
    public function getEntityValue()
    {
        return parent::getData(self::ENTITY_VALUE);
    }
}
