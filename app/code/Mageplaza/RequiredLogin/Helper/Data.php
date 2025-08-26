<?php
/**
 * Mageplaza
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Mageplaza.com license that is
 * available through the world-wide-web at this URL:
 * https://www.mageplaza.com/LICENSE.txt
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade this extension to newer
 * version in the future.
 *
 * @category    Mageplaza
 * @package     Mageplaza_RequiredLogin
 * @copyright   Copyright (c) Mageplaza (https://www.mageplaza.com/)
 * @license     https://www.mageplaza.com/LICENSE.txt
 */

namespace Mageplaza\RequiredLogin\Helper;

use Mageplaza\Core\Helper\AbstractData;

/**
 * Class Data
 * @package Mageplaza\RequiredLogin\Helper
 */
class Data extends AbstractData
{
    const CONFIG_MODULE_PATH = 'mprequiredlogin';

    /**
     * @param $code
     * @param null $storeId
     *
     * @return mixed
     */
    public function getConfigurationConfig($code, $storeId = null)
    {
        return $this->getModuleConfig('configuration/' . $code, $storeId);
    }

    /**
     * @param null $scopeId
     *
     * @return mixed
     */
    public function getMessage($scopeId = null)
    {
        return $this->getConfigGeneral('login_message', $scopeId);
    }

    /**
     * @param null $scopeId
     *
     * @return mixed
     */
    public function getRedirectTo($scopeId = null)
    {
        return $this->getConfigurationConfig('redirect_to', $scopeId);
    }

    /**
     * @param null $scopeId
     *
     * @return mixed
     */
    public function getUrlConfig($scopeId = null)
    {
        return $this->getConfigurationConfig('url', $scopeId);
    }

    /**
     * @return array
     */
    public function getApplyFor()
    {
        $config = $this->getConfigurationConfig('apply_for');

        return explode(',', $config);
    }

    /**
     * @return bool
     */
    public function isEnableCreateAccount()
    {
        return $this->isEnabled() && $this->getConfigGeneral('enabled_create_account');
    }

    /**
     * @param null $scopeId
     *
     * @return mixed
     */
    public function getExcludePages($scopeId = null)
    {
        return $this->getConfigurationConfig('exclude_pages', $scopeId);
    }

    /**
     * @param null $scopeId
     *
     * @return mixed
     */
    public function getIncludePages($scopeId = null)
    {
        return $this->getConfigurationConfig('include_pages', $scopeId);
    }

    /**
     * @param null $scopeId
     *
     * @return mixed
     */
    public function getApplyForCms($scopeId = null)
    {
        return $this->getConfigurationConfig('apply_for_cms', $scopeId);
    }

    /**
     * @param null $scopeId
     *
     * @return mixed
     */
    public function getApplyRedirect($scopeId = null)
    {
        return (int)$this->getConfigurationConfig('apply_redirect', $scopeId);
    }

    /**
     * @param string $path
     * @param array $param
     *
     * @return string
     */
    public function getUrl($path, $param)
    {
        return $this->_getUrl($path, $param);
    }
}
