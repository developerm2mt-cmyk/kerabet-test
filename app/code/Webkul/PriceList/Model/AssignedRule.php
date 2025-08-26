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

use Webkul\PriceList\Api\Data\AssignedRuleInterface as AssignedRuleInterface;
use Magento\Framework\DataObject\IdentityInterface as IdentityInterface;

class AssignedRule extends \Magento\Framework\Model\AbstractModel implements IdentityInterface, AssignedRuleInterface
{

    public const NOROUTE_ENTITY_ID = 'no-route';

    public const CACHE_TAG = 'webkul_pricelist_assignedrule';

    protected $_cacheTag = 'webkul_pricelist_assignedrule';

    protected $_eventPrefix = 'webkul_pricelist_assignedrule';

    /**
     * set resource model
     */
    public function _construct()
    {
        $this->_init(\Webkul\PriceList\Model\ResourceModel\AssignedRule::class);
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
     * @return Webkul\PriceList\Model\AssignedRuleInterface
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
     * @return Webkul\PriceList\Model\AssignedRuleInterface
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
     * Set RuleId
     *
     * @param int $ruleId
     * @return Webkul\PriceList\Model\AssignedRuleInterface
     */
    public function setRuleId($ruleId)
    {
        return $this->setData(self::RULE_ID, $ruleId);
    }

    /**
     * Get RuleId
     *
     * @return int
     */
    public function getRuleId()
    {
        return parent::getData(self::RULE_ID);
    }

    /**
     * Set Date
     *
     * @param string $date
     * @return Webkul\PriceList\Model\AssignedRuleInterface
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
