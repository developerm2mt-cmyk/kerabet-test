/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_StoreOptimization
 * @author    Webkul Software Private Limited
 * @copyright Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
define(
    [
        'jquery', 
        'mage/translate',
        'Magento_Ui/js/modal/alert',
        'Magento_Ui/js/modal/confirm'
    ],
    function($, $t, alert, confirm) {
        $.widget('webkul.warmupcache',{
            options: {
                warmupurl: "",
                clearwarmupurl: "",
                refreshwarmupurl: ""
            },
            _create: function () {
                let self = this;
                $(".ping-log-container .log-records").html("Number Of Records In Log "+$(".ping-log").text().split("\n").length);

                $("#warm-up-button").on("click", function () {
                    $.ajax({
                        url: self.options.warmupurl,
                        method: "GET",
                        dataType: 'json',
                        showLoader: true,
                        success: function(response) {
                            $("#warm-up-button").parent()
                            .append("<div class='sto-message message success message-success'>"+response.message+"</div>");
                        },
                        error: function() {
                            alert({content: $t("There is some error in processing")});
                        }
                    });
                });
            
                $("#refresh-warmup-log").on("click", function () {
                    self.refreshWarmUpLog();
                });

                $("#clear-warmup-log").on("click", function () {
                    confirm({
                        title: $t("Clear Log"),
                        content: $t("Are you sure you want to clear all the log information"),
                        actions: {
                            confirm: function(){
                                self.clearWarmUpLog();
                            }
                        }
                    });  
                });
            },
            /**
             * clearPingService
             * @return void
             */
            refreshWarmUpLog: function() {
                let self = this;
                res = null;
                $.ajax({
                    url: self.options.refreshwarmupurl,
                    method: 'get',
                    dataType:'text',
                    showLoader: true,
                    success: function(result) {
                        $(".ping-log").text(result);   
                        $(".ping-log-container .log-records")
                        .html("Number Of Records In Log "+$(".ping-log").text().split("\n").length);       
                    },
                    error: function() {
                        alert({content: $t("There is some error in processing")});
                    }
                });
            },

            /**
             * clearPingService
             * @return void
             */
            clearWarmUpLog: function() {
                let self = this;
                res = null;
                $.ajax({
                    url: self.options.clearwarmupurl,
                    method: 'get',
                    dataType:'json',
                    showLoader: true,
                    success: function(result) {
                        if(result.success) {
                            res = result;
                        alert({content: $t("log successfully cleared")});
                        window.location.reload();
                        } else {
                            res = result;
                            alert({content: $t(result.error_message)});
                        }

                    },
                    error: function() {
                        alert({content: $t("There is some error in processing")});
                    }
                });
            }
        });
        return $.webkul.warmupcache;
    }
); 