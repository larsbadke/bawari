
// -------------------------------------------------- //
// --------------- Navigation ----------------------- //
// -------------------------------------------------- //

jQuery(document).ready(function () {

    var showNavBtn = jQuery('#navBtn');
    var menuHeader = jQuery('#menu-header-menu');

    showNavBtn.click(function () {

        if(menuHeader.is(":visible")){
            hideMenu();
        }else{
            showMenu();
        }
    });

    jQuery(document).on('click', 'a.smooth', function (event) {

        event.preventDefault();
        var that = jQuery(this);
        var padding = 0;

        jQuery('html, body').animate({
            scrollTop: jQuery(that.attr('href')).offset().top - padding
        }, 750);

    });


    function showMenu() {
        var menuHeader = jQuery('#menu-header-menu');
        var showNavBtn = jQuery('#navBtn');
        showNavBtn.find('svg').removeClass('fa-bars').addClass('fa-xmark');
        menuHeader.show();
    }

    function hideMenu() {
        var menuHeader = jQuery('#menu-header-menu');
        var showNavBtn = jQuery('#navBtn');
        showNavBtn.find('svg').addClass('fa-bars').removeClass('fa-xmark');
        menuHeader.hide();
    }

});

jQuery(document).ready(function (){
    var swiper = new Swiper('#stimmen .swiper-container', {
        loop: true,
        slidesPerView: 1,
        autoplay: {
            delay: 7000,
        },
        spaceBetween: 20,
        pagination: {
            el: '.swiper-pagination',
            dynamicBullets: false,
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
});