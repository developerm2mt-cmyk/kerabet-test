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

interface PriceListInterface
{

    public const ID = 'id';

    public const TITLE = 'title';

    public const PRIORITY = 'priority';

    public const STATUS = 'status';

    public const CALCULATION_TYPE = 'calculation_type';

    public const PRICE_TYPE = 'price_type';

    public const APPLY_ON = 'apply_on';

    public const RULE_TYPE = 'rule_type';

    public const IS_COMBINATION = 'is_combination';

    public const AMOUNT = 'amount';

    public const TOTAL = 'total';

    public const QTY = 'qty';

    public const DATE = 'date';

    /**
     * Set Id
     *
     * @param int $id
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setId($id);
    /**
     * Get Id
     *
     * @return int
     */
    public function getId();
    /**
     * Set Title
     *
     * @param string $title
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setTitle($title);
    /**
     * Get Title
     *
     * @return string
     */
    public function getTitle();
    /**
     * Set Priority
     *
     * @param int $priority
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setPriority($priority);
    /**
     * Get Priority
     *
     * @return int
     */
    public function getPriority();
    /**
     * Set Status
     *
     * @param int $status
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setStatus($status);
    /**
     * Get Status
     *
     * @return int
     */
    public function getStatus();
    /**
     * Set CalculationType
     *
     * @param int $calculationType
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setCalculationType($calculationType);
    /**
     * Get CalculationType
     *
     * @return int
     */
    public function getCalculationType();
    /**
     * Set PriceType
     *
     * @param int $priceType
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setPriceType($priceType);
    /**
     * Get PriceType
     *
     * @return int
     */
    public function getPriceType();
    /**
     * Set ApplyOn
     *
     * @param int $applyOn
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setApplyOn($applyOn);
    /**
     * Get ApplyOn
     *
     * @return int
     */
    public function getApplyOn();
    /**
     * Set RuleType
     *
     * @param int $ruleType
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setRuleType($ruleType);
    /**
     * Get RuleType
     *
     * @return int
     */
    public function getRuleType();
    /**
     * Set IsCombination
     *
     * @param int $isCombination
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setIsCombination($isCombination);
    /**
     * Get IsCombination
     *
     * @return int
     */
    public function getIsCombination();
    /**
     * Set Amount
     *
     * @param float $amount
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setAmount($amount);
    /**
     * Get Amount
     *
     * @return float
     */
    public function getAmount();
    /**
     * Set Total
     *
     * @param float $total
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setTotal($total);
    /**
     * Get Total
     *
     * @return float
     */
    public function getTotal();
    /**
     * Set Qty
     *
     * @param int $qty
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setQty($qty);
    /**
     * Get Qty
     *
     * @return int
     */
    public function getQty();
    /**
     * Set Date
     *
     * @param string $date
     * @return Webkul\PriceList\Api\Data\PriceListInterface
     */
    public function setDate($date);
    /**
     * Get Date
     *
     * @return string
     */
    public function getDate();
}
