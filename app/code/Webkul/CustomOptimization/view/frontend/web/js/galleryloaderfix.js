/* Added code to remove loader from product image on product view page */
require([
    "jquery",
    "domReady!"
], function($) {
    $(window).load(function() {
    /* executes when complete page is fully loaded, including all frames, objects and images */
        $(".gallery-placeholder .loading-mask").hide();
    });
});
