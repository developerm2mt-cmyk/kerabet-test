require([
    'jquery'
], function ($) {
    $(document).ready(function() {
        $(".switcher-option a").each(function(i, val){
            var href=$(this).attr("href"); $(this).attr("dhref",href); $(this).removeAttr("href");
        });
        $(document).on("click",".switcher-option a", function() {
            var dhref=$(this).attr("dhref");
            $.ajax({ url: dhref, success: function(data) { location.reload(); } });
        }); 
    }); 
});