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
use Webkul\PriceList\Api\Data\PriceListInterface as PriceListInterface;

class PriceList extends \Magento\Framework\Model\AbstractModel implements IdentityInterface, PriceListInterface
{

    public const NOROUTE_ENTITY_ID = 'no-route';

    public const CACHE_TAG = 'webkul_pricelist_pricelist';

    protected $_cacheTag = 'webkul_pricelist_pricelist';

    protected $_eventPrefix = 'webkul_pricelist_pricelist';

    /**
     * set resource model
     */
    public function _construct()
    {
        $this->_init(\Webkul\PriceList\Model\ResourceModel\PriceList::class);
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
     * @return Webkul\PriceList\Model\PriceListInterface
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
     * Set Title
     *
     * @param string $title
     * @return Webkul\PriceList\Model\PriceListInterface
     */
    public function setTitle($title)
    {
        return $this->setData(self::TITLE, $title);
    }

    /**
     * Get Title
     *
     * @return string
     */
    public function getTitle()
    {
        return parent::getData(self::TITLE);
    }

    /**
     * Set Priority
     *
     * @param int $priority
     * @return Webkul\PriceList\Model\PriceListInterface
     */
    public function setPriority($priority)
    {
        return $this->setData(self::PRIORITY, $priority);
    }

    /**
     * Get Priority
     *
     * @return int
     */
    public function getPriority()
    {
        return parent::getData(self::PRIORITY);
    }

    /**
     * Set Status
     *
     * @param int $status
     * @return Webkul\PriceList\Model\PriceListInterface
     */
    public function setStatus($status)
    {
        return $this->setData(self::STATUS, $status);
    }

    /**
     * Get Status
     *
     * @return int
     */
    public function getStatus()
    {
        return parent::getData(self::STATUS);
    }

    /**
     * Set CalculationType
     *
     * @param int $calculationType
     * @return Webkul\PriceList\Model\PriceListInterface
     */
    public function setCalculationType($calculationType)
    {
        return $this->setData(self::CALCULATION_TYPE, $calculationType);
    }

    /**
     * Get CalculationType
     *
     * @return int
     */
    public function getCalculationType()
    {
        return parent::getData(self::CALCULATION_TYPE);
    }

    /**
     * Set PriceType
     *
     * @param int $priceType
     * @return Webkul\PriceList\Model\PriceListInterface
     */
    public function setPriceType($priceType)
    {
        return $this->setData(self::PRICE_TYPE, $priceType);
    }

    /**
     * Get PriceType
     *
     * @return int
     */
    public function getPriceType()
    {
        return parent::getData(self::PRICE_TYPE);
    }

    /**
     * Set ApplyOn
     *
     * @param int $applyOn
     * @return Webkul\PriceList\Model\PriceListInterface
     */
    public function setApplyOn($applyOn)
    {
        return $this->setData(self::APPLY_ON, $applyOn);
    }

    /**
     * Get ApplyOn
     *
     * @return int
     */
    public function getApplyOn()
    {
        return parent::getData(self::APPLY_ON);
    }

    /**
     * Set RuleType
     *
     * @param int $ruleType
     * @return Webkul\PriceList\Model\PriceListInterface
     */
    public function setRuleType($ruleType)
    {
        return $this->setData(self::RULE_TYPE, $ruleType);
    }

    /**
     * Get RuleType
     *
     * @return int
     */
    public function getRuleType()
    {
        return parent::getData(self::RULE_TYPE);
    }

    /**
     * Set IsCombination
     *
     * @param int $isCombination
     * @return Webkul\PriceList\Model\PriceListInterface
     */
    public function setIsCombination($isCombination)
    {
        return $this->setData(self::IS_COMBINATION, $isCombination);
    }

    /**
     * Get IsCombination
     *
     * @return int
     */
    public function getIsCombination()
    {
        return parent::getData(self::IS_COMBINATION);
    }

    /**
     * Set Amount
     *
     * @param float $amount
     * @return Webkul\PriceList\Model\PriceListInterface
     */
    public function setAmount($amount)
    {
        return $this->setData(self::AMOUNT, $amount);
    }

    /**
     * Get Amount
     *
     * @return float
     */
    public function getAmount()
    {
        return parent::getData(self::AMOUNT);
    }

    /**
     * Set Total
     *
     * @param float $total
     * @return Webkul\PriceList\Model\PriceListInterface
     */
    public function setTotal($total)
    {
        return $this->setData(self::TOTAL, $total);
    }

    /**
     * Get Total
     *
     * @return float
     */
    public function getTotal()
    {
        return parent::getData(self::TOTAL);
    }

    /**
     * Set Qty
     *
     * @param int $qty
     * @return Webkul\PriceList\Model\PriceListInterface
     */
    public function setQty($qty)
    {
        return $this->setData(self::QTY, $qty);
    }

    /**
     * Get Qty
     *
     * @return int
     */
    public function getQty()
    {
        return parent::getData(self::QTY);
    }

    /**
     * Set Date
     *
     * @param string $date
     * @return Webkul\PriceList\Model\PriceListInterface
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
