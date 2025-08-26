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

namespace Webkul\Popup\Api\Data;

/**
 * @api
 */
interface PopupInterface
{
    /**
     * @var String
     *
     * constant for keys of data array. Identical to tha name of the greater in snake case
     */
    public const ENTITY_ID = 'entity_id';

    /**
     * @var String
     */
    public const STATUS = 'status';

    /**
     * @var String
     */
    public const POPUP_NAME = 'popup_name';

    /**
     * @var String
     */
    public const CUSTOMER_GROUP = 'customer_group';

    /**
     * @var String
     */
    public const START_DATE = 'start_date';

    /**
     * @var String
     */
    public const END_DATE = 'end_date';

    /**
     * @var String
     */
    public const DISPLAY_DEVICE = 'display_device';

    /**
     * @var String
     */
    public const PAGES = 'pages';

    /**
     * @var String
     */
    public const SPECIFIC_PAGE_URL = 'specific_page_url';

    /**
     * @var String
     */
    public const REJEX_PATTER_URL = 'rejex_patter_url';

    /**
     * @var String
     */
    public const SELECTED_CATEGORY_URL = 'selected_category_url';

    /**
     * @var String
     */
    public const POPUP_POSITION = 'popup_position';

    /**
     * @var String
     */
    public const POPUP_ANIMATION_ENTRENCE= 'popup_animation_entrence';

    /**
     * @var String
     */
    public const POPUP_ANIMATION_EXIT = 'popup_animation_exit';

    /**
     * @var String
     */
    public const POPUP_AVAIL = 'popup_avail';

    /**
     * @var String
     */
    public const MATCH_CLASS_CSS = 'match_class_css';

    /**
     * @var String
     */
    public const MATCH_ID = 'match_id';
     
    /**
     * @var String
     */
    public const FREQUENCY = 'frequency';

    /**
     * @var String
     */
    public const CLOSE_POPUP = 'close_popup';

    /**
     * @var String
     */
    public const CLOSE_POPUP_ESC = 'close_popup_esc';
    
    /**
     * @var String
     */
    public const UPDATED_AT = 'updated_at';
    
    /**
     * @var String
     */
    public const CREATED_AT = 'created_at';

    /**
     * Get Entity Id
     *
     * @return int|null
     */
    public function getEntityId();

    /**
     * Set Entity Id
     *
     * @param int $entityId
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setEntityId($entityId);

    /**
     * Get status
     *
     * @return int|null
     */
    public function getStatus();

    /**
     * Set status
     *
     * @param int $status
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setStatus($status);

    /**
     * Get popup name
     *
     * @return string|null
     */
    public function getPopupName();

    /**
     * Set popup name
     *
     * @param string $popupName
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setPopupName($popupName);

    /**
     * Get customer group
     *
     * @return string|null
     */
    public function getCustomerGroup();

    /**
     * Set customer group
     *
     * @param string $customerGroup
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setCustomerGroup($customerGroup);

    /**
     * Get start date
     *
     * @return string|null
     */
    public function getStartDate();

    /**
     * Set start date
     *
     * @param string $startDate
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setStartDate($startDate);

    /**
     * Get end date
     *
     * @return string|null
     */
    public function getEndDate();

    /**
     * Set end date
     *
     * @param string $endDate
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setEndDate($endDate);

    /**
     * Get display device
     *
     * @return string|null
     */
    public function getDisplayDevice();

    /**
     * Set display device
     *
     * @param string $displayDevice
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setDisplayDevice($displayDevice);

    /**
     * Get pages
     *
     * @return string|null
     */
    public function getPages();

    /**
     * Set pages
     *
     * @param string $pages
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setPages($pages);

    /**
     * Get specific page url
     *
     * @return string|null
     */
    public function getSpecificPageUrl();

    /**
     * Set specific page url
     *
     * @param string $specificPageUrl
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setSpecificPageUrl($specificPageUrl);

    /**
     * Get rejex patter url
     *
     * @return string|null
     */
    public function getRejexPatterUrl();

    /**
     * Set rejex patter url
     *
     * @param string $rejexPatterUrl
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setRejexPatterUrl($rejexPatterUrl);

    /**
     * Get selected category url
     *
     * @return string|null
     */
    public function getSelectedCategoryUrl();

    /**
     * Set selected category url
     *
     * @param string $selectedCategoryUrl
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setSelectedCategoryUrl($selectedCategoryUrl);

    /**
     * Get popup position
     *
     * @return string|null
     */
    public function getPopupPosition();

    /**
     * Set popup position
     *
     * @param string $popupPosition
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setPopupPosition($popupPosition);

    /**
     * Get popup animation entrence
     *
     * @return string|null
     */
    public function getPopupAnimationEntrence();

    /**
     * Set popup animation entrence
     *
     * @param string $popupAnimationEntrence
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setPopupAnimationEntrence($popupAnimationEntrence);

    /**
     * Get popup animation exit
     *
     * @return string|null
     */
    public function getPopupAnimationExit();

    /**
     * Set popup animation exit
     *
     * @param string $popupAnimationExit
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setPopupAnimationExit($popupAnimationExit);

    /**
     * Get popup availablity
     *
     * @return string|null
     */
    public function getPopupAvail();

    /**
     * Set popup availablity
     *
     * @param string $popupAvail
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setPopupAvail($popupAvail);

    /**
     * Get match class css
     *
     * @return string|null
     */
    public function getMatchClassCSS();

    /**
     * Set match class css
     *
     * @param string $matchClassCSS
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setMatchClassCSS($matchClassCSS);

    /**
     * Get match id
     *
     * @return string|null
     */
    public function getMatchId();

    /**
     * Set match id
     *
     * @param string $matchId
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setMatchId($matchId);

    /**
     * Get frequency
     *
     * @return string|null
     */
    public function getFrequency();

    /**
     * Set frequency
     *
     * @param string $frequency
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setFrequency($frequency);

    /**
     * Get close popup
     *
     * @return string|null
     */
    public function getClosePopup();

    /**
     * Set close popup
     *
     * @param string $closePopup
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setClosePopup($closePopup);
    
    /**
     * Get close popup esc
     *
     * @return string|null
     */
    public function getClosePopupEsc();

    /**
     * Set close popup esc
     *
     * @param string $closePopupEsc
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setClosePopupEsc($closePopupEsc);

    /**
     * Get created_at
     *
     * @return string|null
     */
    public function getCreatedAt();

    /**
     * Set created_at
     *
     * @param string $createdAt
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setCreatedAt($createdAt);

    /**
     * Get updated_at
     *
     * @return string|null
     */
    public function getUpdatedAt();

    /**
     * Set updated_at
     *
     * @param string $updatedAt
     * @return \Webkul\Popup\Api\Data\PopupInterface
     */
    public function setUpdatedAt($updatedAt);
}
