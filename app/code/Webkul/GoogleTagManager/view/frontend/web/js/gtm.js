/**
 * Google Tag Manager
 * @category  Webkul
 * @package   Webkul_GoogleTagManager
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
define([
    'jquery',
    'mage/cookies'
], function ($) {
    'use strict';

    function init(config) {
        var gtmAccountId = config.gtmAccountId,
            f,
            j,
            dl;

        if (gtmAccountId) {
            window.dataLayer = window.dataLayer || [];

            (function (w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({
                    'gtm.start': new Date().getTime(),
                    event: 'gtm.js'
                });
                f = d.getElementsByTagName(s)[0];
                j = d.createElement(s);
                dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true;
                j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', config.gtmAccountId);

            window.dlCurrencyCode = config.storeCurrencyCode;

            $(document).trigger('ga:inited');
        }
    }

    /**
     * @param {Object} config
     */
    return function (config) {
        init(config);
    }
});
