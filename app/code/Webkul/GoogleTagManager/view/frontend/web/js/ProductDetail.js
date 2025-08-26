/**
 * Google Tag Manager
 *
 * @category  Webkul
 * @package   Webkul_GoogleTagManager
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */

define(
    ['jquery','jquery/ui'],function ($) {
        "use strict";
        $.widget(
            'mage.webkulgoogletagmanager', {
                _create: function () {
                       var self = this;
                    /**
                     * Events listener
                     */
                    $(document).on('ajaxComplete', function (event, xhr, settings) {
                        var sections,
                            redirects;

                        if (settings.type.match(/post/i)) {
                            let url = settings.url;
                            if ((url.indexOf('checkout/cart/add') != -1)
                                || (url.indexOf('checkout/sidebar/removeItem/') != -1)) {
                                self.ajaxSubmit();
                            }
                        }
                    });

                },
                ajaxSubmit: function () {
                    var self = this;
                    $.ajax(
                        {
                            url: self.options.url,
                            type: 'get',
                            dataType: 'json',
                            success: function (response) {
                                if($.trim(response.pixel)) {
                                    fbq('track', 'AddToCart', response);
                                }
                                if (response.gtm.add) {
                                    dataLayer.push(response.gtm.add);
                                }
                                if (response.gtm.remove) {
                                    dataLayer.push(response.gtm.remove);
                                }
                            }
                        }
                    );
                }
            }
        );
        return $.mage.webkulgoogletagmanager;
    }
)