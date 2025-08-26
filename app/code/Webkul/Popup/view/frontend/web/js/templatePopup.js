/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_Popup
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */

define(
    [
        'jquery',
        'uiComponent',
        'ko',
        'Magento_Ui/js/modal/modal',
        'mage/translate',
        'mage/cookies',
        'mage/validation'
    ],
    function($, Component, ko, modal, $t)
    {
        'use strict';
        var customData = window.customConfig.customData; //popup data
        var popupName = [] //store popup ids
        //create popupid 
        var popupId = (function popupId(){
            $(customData.popupInfo).each(function (i, name){
                popupName.push(name.template_name.toLowerCase().replace(/\s/g, '_'))
            });
            return popupName
        }())

        //loop to load popup based on popup id
        function PopupLoad(){
            $(popupId).each(function(i, id) {
                let popupdata
                let today
                var popupIdvalue = popupId.shift(id)
                var popupInfo = customData.popupInfo.shift(i)
                var popupLayoutInfo = customData.popupLayoutInfo.shift(i)
                var popupValue = false
                var customerGroupArr = popupInfo.customer_group.split(',')
                if(sessionStorage.getItem('activePopup') == null && sessionStorage.getItem(id) == null && popupLayoutInfo.status == 1 && customerGroupArr.includes(window.customConfig.sessionGroupId))
                {
                    if(popupInfo.pages == 1)
                    {
                        popupValue = PopupFn(popupIdvalue, popupInfo, popupLayoutInfo)
                    }else if(popupInfo.pages == 2)
                    {
                        //load popup according specific page url
                        let domain
                        let path = popupInfo.specific_page_url
                        if(path[0] == '/') {
                            domain = path
                        }else{
                            domain = '/'+path
                        }
                        if(window.location.origin + domain == window.location.href)
                        {
                            popupValue = PopupFn(popupIdvalue, popupInfo, popupLayoutInfo)
                        }
                    }
                }
                if(popupValue == true)
                {
                    return false
                }
                

                function PopupFn(id, popInfo, popLayoutInfo) 
                {
                    openPopupSession(id, 'opened')
                    var delay
                    var running = false
                    var then
                    var timer
                    var options = {
                        type: 'popup',
                        responsive: true,
                        autoOpen: popInfo.popup_avail == 2 ? true : false,
                        innerScroll: true,
                        enableEscapeKey: popInfo.close_popup_esc == 1 ? true : false,
                        modalClass: modalClass(popInfo.popup_position),
                        title: popInfo.popup_name?? '',
                        clickableOverlay: popInfo.close_popup == 1 ? true : false,
                        buttons: [],
                        opened: function() {
                            var timeroutput = document.getElementById(id+"_popup-timer");
                            var start = function() {
                                delay = 0;
                                running = true;
                                then = Date.now();
                                timer = setInterval(run,51);
                            };

                            var run = function() {
                                // get output array and print
                                var time = parseTime(Date.now()-then-delay);
                                timeroutput.innerHTML = time[0] + ':' + time[1] + ':' + time[2];
                            };

                            // parse time in ms for output
                            var parseTime = function(elapsed) {
                                // array of time multiples [hours, min, sec, decimal]
                                var d = [3600000,60000,1000,10];
                                var time = [];
                                var i = 0;

                                while (i < d.length) {
                                    var t = Math.floor(elapsed/d[i]);

                                    // remove parsed time for next iteration
                                    elapsed -= t*d[i];

                                    // add '0' prefix to m,s,d when needed
                                    t = (i > 0 && t < 10) ? '0' + t : t;
                                    time.push(t);
                                    i++;
                                }
                                
                                return time;
                            };

                            (function(){
                                if (!running) start();
                            }())

                            popupCount(popInfo.entity_id)
                        },
                        closed: function() {
                            // stop
                            (function() {
                                $(id+"_popup-timer").val(timer)
                                clearInterval(timer)
                            }())
                            let closeTimer = document.getElementById(id+"_popup-timer").innerText
                            $.ajax({
                                url : window.BASE_URL+"popup/index/endPopupStatus",
                                data : {'closeTimer':closeTimer, 'popup_id': popInfo.entity_id},
                                type : 'post',
                                success: function (response) {
                                    console.log(response)
                                }
                            });
                            setTimeout(function(){
                                closePopupSession(id)
                            }, 1000)
                            
                            popupClick(popInfo.entity_id)
                        },
                        keyEventHandlers: {
                            escapeKey: function (evt) {
                                console.log('esc pressed')
                                if (popLayoutInfo.popup_animation_exit == 0 && evt.keyCode == 27 && popInfo.close_popup_esc == 1) {
                                    $("div#"+id).modal(options).modal('closeModal')
                                    setTimeout(function(){
                                        closePopupSession(id)
                                    }, 1000)
                                }
                            }
                        }
                    };
                    //get current date
                    today = todayDate()

                    //check if current date is smaller or equal than current date to show popup
                    if(today >= popInfo.start_date && today < popInfo.end_date && $.cookie(id+'_frequency') == null && sessionStorage.getItem('popup_visit') == null)
                    {
                        popupdata = template('div#'+id, popInfo.template_html, popInfo.template_css)
                        popupdata = $('div#'+id).append('<input type="hidden" id="'+id+'_popup-timer" name="'+id+'_popup-timer" />')
                        $(id+"_popup-timer").val('0:00:00')
                        modal(options, popupdata);

                        popupFrequency(popInfo.frequency, id+'_frequency')
                        
                        //add heading in popup
                        popupHeading('div#'+id, popLayoutInfo.heading, popLayoutInfo.description)

                        //set form alignment
                        alignPopup('div#'+id, popLayoutInfo.element_align)

                        //add close label button
                        popupCloseBtn(popLayoutInfo.close_label_status, popLayoutInfo.close_label_title, id)

                        //add close label button in video
                        popupCloseVideoBtn(popLayoutInfo.close_title, popLayoutInfo.close_url, id)

                        //show popup details video
                        popupvideo(popLayoutInfo.details_video_url, popLayoutInfo.video_url, id)

                        //status of close(x) button
                        popupClose(popLayoutInfo.close_status, id)

                        //set popup submit button value
                        popupSubmit(popLayoutInfo.submit_title, id)

                        //set yes button
                        popupYesButton(id, popLayoutInfo.yes_title, popLayoutInfo.yes_url)

                        //set popup social icons
                        popupSocialIcon(id, popLayoutInfo)

                        //add input hidden field to store layout type
                        popupLayoutType(popInfo.entity_id, popInfo.popup_name)

                        //event to close popup when click on close button
                        closePopup('.'+id+'_close', 'div#'+id)

                        //show popup on availablity
                        showPopupAvail(popInfo, popLayoutInfo, 'div#'+id, options)

                        //set color for close
                        closePopupColor(id, popLayoutInfo.offer_close_btn_color)

                        //set background image
                        setTimeout(function(){
                            popupBackgroundImage(id, popLayoutInfo)
                        }, 2000)

                        //bounce popup
                        if(popLayoutInfo.popup_animation_entrence !== "0"){
                            popupAnim(id, popLayoutInfo.popup_animation_entrence)
                        }

                        if(popLayoutInfo.popup_animation_exit !== "0") {
                            $('button.action-close').click(function(){
                                $("div#"+id).parents('.modal-popup').removeClass(popLayoutInfo.popup_animation_entrence + '  animated')
                                $("div#"+id).parents('.modal-popup').addClass('_show '+popLayoutInfo.popup_animation_exit + '  animated')
                                $("div#"+id).parents('.modal-popup').next('.modals-overlay').remove()
                                $("div#"+id).modal(options).modal('closeModal')
                                setTimeout(function(){
                                    closePopupSession(id)
                                }, 3000)
                            });

                            $(id+'_close').click(function(){
                                $("div#"+id).parents('.modal-popup').removeClass(popLayoutInfo.popup_animation_entrence + '  animated')
                                $("div#"+id).parents('.modal-popup').addClass('_show '+popLayoutInfo.popup_animation_exit + '  animated')
                                $("div#"+id).parents('.modal-popup').next('.modals-overlay').remove()
                                $("div#"+id).modal(options).modal('closeModal')
                                setTimeout(function(){
                                    closePopupSession(id)
                                }, 3000)
                            });
    
                            $(document).on('keyup',function(evt) {
                                if (evt.keyCode == 27 && popInfo.close_popup_esc == 1) {
                                    $("div#"+id).parents('.modal-popup').removeClass(popLayoutInfo.popup_animation_entrence + '  animated')
                                    $("div#"+id).parents('.modal-popup').addClass('_show '+popLayoutInfo.popup_animation_exit + '  animated')
                                    $("div#"+id).parents('.modal-popup').next('.modals-overlay').remove()
                                    $("div#"+id).modal(options).modal('closeModal')
                                    setTimeout(function(){
                                        closePopupSession(id)
                                    }, 3000)
                                }
                            });

                            $("body").click(function(e){
                                var checkclass = e.target.className;
                                if (checkclass == 'modals-overlay') {
                                    $('.modals-overlay').click(function(){
                                        if(popInfo.close_popup == 1) {
                                            $("div#"+id).parents('.modal-popup').removeClass(popLayoutInfo.popup_animation_entrence + '  animated')
                                            $("div#"+id).parents('.modal-popup').addClass('_show '+popLayoutInfo.popup_animation_exit + '  animated')
                                            $("div#"+id).parents('.modal-popup').next().remove()
                                            $("div#"+id).modal(options).modal('closeModal')
                                            setTimeout(function(){
                                                closePopupSession(id)
                                            }, 3000)
                                        }
                                    })
                                } else {
                                    if (checkclass.indexOf("_show") >= 0){
                                        if(popInfo.close_popup == 1) {
                                            $("div#"+id).parents('.modal-popup').removeClass(popLayoutInfo.popup_animation_entrence + '  animated')
                                            $("div#"+id).parents('.modal-popup').addClass('_show '+popLayoutInfo.popup_animation_exit + '  animated')
                                            $("div#"+id).parents('.modal-popup').next().remove()
                                            $("div#"+id).modal(options).modal('closeModal')
                                            $(".action-close" ).trigger( "click" );
                                            setTimeout(function(){
                                                closePopupSession(id)
                                            }, 3000)
                                        }
                                    }
                                }
                            });
                        }

                        $('#'+id+'_yes').on('click', function(){
                            let pattern = /^((http|https|ftp):\/\/)/;
                            let url = popLayoutInfo.yes_url
                            if(!pattern.test(url)) {
                                url = "http://" + url;
                            }
                            window.location.href = url
                        })

                        return true
                    }else{
                        closePopupSession(id)
                    }
                }
            })
        }
        PopupLoad()
        //load popup template
        function template(i, h, c)
        {
            let popupdata
            if(h != null){
                if($(i).has("form").length == 0)
                {
                    //append template html in popup
                    popupdata = $(i).append('<form id="popup-form-area" data-mage-init="{"validation":{}}">'+h+'</form>')
                    //append template css in popup
                    popupdata = $(i).append('<style>'+c+'</style>')
                }else{
                    popupdata = $(i)
                }
            }
            return popupdata
        }

        //load modal class
        function modalClass(position)
        {
            let positionClass
            if(position == 1)
            {
                positionClass = 'position-top-left'
            }else if(position == 2)
            {
                positionClass = 'position-left'
            }else if(position == 3)
            {
                positionClass = 'position-bottom-left'
            }else if(position == 4)
            {
                positionClass = 'position-top-center'
            }else if(position == 5)
            {
                positionClass = 'position-center'
            }else if(position == 6)
            {
                positionClass = 'position-bottom-center'
            }else if(position == 7)
            {
                positionClass = 'position-top-right'
            }else if(position == 8)
            {
                positionClass = 'position-right'
            }else if(position == 9)
            {
                positionClass = 'position-bottom-right'
            }
            return positionClass
        }

        //load popup background image
        function popupBackgroundImage(i, image)
        {
            let backgroundImage = ''
            if(image.yesNo_bg_img != null && image.yesNo_bg_img != '')
            {
                backgroundImage = image.yesNo_bg_img
            }else if(image.follow_bg_img != null && image.follow_bg_img != '')
            {
                backgroundImage = image.follow_bg_img
            }else if(image.cookies_bg_img != null && image.yesNo_bg_img != '')
            {
                backgroundImage = image.cookies_bg_img
            }
            if(backgroundImage != null) {
                $("div#"+i).parents('.modal-inner-wrap').css({'background-image': 'url('+backgroundImage+')', 'background-repeat': 'no-repeat', 'background-size': 'cover'})
            }
        }

        function popupAnim(i, x)
        {
            $("div#"+i).parents('.modal-popup').addClass(x + '  animated')
        }

        //count popup load
        function popupCount(i)
        {
            $.ajax({
                url : window.BASE_URL+"popup/index/endPopupStatus",
                data : {'count':1, 'popup_id': i},
                type : 'post',
                success: function (response) {
                    console.log(response)
                }
            });
        }

        //count popup click
        function popupClick(i)
        {
            $.ajax({
                url : window.BASE_URL+"popup/index/endPopupStatus",
                data : {'click':1, 'popup_id': i},
                type : 'post',
                success: function (response) {
                    console.log(response)
                }
            });
        }

        //set yes button
        function popupYesButton(i, t, u)
        {
            u = u !='' ? u : 'javascript:;'
            if(t)
            {
                $('div#'+i).append('<button type="button" id="'+i+'_yes" class="btn btn-primary">'+t+'</button>')
            }
        }

        //set color for close
        function closePopupColor(i, c)
        {
            if(c)
            {
                $("div#"+i).parents('.modal-inner-wrap').find('.modal-header .action-close')
                .append(`<style>.action-close::before{ color: ${c} !important}</style>`);
            }
        }

        //set popup social icon
        function popupSocialIcon(i, s)
        {
            let fb_img = window.customConfig.facebookImage
            let twitter_img = window.customConfig.twitterImage
            let insta_img = window.customConfig.instagramImage
            let linkedin_img = window.customConfig.linkedinImage
            let youtube_img = window.customConfig.youtubeImage

            if(s.follow_facebook_url != '')
            {
                $('div#'+i).append("<a class='social_icon fa-facebook' target='_blank' href='"+s.follow_facebook_url+"'><img src='"+fb_img+"' width='100' height='100' /></a>")
            }
            if(s.follow_twitter_url != '')
            {
                $('div#'+i).append("<a class='social_icon fa-twitter' target='_blank' href='"+s.follow_twitter_url+"'><img src='"+twitter_img+"' width='100' height='100' /></a>")
            }
            if(s.follow_instagram_url != '')
            {
                $('div#'+i).append("<a class='social_icon fa-instagram' target='_blank' href='"+s.follow_instagram_url+"'><img src='"+insta_img+"' width='100' height='100' /></a>")
            }
            if(s.follow_linkedin_url != '')
            {
                $('div#'+i).append("<a class='social_icon fa-linkedin' target='_blank' href='"+s.follow_linkedin_url+"'><img src='"+linkedin_img+"' width='100' height='100' /></a>")
            }
            if(s.follow_youtube_url != '')
            {
                $('div#'+i).append("<a class='social_icon fa-youtube' target='_blank' href='"+s.follow_youtube_url+"'><img src='"+youtube_img+"' width='100' height='100' /></a>")
            }
            $('div#'+i+'>.social_icon img').css({"margin-right": "28px"})
        }

        //get current day and time
        function todayDate()
        {
            let t = new Date()
            let month = t.getMonth()+1
            month = month < 10 ? '0' + month : '' + month
            let date = t.getDate()
            date = date < 10 ? '0' + date : '' + date
            
            t = t.getFullYear() + '-' + month + '-' + date + ' ' + t.getHours() + ":" + t.getMinutes() + ":" + t.getSeconds()
            return t
        }
        
        //create session
        function openPopupSession(pid, a)
        {
            var title = document.title.replace(/ /g,"_").toLowerCase()
            sessionStorage.setItem(pid+'_'+title, a)
            sessionStorage.setItem('activePopup', a)
        }

        //close session
        function closePopupSession(i)
        {
            sessionStorage.removeItem('activePopup')
            $("div#"+i).parents('.modal-popup').next('.modals-overlay').remove()
            $('body').removeClass('_has-modal')
            PopupLoad()
        }

        //add heading and description
        function popupHeading(i,h,d)
        {
            $('div#'+i).append("<a href=''><i class='fa fa-facebook'></i></a>")
            if(h || d)
            {
                if($(i).has("form").length == 0)
                {
                    $(i).prepend("<h1 class='heading'>"+h+"</h1>")
                    $(i).find('h1:first').after("<span class='description'>"+d+"</span>")
                    $('h1.heading').css({ "font-size":"26px", "margin-bottom":"0", "padding":"14px 0 0px 21px" })
                    $('span.description').css({ "display":"flex", "padding":"8px 22px" })
                }else{
                    $(i).find('form').prepend("<h1 class='heading'>"+h+"</h1>")
                    $(i).find('form h1:first').after("<span class='description'>"+d+"</span>")
                }
            }
        }

        //popup alignment
        function alignPopup(i, a)
        {
            if(a)
            {
                $(i+' span.description').css('justify-content', a)
            }else{
                $(i+' span.description').css('justify-content', 'left')
            }
        }
        //close button
        function popupCloseBtn(s, t, c)
        {
            if(s == 1)
            {
                if($('#'+c+' input[type=submit]').length > 0){
                    $("input[type=submit]").before('<button class="'+c+'_close" type="button">'+t+'</button>')
                }else{
                    $('#'+c).append('<button class="'+c+'_close" type="button">'+t+'</button>')
                }
                $('.'+c+'_close').css({"background":"none", "margin":"10px 10px"})
            }
        }
        //another close button
        function popupCloseVideoBtn(t, u, c)
        {
            if(t != null)
            {
                if($('#'+c+' input[type=submit]').length > 0){
                    $("input[type=submit]").before('<a href="'+u+'"><button class="'+c+'_anotherclose" type="button">'+t+'</button></a>')
                }else{
                    $('#'+c).append('<a href="'+u+'"><button class="'+c+'_anotherclose" type="button">'+t+'</button></a>')
                }
            }
        }
        // close(x) button
        function popupClose(s, i)
        {
            if(s == 0)
            {
                $("div#"+i).parents('.modal-inner-wrap').find('.modal-header .action-close').remove()
            }
        }
        //add hidden field
        function popupLayoutType(i, t)
        {
            let tn = t.toLowerCase().replace(/ /g,"_");
            $("input[type=submit], button[type=submit]").after('<input type="hidden" name="popup_name" value="'+tn+'" />')
            $("input[value='"+tn+"']").after('<input type="hidden" id="tid" value="'+i+'" />')
        }

        //add submit button value
        function popupSubmit(t, i)
        {
            if(t){
                $("input[type=submit], button[type=submit]").val(t)
            }else{
                $("input[type=submit], button[type=submit]").val('Submit')
            }

            $("#"+i+" input[type=submit]").css({"padding":"7px 15px", "border-radius":"3px", "font-size":"1.4rem", "margin":"10px 10px", "border":"1px solid #ccc"})
        }

        //event for close popup
        function closePopup(bi, pi)
        {
            $(bi).click(function(){
                $(pi).modal('closeModal')
            });
        }

        //open popup on availablity
        function showPopupAvail(a, b, i,o)
        {
            if(a.popup_avail == 1){
                $(window).scroll(function() {
                    if(100 * $(this).scrollTop() / ($(document).height() - $(window).height()) >= a.per_top_scroll)
                    {
                        $(i).modal(o).modal('openModal')
                    }
                });
            }else if(a.popup_avail == 5)
            {
                $(document).on('click', '.'+a.match_class_css, function(){
                    $('.modal-popup').removeClass(b.popup_animation_exit + '  animated')
                    $(i).modal(o).modal('openModal')
                })
            }else if(a.popup_avail == 6)
            {
                $(document).on('click', '#'+a.match_id, function(){
                    $('.modal-popup').removeClass(b.popup_animation_exit + '  animated')
                    $(i).modal(o).modal('openModal')
                })
            }
        }

        //show popup video
        function popupvideo(dv, v, i)
        {
            let width = $("div#"+i).parents('.modal-popup').width()
            if(dv)
            {
                if($('div#'+i).has("form").length == 0)
                {
                    $('div#'+i).append('<video width="'+width+'" height="500" controls><source src="'+dv+'" type="video/mp4">Your browser does not support the video tag.</video>')
                }else{
                    $('div#'+i).find('form span.description').after('<video width="'+width+'" height="500" controls><source src="'+dv+'" type="video/mp4">Your browser does not support the video tag.</video>')
                }
            }

            if(v)
            {
                if($('div#'+i).has("form").length == 0)
                {
                    $('div#'+i).append('<video width="'+width+'" height="500" controls><source src="'+v+'" type="video/mp4">Your browser does not support the video tag.</video>')
                }else{
                    $('div#'+i).find('form span.description').after('<video width="'+width+'" height="500" controls><source src="'+v+'" type="video/mp4">Your browser does not support the video tag.</video>')
                }
            }
        }

        //popup frequency
        function popupFrequency(f, c)
        {
            if(f == 3)
            {
                if($.cookie(c) == null)
                {
                    $.cookie(c, 'one_day', { path: '/', expires: 24 * 60 * 60 * 1000 });
                }
            }
            if(f == 4)
            {
                if($.cookie(c) == null)
                {
                    $.cookie(c, 'one_time', { path: '/', expires: 30 * 24 * 60 * 60 * 1000 });
                }
            }

            if(f == 0 || f == 1 && $.cookie(c) != null)
            {
                $.cookie(c, null, { path: '/' });
            }
        }

        $('#popup-form-area').find('input').prop('required', true);
    
        
        return Component.extend({
            // defaults: {
            //     template: 'Webkul_Popup/templatePopup'
            // },
            postPopup: ko.observable(),
            errorMessage: ko.observable(''),

            initialize: function()
            {
                this._super();
                this.postPopup(customData)
                this.savePopup(this.setPopupDataUrl)
                this.getDynamicId()
            },
            savePopup: function(popupUrl)
            {
                $("#popup-form-area").submit(function(event){
                    event.preventDefault()
                    $("body").trigger('processStart');
                    $.ajax({
                        url : window.BASE_URL+"popup/index/endPopupStatus",
                        data : {'click':1, 'popup_id': $('#tid').val()},
                        type : 'post',
                        success: function (response) {
                            console.log(response)
                        }
                    });
                    $.ajax({
                        type: 'POST',
                        url: popupUrl,
                        data: $('#popup-form-area').serialize()
                    }).done(function(res) {
                        if (res.error == false) {
                            sessionStorage.setItem('popup_visit', 'ok')
                            $('body').trigger('processStop');
                            $("form").trigger("reset");
                        }else{
                            this.errorMessage(res.message);
                            $("body").trigger('processStop');
                        }
                    }).fail(function(res) {
                        this.errorMessage(res.message);
                        $("body").trigger('processStop');
                    })
                })
            },
            getDynamicId: function()
            {
                if(customData.popupInfo != undefined){
                    customData.popupInfo.forEach(function(name) {
                        return name.template_name.toLowerCase().replace(/\s/g, '_')
                    })
                }
            }
        });
    }
);
