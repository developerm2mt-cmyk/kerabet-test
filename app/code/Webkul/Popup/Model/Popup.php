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
namespace Webkul\Popup\Model;

use Magento\Framework\Model\AbstractModel;
use Magento\Framework\DataObject\IdentityInterface;
use Webkul\Popup\Api\Data\PopupInterface;
use Webkul\Popup\Model\ResourceModel\Popup as ResourcePopup;

class Popup extends AbstractModel implements PopupInterface, IdentityInterface
{
    /**
     * @var constant
     * Popup cache tag
     */
    public const CACHE_TAG = 'wk_popup';

    /**#@+
     * Feedback's Statuses
     */
    public const STATUS_ENABLED = 1;
    public const STATUS_DISABLED = 0;

    /**
     * Initialize resource model
     */
    public function _construct()
    {
        $this->_init(ResourcePopup::class);
    }
    
    /**
     * Get identities
     *
     * @return array
     */
    public function getIdentities()
    {
        return [self::CACHE_TAG.'_'.$this->getId()];
    }

    /**
     * Get ID
     *
     * @return int
     */
    public function getEntityId()
    {
        return $this->getData(self::ENTITY_ID);
    }

    /**
     * Set Id
     *
     * @param int $id
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setEntityId($id)
    {
        return $this->setData(self::ENTITY_ID, $id);
    }

    /**
     * Get Status
     *
     * @return int
     */
    public function getStatus()
    {
        $status = $this->getData(self::STATUS);

        return $status !== null ? $status : self::STATUS_ENABLED;
    }

    /**
     * Set Status
     *
     * @param int $status
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setStatus($status)
    {
        $status = $this->setData(self::STATUS);

        return $status !== null ? $status : self::STATUS_ENABLED;
    }

    /**
     * Get popupName
     *
     * @return string
     */
    public function getPopupName()
    {
        return $this->getData(self::POPUP_NAME);
    }

    /**
     * Set Popup Name
     *
     * @param string $popupName
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setPopupName($popupName)
    {
        return $this->setData(self::POPUP_NAME, $popupName);
    }

    /**
     * Get Customer Group
     *
     * @return string
     */
    public function getCustomerGroup()
    {
        return $this->getData(self::CUSTOMER_GROUP);
    }

    /**
     * Set CustomerGroup
     *
     * @param string $customerGroup
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setCustomerGroup($customerGroup)
    {
        return $this->setData(self::CUSTOMER_GROUP, $customerGroup);
    }

    /**
     * Get start date
     *
     * @return string
     */
    public function getStartDate()
    {
        return $this->getData(self::START_DATE);
    }

    /**
     * Set start date
     *
     * @param string $startDate
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setStartDate($startDate)
    {
        return $this->setData(self::START_DATE, $startDate);
    }

    /**
     * Get end date
     *
     * @return string
     */
    public function getEndDate()
    {
        return $this->getData(self::END_DATE);
    }

    /**
     * Set end date
     *
     * @param string $endDate
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setEndDate($endDate)
    {
        return $this->setData(self::END_DATE, $endDate);
    }

    /**
     * Get display device
     *
     * @return string
     */
    public function getDisplayDevice()
    {
        return $this->getData(self::DISPLAY_DEVICE);
    }

    /**
     * Set display device
     *
     * @param string $displayDevice
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setDisplayDevice($displayDevice)
    {
        return $this->setData(self::DISPLAY_DEVICE, $displayDevice);
    }

    /**
     * Get pages
     *
     * @return string
     */
    public function getPages()
    {
        return $this->getData(self::PAGES);
    }

    /**
     * Set pages
     *
     * @param string $pages
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setPages($pages)
    {
        return $this->setData(self::PAGES, $pages);
    }

    /**
     * Get specific page url
     *
     * @return string
     */
    public function getSpecificPageUrl()
    {
        return $this->getData(self::SPECIFIC_PAGE_URL);
    }

    /**
     * Set specific page url
     *
     * @param string $specificPageUrl
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setSpecificPageUrl($specificPageUrl)
    {
        return $this->setData(self::SPECIFIC_PAGE_URL, $specificPageUrl);
    }

    /**
     * Get rejex patter url
     *
     * @return string
     */
    public function getRejexPatterUrl()
    {
        return $this->getData(self::REJEX_PATTER_URL);
    }

