define([
    'uiComponent',
    'Magento_Customer/js/customer-data'
], function (Component, customerData) {
    'use strict';
    
    return Component.extend({
        /** @inheritdoc */
        initialize: function () {
            this._super();
            if (customerData.get('customsection')) {
                this.customsection = customerData.get('customsection');
            }

            if (customerData.get('custom_section')) {
                this.customsection = customerData.get('custom_section');
            }
            
        }
    });
});