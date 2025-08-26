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

/**
 * AssignedRule Interface
 * use rule assigned store data
 */
interface AssignedRuleInterface
{

    public const ID = 'id';

    public const PRICELIST_ID = 'pricelist_id';

    public const RULE_ID = 'rule_id';

    public const DATE = 'date';

    /**
     * Set Id
     *
     * @param int $id
     * @return Webkul\PriceList\Api\Data\AssignedRuleInterface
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
     * @return Webkul\PriceList\Api\Data\AssignedRuleInterface
     */
    public function setPricelistId($pricelistId);
    /**
     * Get PricelistId
     *
     * @return int
     */
    public function getPricelistId();
    /**
     * Set RuleId
     *
     * @param int $ruleId
     * @return Webkul\PriceList\Api\Data\AssignedRuleInterface
     */
    public function setRuleId($ruleId);
    /**
     * Get RuleId
     *
     * @return int
     */
    public function getRuleId();
    /**
     * Set Date
     *
     * @param string $date
     * @return Webkul\PriceList\Api\Data\AssignedRuleInterface
     */
    public function setDate($date);
    /**
     * Get Date
     *
     * @return string
     */
    public function getDate();
}
