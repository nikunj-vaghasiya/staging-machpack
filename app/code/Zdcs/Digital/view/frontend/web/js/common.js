require(['jquery','digital/homebanner'], function($) {
    var globalWidthVar = jQuery(window).width(),
        globalHeightVar = jQuery(window).height();

    jQuery(document).ready(function() {
        var url = window.location.href,
        urlRegExp = new RegExp(url.replace(/\/$/, '') + "$");

        scrollToTop();
        addStickyClass();

        /* Search */
        jQuery('span.action.search').click(function(e){
            jQuery('html').toggleClass('search-open');
        });
        /* Search */

        if (globalWidthVar <= 1023) {
            jQuery('.footer_content .footer_links .f_box h3').click(function() {
                var closest_ele = jQuery(this).closest('.f_box');
                closest_ele.siblings().removeClass('active');
                closest_ele.toggleClass('active');
                closest_ele.siblings().find('.f_links').slideUp();
                closest_ele.find('.f_links').slideToggle();
            });
        }

        jQuery(function() {
            /* Footer links Active Class start */
            jQuery('.f_box .f_links li a').each(function() {
                if (urlRegExp.test(this.href.replace(/\/$/, ''))) {
                    jQuery(this).parents('li').addClass('active');
                }
            });
            /* Footer links Active Class end */
        });

        /* Reset Body Class Start */
        if (jQuery('html').hasClass('no-touch')) {
            jQuery(document).click(function(e) {
                reset_element(e);
            });
        } else {
            jQuery('body').on('touchend click', function(e) {
                reset_element(e);
            });
        }
        /* Reset Body Class End */

        /*** Add Body Class ***/
        var isTouchDevice = 'ontouchstart' in document.documentElement;
        if (isTouchDevice) {
            jQuery('html').addClass('touch').removeClass('no-touch');
        } else {
            jQuery('html').addClass('no-touch').removeClass('touch');
        }

        /* selected class in menu for ipad start */
        if (jQuery(window).width() >= 1024) {
            jQuery('.navigation > ul > li.parent.level-top').each(function() {
                jQuery(this).click(function() {
                    jQuery(this).delay(300).addClass('selected');
                    jQuery(this).siblings().removeClass('selected');
                });
            });
            jQuery('.navigation > ul > li.parent.level-top > div > div > ul > li.level1.parent').each(function() {
                jQuery(this).click(function() {
                    jQuery(this).delay(300).addClass('selected');
                    jQuery(this).siblings().removeClass('selected');
                });
            });
            jQuery('.navigation > ul > li.parent.level-top > div > div > ul > li.level1 > ul > li.level2.parent').each(function() {
                jQuery(this).click(function() {
                    jQuery(this).delay(300).addClass('selected');
                    jQuery(this).siblings().removeClass('selected');
                });
            });
        }
        /* selected class in menu for ipad end */

        jQuery('.navigation > ul > li.level0.parent').hover(
             function(){
                jQuery('body').addClass('menu_active');
             },
             function(){
                jQuery('body').removeClass('menu_active');
        });

        /* mobile menu toggle start */
        if(jQuery(window).width() <= 1023){
             jQuery('.navigation ul.level0').closest('li.parent').prepend('<span class="level0-ico-corner"></span>');
            jQuery('.navigation ul.level1').closest('li.parent').prepend('<span class="level1-ico-corner"></span>');
            jQuery('.navigation ul.level2').closest('li.parent').prepend('<span class="level2-ico-corner"></span>');

            jQuery.each(jQuery(".navigation > ul > li > span.level0-ico-corner"), function(index, value) {
                jQuery(this).bind('click touchend', function(e) {
                    if (jQuery(this).parent("li").children("div").length) {
                        jQuery(this).parent("li").siblings().find(".level0.submenu").slideUp(500, "swing");
                        jQuery(this).parent("li").siblings().find(".level1.submenu").slideUp(500, "swing");
                        jQuery(this).parent("li").siblings().find(".level1-ico-corner").removeClass('ui-state-active');
                        jQuery(this).parent("li").siblings().find(".level0-ico-corner").removeClass('ui-state-active');
                        jQuery(this).parent("li").find(".level0.submenu").slideToggle("slow");
                        jQuery(this).toggleClass("ui-state-active");
                        e.stopPropagation();
                        return false;
                    }
                });
            });

            jQuery.each(jQuery(".navigation > ul > li > div > div >  ul > li > span.level1-ico-corner"), function(index, value) {
                jQuery(this).bind('click touchend', function(e) {
                    if (jQuery(this).parent("li").children("ul").length) {
                        jQuery(this).parent("li").siblings().find(".level1.submenu").slideUp(500, "swing");
                        jQuery(this).parent("li").siblings().find(".level1-ico-corner").removeClass('ui-state-active');
                        jQuery(this).parent("li").find(".level1.submenu").slideToggle("slow");
                        jQuery(this).toggleClass("ui-state-active");
                        e.stopPropagation();
                        return false;
                    }
                });
            });

            jQuery.each(jQuery(".navigation > ul > li > div > div >  ul > li > ul > li > span.level2-ico-corner"), function(index, value) {
                jQuery(this).bind('click touchend', function(e) {
                    if (jQuery(this).parent("li").children("ul").length) {
                        jQuery(this).parent("li").siblings().find(".level2.submenu").slideUp(500, "swing");
                        jQuery(this).parent("li").siblings().find(".level2-ico-corner").removeClass('ui-state-active');
                        jQuery(this).parent("li").find(".level2.submenu").slideToggle("slow");
                        jQuery(this).toggleClass("ui-state-active");
                        e.stopPropagation();
                        return false;
                    }
                });
            });

            jQuery('.navigation li > a').on('click',function(e) {
                if (jQuery(this).attr('href') != '') {
                    e.preventDefault();
                    window.location.href = jQuery(this).attr('href');
                    e.stopImmediatePropagation();
                    return false;
                }
            });

            jQuery('.menu-close-btn').on('click',function() {
                jQuery('html').removeClass("nav-before-open nav-open");
                jQuery('.level0-ico-corner').removeClass('ui-state-active');
                jQuery('.level1-ico-corner').removeClass('ui-state-active');
            });

            jQuery('.navigation .nav-mob-close').on('click', function(){
                jQuery('.level0-ico-corner').removeClass('ui-state-active');
            });
            jQuery('.nav-sections-items .section-item-title').on('click',function() {
                jQuery('.level0-ico-corner').removeClass('ui-state-active');
            });
        }
        /* mobile menu toggle end */

        /* Active first submenu */
        jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li.level1').hover(
            function(){
                if(jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li').hasClass('active') ||
                    jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li').hasClass('has-active') ||
                    jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li').hasClass('active-menu'))
                {
                    jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li.level1').removeClass('active-menu');
                }
                });
            var defaultActive = true;
            var firstLevelActive = false;
            if (jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li.level1').find('li.level1').length)
            {
                jQuery(this).find('li.level1').each(function(i, e)
                {
                    if (urlRegExp.test(jQuery(e).find('a:first').attr('href').replace(/\/$/, '')))
                    {
                        defaultActive = false;
                        firstLevelActive = true;
                        jQuery(e).addClass('active-menu');
                    }
                    else{
                        defaultActive = true;
                        firstLevelActive = false;
                        jQuery(e).removeClass('active-menu');
                    }
                });
            }
            jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li.level1').hover(
            function(){
                if (!jQuery(this).hasClass('active-menu'))
                {
                    jQuery(this).addClass('active-menu');
                }
            },
            function(){
                    jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li.level1.parent:first').removeClass('active-menu');
                    jQuery(this).removeClass('active-menu');
            });
            jQuery('.navigation > ul > li.level0.first.parent').hover(
            function(){
                if(jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li').hasClass('has-active'))
                    {
                        //jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li.level1.parent:first').removeClass('active-menu');
                        jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li.level1.parent.has-active').addClass('active-menu');
                    }
                jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li > a').each(function() {
                    defaultActive = false;
                    if (urlRegExp.test(this.href.replace(/\/$/, '')))
                    {
                        defaultActive = false;
                        jQuery(this).parent('li').addClass('active-menu');
                    }
                    else if((!jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li').hasClass('active')) &&
                        (!jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li').hasClass('has-active'))){
                        jQuery(this).parent('li').removeClass('active-menu');
                        jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li.level1.parent:first').addClass('active-menu');
                    }
                });
            });

             jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li.level1 > ul > li.has-active').addClass('active-menu');

            jQuery(function() {
                var url = window.location.href,
                    urlRegExp = new RegExp(url.replace(/\/$/, '') + "$");
                jQuery('.page-wrapper .panel ul li a').each(function() {
                    if (urlRegExp.test(this.href.replace(/\/$/, ''))) {
                        jQuery(this).parent('li').addClass('active');
                    }
                });
            });

            jQuery(function() {
                var url = window.location.href,
                    urlRegExp = new RegExp(url.replace(/\/$/, '') + "$");
                jQuery('.nav-sections-item-content .navigation ul li.custom-menu a').each(function() {
                    if (urlRegExp.test(this.href.replace(/\/$/, ''))) {
                        jQuery(this).parent('li').addClass('active');
                    }
                });
            });

            jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li.level1.view-all').hover(
            function(){
                jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li.level1.view-all').removeClass('active-menu');
                jQuery('.navigation > ul > li.level0.parent > div.submenu-outer > div > ul > li.level1.first.parent').addClass('active-menu');
            });
        /* Header Menu Active Class end */

        if($(document).width() <= 1023) {
            if($(".footer.content .footer_top").length){
                jQuery('div.footer-info-main-inner').addClass('owl-carousel');
                jQuery(".footer-info-main-inner").owlCarousel({
                    nav:false,
                    dots:false,
                    smartSpeed:1500,
                    margin:12,
                    lazyLoad:1,
                    autoplay: true,
                    loop: true,
                      responsive:{
                          0:{
                            items:1,
                            dots:false,
                          },
                          360:{
                            items:1,
                            margin:10,
                            dots:false,
                          },
                          639:{
                            items:2,
                            margin:10,
                              dots:false,
                          },
                          768:{
                            items:3,
                            margin:10,
                            dots:false,
                          },
                          1025:{
                              items:5,
                              margin:12,
                          },
                      }
                });
            }
        }

        if($(document).width() <= 1023) {
            if($(".about-main-banner-section .services-main").length){
                jQuery('div.choose-content-box.about-us').addClass('owl-carousel');
                jQuery(".choose-content-box.about-us").owlCarousel({
                    nav:false,
                    dots:false,
                    smartSpeed:1500,
                    margin:12,
                    lazyLoad:1,
                    autoplay: true,
                    loop: false,
                      responsive:{
                          0:{
                            items:1,
                            dots:false,
                          },
                          360:{
                            items:2,
                            margin:10,
                            dots:false,
                          },
                          639:{
                            items:2,
                            margin:10,
                              dots:false,
                          },
                          768:{
                            items:3,
                            margin:10,
                            dots:false,
                          },
                          1025:{
                              items:5,
                              margin:12,
                          },
                      }
                });
            }
        }
    });

    function scrollToTop() {
        jQuery(window).scroll(function() {
            if (jQuery(this).scrollTop() > 100) {
                jQuery('.scrollToTop').fadeIn();
            } else {
                jQuery('.scrollToTop').fadeOut();
            }
        });
        if (jQuery(this).scrollTop() > 100) {
            jQuery('.scrollToTop').fadeIn();
        } else {
            jQuery('.scrollToTop').fadeOut();
        }

        jQuery('.scrollToTop').click(function() {
            jQuery('html, body').animate({
                scrollTop: 0
            }, 500);
            return false;
        });
    }

    /* stickey header start */
    function addStickyClass(){
        if(jQuery(window).width() >= 768){
            jQuery(window).scroll(function (event) {
                var headerheight=parseInt(jQuery('header').height());
                if(jQuery(window).scrollTop() > headerheight) {
                    jQuery('body ,header').addClass('header-sticky');
                }else{
                    jQuery('body ,header').removeClass('header-sticky');
                }
            });
        } else{
            if(jQuery(this).scrollTop() > 40){
                jQuery(".header-top-main").addClass('sticky');
            } else {
                jQuery(".header-top-main").removeClass('sticky');
            }
        }
    }
    /* stickey header end */

    function qtyUpAndDown(element, action, configar) {
        var currentValue = jQuery(element).parent().find("input.qty").val();
        var newValue = 1;
        if (action == '+') {
            newValue = parseFloat(currentValue) + 1;
        }
        if (action == '-') {
            if (currentValue > 2) {
                newValue = parseFloat(currentValue) - 1;
            } else {
                newValue = 1;
            }
        }
        jQuery(element).parent().find("input.qty").val(newValue);
        jQuery(element).parent().find("input.qty").attr('value', newValue);

        if (jQuery(element).parent().next(".update-cart-item").length) {
            jQuery(element).parent().next(".update-cart-item").show();
        }
    }

    function reset_element(e) {

        if (jQuery(e.target).closest('.minicart-wrapper').length == 0 && jQuery('body').hasClass('showcart')) {
            jQuery('body').removeClass('showcart');
        }

        if (jQuery(e.target).closest('.nav-sections').length == 0 && jQuery('html').hasClass("nav-open")) {  
            jQuery('html').removeClass("nav-open nav-before-open");
            jQuery('.level0-ico-corner').removeClass('ui-state-active');
            jQuery('.level1-ico-corner').removeClass('ui-state-active');
            jQuery('.level2-ico-corner').removeClass('ui-state-active');
        }
        
        if (jQuery(e.target).closest('span.action.search').length == 0 &&  jQuery(e.target).closest('.block.block-search').length == 0 && jQuery('html').hasClass('search-open')) {
            jQuery('html').removeClass('search-open');
        }
    }
});