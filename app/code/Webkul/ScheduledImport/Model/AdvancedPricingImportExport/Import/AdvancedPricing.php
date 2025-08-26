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
namespace Webkul\ScheduledImport\Model\AdvancedPricingImportExport\Import;

/**
 * Overrided as per Magento 2.4.3
 */
class AdvancedPricing extends \Magento\AdvancedPricingImportExport\Model\Import\AdvancedPricing
{
    /**
     * Save and replace advanced prices
     *
     * @return $this
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     * @throws \Exception
     */
    protected function saveAndReplaceAdvancedPrices()
    {
        $behavior = $this->getBehavior();
        if (\Magento\ImportExport\Model\Import::BEHAVIOR_REPLACE == $behavior) {
            $this->_cachedSkuToDelete = null;
        }
        $listSku = [];
        $skuDeleted = [];
        while ($bunch = $this->_dataSourceModel->getNextBunch()) {
            $tierPrices = [];
            $skuToDelete = [];
            foreach ($bunch as $rowNum => $rowData) {
                if (!$this->validateRow($rowData, $rowNum)) {
                    $this->addRowError(ValidatorInterface::ERROR_SKU_IS_EMPTY, $rowNum);
                    continue;
                }
                if ($this->getErrorAggregator()->hasToBeTerminated()) {
                    $this->getErrorAggregator()->addRowToSkip($rowNum);
                    continue;
                }

                $rowSku = $rowData[self::COL_SKU];
                $listSku[] = $rowSku;
                $skuToDelete[] = $rowSku;
                if (!empty($rowData[self::COL_TIER_PRICE_WEBSITE])) {
                    $tierPrices[$rowSku][] = [
                        'all_groups' => $rowData[self::COL_TIER_PRICE_CUSTOMER_GROUP] == self::VALUE_ALL_GROUPS,
                        'customer_group_id' => $this->getCustomerGroupId(
                            $rowData[self::COL_TIER_PRICE_CUSTOMER_GROUP]
                        ),
                        'qty' => $rowData[self::COL_TIER_PRICE_QTY],
                        'value' => $rowData[self::COL_TIER_PRICE_TYPE] === self::TIER_PRICE_TYPE_FIXED
                            ? $rowData[self::COL_TIER_PRICE] : 0,
                        'percentage_value' => $rowData[self::COL_TIER_PRICE_TYPE] === self::TIER_PRICE_TYPE_PERCENT
                            ? $rowData[self::COL_TIER_PRICE] : null,
                        'website_id' => $this->getWebSiteId($rowData[self::COL_TIER_PRICE_WEBSITE])
                    ];
                }
            }

            if (\Magento\ImportExport\Model\Import::BEHAVIOR_APPEND == $behavior) {
                $countItemsUpdatedBefore = $this->countItemsUpdated;
                $this->processCountExistingPrices($tierPrices, self::TABLE_TIER_PRICE);
                $countItemsUpdatedInBunch = $this->countItemsUpdated - $countItemsUpdatedBefore;
                $this->processCountNewPrices($tierPrices, $countItemsUpdatedInBunch);

                $this->saveProductPrices($tierPrices, self::TABLE_TIER_PRICE);
            }
            if (\Magento\ImportExport\Model\Import::BEHAVIOR_REPLACE == $behavior) {
                if ($skuToDelete) {
                    $this->processCountNewPrices($tierPrices);
                    $this->_cachedSkuToDelete = null;
                    $skuToDeleteUnique = array_unique(array_diff($skuToDelete, $skuDeleted));
                    if (empty($skuToDeleteUnique)
                        || $this->deleteProductTierPrices($skuToDeleteUnique, self::TABLE_TIER_PRICE)
                    ) {
                        $skuDeleted = array_unique(array_merge($skuDeleted, $skuToDeleteUnique));
                        $this->saveProductPrices($tierPrices, self::TABLE_TIER_PRICE);
                        $this->setUpdatedAt($skuToDelete);
                    }
                }
            }
        }

        if (\Magento\ImportExport\Model\Import::BEHAVIOR_APPEND == $behavior) {
            if ($listSku) {
                $this->setUpdatedAt($listSku);
            }
        }
        return $this;
    }

    /**
     * Count new prices
     *
     * @param array $tierPrices
     * @return $this
     */
    protected function processCountNewPrices(array $tierPrices, $countItemsUpdatedInBunch = 'NA')
    {
        foreach ($tierPrices as $productPrices) {
            $this->countItemsCreated += count($productPrices);
        }
        if ($countItemsUpdatedInBunch !== 'NA') {
            $this->countItemsCreated -= $countItemsUpdatedInBunch;
        } else {
            $this->countItemsCreated -= $this->countItemsUpdated;
        }

        return $this;
    }
}
