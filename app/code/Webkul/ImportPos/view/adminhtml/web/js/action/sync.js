/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_ImportPos
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
define([
    "jquery",
    "jquery/ui",
    "mage/translate"
], function ($) {
    'use strict';
    $.widget('mage.importPos', {
        options: {},
        _create: function () {
            var self = this;
            window.counter = 0;
            window.procesedRecords = 0;

            $(self.options.checkButton).on('click', function () {
                var threshold = parseInt($(self.options.configForm + ' '+ self.options.thresholdField).val());
                if (threshold) {
                    if (threshold < 1) {
                        threshold = 10;
                    } else if (threshold > 100) {
                        threshold = 100;
                    }
                } else {
                    threshold = 100;
                }

                let data = {
                    threshold: threshold,
                    processed_records: window.procesedRecords
                };
                $(self.options.checkButton).prop('disabled', true);
                self.startSync(data);
            });
        },

        startSync: async function (data) {
            var self = this;
            let threshold = data.threshold;
            let status = true;
            $(self.options.statusElement).html($.mage.__('Synchronization start'));
            while (status == true) {
                data.processed_records = window.procesedRecords;
                window.procesedRecords = window.procesedRecords + threshold;
                status = await self.uploadToBucket(data);
            }
            
            $(self.options.checkButton).prop('disabled', false);
            $(self.options.statusElement).html($.mage.__('Synchronization Completed'));
            
        },

        uploadToBucket: async function (data) {
            var self = this;
            // $(self.options.statusInfoElement).empty();
            let dataset = await $.post(self.options.ajaxUrl, data);
            window.counter = window.counter + parseInt(dataset.accountsCreated);
            let html = "<p>Status: "+dataset.status+"</p>";
            html += "<p>Records Created: "+window.counter+"</p>";
            html += "<p>Processed: "+window.procesedRecords+"</p>";
            html += "<p>Message: "+dataset.message+"</p>";
            $(self.options.statusInfoElement).html(html);
            if (dataset.status == true) {
                return true;
            } else {
                return false;
            }
        },
    });
    return $.mage.importPos;
});
