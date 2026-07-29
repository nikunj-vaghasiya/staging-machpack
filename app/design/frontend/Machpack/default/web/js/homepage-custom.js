define(['jquery','digital/homebanner',], function($) {
    jQuery(document).ready(function() {
        if($(".cms-index-index .homebanner .digital-homebanner-main").length){
            jQuery(".homebanner .digital-banner").owlCarousel({
                nav: true,
                dots: true,
                lazyLoad: false,
                loop: true,
                autoplay: true,
                autoplayTimeout: 9000,
                smartSpeed:1500,
                responsive: {
                    0: {
                        items: 1,
                        dots: true,
                        autoplay: false,
                    },
                    360: {
                        items: 1,
                        dots: true,
                        autoplay: false,
                    },
                    479: {
                        items: 1,
                        autoplay: false,
                    },
                    768: {
                        items: 1,
                        autoplay: false,
                    },
                    1024: {
                        items: 1,
                        autoplay: true,
                        autoplayTimeout: 9000,
                    }
                }
            });
        }

        if($(".cms-index-index .machpack-popular-product").length){
            jQuery(".products.list.items.product-items.machpack-products").owlCarousel({
                nav:false,
                dots:false,
                smartSpeed:1500,
                margin:20,
                lazyLoad:1,
                autoplay: false,
                loop: false,
                responsive:{
                  0:{
                    items:1,
                    nav:false,
                    dots:true,
                  },
                  361:{
                    items:2,
                    margin:10,
                    nav:false,
                    dots:true,
                  },
                  640:{
                    items:3,
                    margin:10,
                    nav:false,
                    dots:true,
                  },
                  768:{
                    items:4,
                    margin:10,
                    nav:false,
                    dots:true,
                  },
                  1200:{
                    items:5,
                    margin:12,
                    dots:true,
                  },
                }
            });

            setInterval(function(){
                    if(jQuery('.page.messages').length
                        && jQuery('.page.messages').is(':visible')
                        && jQuery('.page.messages .messages').is(':visible')
                        && jQuery('.page.messages .messages .message').length
                    ) {
                        jQuery('.cms-home').addClass('active');
                        jQuery('.page.messages').on("click",function(){
                            jQuery(this).hide();
                        });
                    } else {
                        jQuery('.cms-home').removeClass('active');
                    }
              },1500);
        }

        /*if ($(document).width() <= 1100) {*/
            if ($(".cms-index-index .machpack-feature-product").length) {
                /*jQuery(".products.list.items.product-items.featured-products").addClass('owl-carousel');*/
                jQuery(".products.list.items.product-items.featured-products").owlCarousel({
                    nav:false,
                    dots:false,
                    smartSpeed:1500,
                    margin:20,
                    lazyLoad:1,
                    autoplay: false,
                    loop: false,
                      responsive:{
                          0:{
                            items:1,
                            nav:false,
                            dots:true,
                          },
                          361:{
                            items:2,
                            margin:10,
                            nav:false,
                            dots:true,
                          },
                          640:{
                            items:3,
                            margin:10,
                            nav:false,
                            dots:true,
                          },
                          768:{
                            items:4,
                            margin:10,
                            nav:false,
                            dots:true,
                          },
                          1200:{
                            items:5,
                            margin:12,
                            dots:true,
                          },
                      }
                });
            }
        /*}*/

        if($(".cms-index-index .bare-list").length){
            if($(document).width() <= 1649) {
                    jQuery('div.bare-list').addClass('owl-carousel');
                    jQuery("div.bare-list").owlCarousel({
                        lazyLoad:false,
                        navigation:0,
                        dots:1,
                        margin:10,
                        loop: true,
                        autoplay: true,
                        responsive:{
                            0:{
                                items:2
                            },
                            480:{
                                items:2,
                                margin:10,
                            },
                            481:{
                                items:3,
                                margin:10,
                            },
                            767:{
                                items:4,
                                margin:10,
                            },
                            1649:{
                                items:6,
                                margin:10,
                            },
                        }
                    });
                } else{
                    jQuery('div.bare-list').removeClass('owl-carousel');
            }
        }

        if($(".cms-index-index .testimonials .digital-testimonials").length){
            jQuery(".testimonials .digital-testimonials").owlCarousel({
                nav: true,
                dots: false,
                lazyLoad:false,
                loop: false,
                autoplay: false,
                autoplayTimeout: 9000,
                smartSpeed:1500,
                responsive:{
                    0:{
                        items:1
                    },
                    360:{
                        items:1
                    },
                    639:{
                        items:1
                    },
                    768:{
                        items:2
                    },
                    1649:{
                        items:3
                    },    
                }
            });
        }

        /*if($(document).width() <= 1100) {
            if($(".cms-index-index .footer_top").length){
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
                            items:2,
                            margin:10,
                            dots:false,
                          },
                          639:{
                            items:3,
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
        }*/

        if($(document).width() <= 1023) {
            if($(".cms-index-index .browse_category").length){
                jQuery('div.browse-category').addClass('owl-carousel');
                jQuery(".browse-category").owlCarousel({
                    nav:false,
                    dots:false,
                    smartSpeed:1500,
                    margin:10,
                    lazyLoad:1,
                    autoplay: true,
                    loop: true,
                      responsive:{
                          0:{
                            items:1,
                          },
                          360:{
                            items:1,
                          },
                          639:{
                            items:2,
                            margin:10,
                          },
                          1023:{
                              items:3,
                              margin:10,
                          },
                      }
                });
            }
        }   
    });
});