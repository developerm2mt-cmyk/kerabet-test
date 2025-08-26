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

use Webkul\PriceList\Api\Data\DetailsInterface as DetailsInterface;
use Magento\Framework\DataObject\IdentityInterface as IdentityInterface;

class Details extends \Magento\Framework\Model\AbstractModel implements IdentityInterface, DetailsInterface
{

    public const NOROUTE_ENTITY_ID = 'no-route';

    public const CACHE_TAG = 'webkul_pricelist_details';

    protected $_cacheTag = 'webkul_pricelist_details';

    protected $_eventPrefix = 'webkul_pricelist_details';

    /**
     * set resource model
     */
    public function _construct()
    {
        $this->_init(\Webkul\PriceList\Model\ResourceModel\Details::class);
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
     * @return Webkul\PriceList\Model\DetailsInterface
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
     * Set PricelistId
     *
     * @param int $pricelistId
     * @return Webkul\PriceList\Model\DetailsInterface
     */
    public function setPricelistId($pricelistId)
    {
        return $this->setData(self::PRICELIST_ID, $pricelistId);
    }

    /**
     * Get PricelistId
     *
     * @return int
     */
    public function getPricelistId()
    {
        return parent::getData(self::PRICELIST_ID);
    }

    /**
     * Set Type
     *
     * @param int $type
     * @return Webkul\PriceList\Model\DetailsInterface
     */
    public function setType($type)
    {
        return $this->setData(self::TYPE, $type);
    }

    /**
     * Get Type
     *
     * @return int
     */
    public function getType()
    {
        return parent::getData(self::TYPE);
    }

    /**
     * Set UserId
     *
     * @param int $userId
     * @return Webkul\PriceList\Model\DetailsInterface
     */
    public function setUserId($userId)
    {
        return $this->setData(self::USER_ID, $userId);
    }

    /**
     * Get UserId
     *
     * @return int
     */
    public function getUserId()
    {
        return parent::getData(self::USER_ID);
    }

    /**
     * Set Date
     *
     * @param string $date
     * @return Webkul\PriceList\Model\DetailsInterface
     */
    public function setDate($date)
    {
        return $this->setData(self::DATE, $date);
    }

    /**
     * Get Date
     *
     * @return string
     */
    public function getDate()
    {
        return parent::getData(self::DATE);
    }
}
