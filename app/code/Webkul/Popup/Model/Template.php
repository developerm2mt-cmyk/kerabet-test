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
use Webkul\Popup\Api\Data\TemplateInterface;
use Webkul\Popup\Model\ResourceModel\Template as ResourceTemplate;

class Template extends AbstractModel implements TemplateInterface, IdentityInterface
{
    /**
     * @var constant
     * Template cache tag
     */
    public const CACHE_TAG = 'wk_template_list';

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
        $this->_init(ResourceTemplate::class);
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
     * @return \Webkul\Popup\Api\Data\TemplateInterface
     */
    public function setEntityId($id)
    {
        return $this->setData(self::ENTITY_ID, $id);
    }

    /**
     * Get Template Name
     *
     * @return string
     */
    public function getName()
    {
        return $this->getData(self::NAME);
    }

    /**
     * Set Template Name
     *
     * @param string $name
     *
     * @return \Webkul\Popup\Api\Data\TemplateInterface
     */
    public function setName($name)
    {
        return $this->setData(self::NAME, $name);
    }

    /**
     * Get Template status.
     *
     * @return int
     */
    public function getStatus()
    {
        $status = $this->getData(self::STATUS);

        return $status !== null ? $status : self::STATUS_ENABLED;
    }

    /**
     * Get Template status.
     *
     * @param int $status
     * @return int
     */
    public function setStatus($status)
    {
        $status = $this->setData(self::STATUS);

        return $status !== null ? $status : self::STATUS_ENABLED;
    }
}
