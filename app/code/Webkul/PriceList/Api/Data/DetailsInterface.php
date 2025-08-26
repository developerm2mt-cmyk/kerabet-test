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

interface DetailsInterface
{

    public const ID = 'id';

    public const PRICELIST_ID = 'pricelist_id';

    public const TYPE = 'type';

    public const USER_ID = 'user_id';

    public const DATE = 'date';

    /**
     * Set Id
     *
     * @param int $id
     * @return Webkul\PriceList\Api\Data\DetailsInterface
     */
    public function setId($id);
    /**
     * Get Id
     *
     * @return int
     */
    public function getId();
    /**
     * Set PricelistId
     *
     * @param int $pricelistId
     * @return Webkul\PriceList\Api\Data\DetailsInterface
     */
    public function setPricelistId($pricelistId);
    /**
     * Get PricelistId
     *
     * @return int
     */
    public function getPricelistId();
    /**
     * Set Type
     *
     * @param int $type
     * @return Webkul\PriceList\Api\Data\DetailsInterface
     */
    public function setType($type);
    /**
     * Get Type
     *
     * @return int
     */
    public function getType();
    /**
     * Set UserId
     *
     * @param int $userId
     * @return Webkul\PriceList\Api\Data\DetailsInterface
     */
    public function setUserId($userId);
    /**
     * Get UserId
     *
     * @return int
     */
    public function getUserId();
    /**
     * Set Date
     *
     * @param string $date
     * @return Webkul\PriceList\Api\Data\DetailsInterface
     */
    public function setDate($date);
    /**
     * Get Date
     *
     * @return string
     */
    public function getDate();
}
