/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_StoreOptimization
 * @author    Webkul Software Private Limited
 * @copyright Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
define([
    'jquery',
    'Webkul_StoreOptimization/js/modernizr-custom',
    'Webkul_StoreOptimization/js/jquery.lazyload'
    
], function ($) {

    return function (options) {

        $(function () {
            Modernizr.on('webp', function (result) {
                if (result) {
                    XMLHttpRequest.prototype.open = (function(open) {
                        return function(method,url,async) {
                          open.apply(this,arguments);
                          this.setRequestHeader('ACCEPT', 'image/webp');
                          };
                    })(XMLHttpRequest.prototype.open);
                }
            });

            $("img.wk_lazy.new-lazy").lazyload();
            
            $(document).ajaxComplete(function () {
                $("img.wk_lazy.new-lazy").lazyload();
            });

            $("img.wk_lazy").one("appear", function () {
                $(this).removeClass('new-lazy')
            });

        });
    };
});