    /**
     * Set rejex patter url
     *
     * @param string $rejexPatterUrl
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setRejexPatterUrl($rejexPatterUrl)
    {
        return $this->setData(self::REJEX_PATTER_URL, $rejexPatterUrl);
    }

    /**
     * Get selected category url
     *
     * @return string
     */
    public function getSelectedCategoryUrl()
    {
        return $this->getData(self::SELECTED_CATEGORY_URL);
    }

    /**
     * Set selected category url
     *
     * @param string $selectedCategoryUrl
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setSelectedCategoryUrl($selectedCategoryUrl)
    {
        return $this->setData(self::SELECTED_CATEGORY_URL, $selectedCategoryUrl);
    }

    /**
     * Get popup position
     *
     * @return string
     */
    public function getPopupPosition()
    {
        return $this->getData(self::POPUP_POSITION);
    }

    /**
     * Set popup position
     *
     * @param string $popupPosition
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setPopupPosition($popupPosition)
    {
        return $this->setData(self::POPUP_POSITION, $popupPosition);
    }

    /**
     * Get popup animation entrence
     *
     * @return string
     */
    public function getPopupAnimationEntrence()
    {
        return $this->getData(self::POPUP_ANIMATION_ENTRENCE);
    }

    /**
     * Set popup animation entrence
     *
     * @param string $popupAnimationEntrence
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setPopupAnimationEntrence($popupAnimationEntrence)
    {
        return $this->setData(self::POPUP_ANIMATION_ENTRENCE, $popupAnimationEntrence);
    }

    /**
     * Get popup animation exit
     *
     * @return string
     */
    public function getPopupAnimationExit()
    {
        return $this->getData(self::POPUP_ANIMATION_EXIT);
    }

    /**
     * Set popup animation exit
     *
     * @param string $popupAnimationExit
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setPopupAnimationExit($popupAnimationExit)
    {
        return $this->setData(self::POPUP_ANIMATION_Exit, $popupAnimationExit);
    }

    /**
     * Get popup availablity
     *
     * @return string
     */
    public function getPopupAvail()
    {
        return $this->getData(self::POPUP_AVAIL);
    }

    /**
     * Set popup availablity
     *
     * @param string $popupAvail
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setPopupAvail($popupAvail)
    {
        return $this->setData(self::POPUP_AVAIL, $popupAvail);
    }

    /**
     * Get match class css
     *
     * @return string
     */
    public function getMatchClassCSS()
    {
        return $this->getData(self::MATCH_CLASS_CSS);
    }

    /**
     * Set match class css
     *
     * @param string $matchClassCSS
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setMatchClassCSS($matchClassCSS)
    {
        return $this->setData(self::MATCH_CLASS_CSS, $matchClassCSS);
    }

    /**
     * Get match id
     *
     * @return string
     */
    public function getMatchId()
    {
        return $this->getData(self::MATCH_ID);
    }

    /**
     * Set match id
     *
     * @param string $matchId
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setMatchId($matchId)
    {
        return $this->setData(self::MATCH_ID, $matchId);
    }

    /**
     * Get frequency
     *
     * @return string
     */
    public function getFrequency()
    {
        return $this->getData(self::FREQUENCY);
    }

    /**
     * Set frequency
     *
     * @param string $frequency
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setFrequency($frequency)
    {
        return $this->setData(self::FREQUENCY, $frequency);
    }

    /**
     * Get close popup
     *
     * @return string
     */
    public function getClosePopup()
    {
        return $this->getData(self::CLOSE_POPUP);
    }

    /**
     * Set close popup
     *
     * @param string $closePopup
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setClosePopup($closePopup)
    {
        return $this->setData(self::CLOSE_POPUP, $closePopup);
    }

    /**
     * Get close popup esc
     *
     * @return string
     */
    public function getClosePopupEsc()
    {
        return $this->getData(self::CLOSE_POPUP_ESC);
    }

    /**
     * Set close popup esc
     *
     * @param string $closePopupEsc
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setClosePopupEsc($closePopupEsc)
    {
        return $this->setData(self::CLOSE_POPUP_ESC, $closePopupEsc);
    }

    /**
     * Get created at
     *
     * @return string
     */
    public function getCreatedAt()
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * Set created at
     *
     * @param string $createdAt
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setCreatedAt($createdAt)
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }

    /**
     * Get updated at
     *
     * @return string
     */
    public function getUpdatedAt()
    {
        return $this->getData(self::UPDATED_AT);
    }

    /**
     * Set updated at
     *
     * @param string $updatedAt
     *
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setUpdatedAt($updatedAt)
    {
        return $this->setData(self::UPDATED_AT, $updatedAt);
    }
}
