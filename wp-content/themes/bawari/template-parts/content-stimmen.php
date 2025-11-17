<?php if($feedback = get_field('feedback', 'option')):  ?>
<div id="stimmen">
    <div class="container container-big">
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <?php foreach ($feedback as $single): ?>
                    <div class="swiper-slide">
                        <?php echo $single['stimme']; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</div>

    <script>
        var swiper = new Swiper('#stimmen .swiper-container', {
            loop: true,
            slidesPerView: 1,
            autoplay: {
                delay: 4000,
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
    </script>
    <style>

        #stimmen{
            padding: 0;
        }

        #stimmen .swiper-container{
            height: auto;
            padding-bottom: 50px;
        }

        #stimmen strong, #stimmen p{
            color: white;
        }

        #stimmen .swiper-slide{
            padding-left: 100px;
            padding-right: 100px;
            position: relative;
            padding-top: 30px;
            padding-bottom: 30px;
        }

        #stimmen .swiper-pagination-bullet {
            width: 15px;
            height: 15px;
            background: #FFF;
            opacity: 1;
        }

        #stimmen .swiper-pagination-bullet-active {
            opacity: 1;
            background: #f07e12;
        }

        #stimmen .swiper-slide:before{
            width: 46px;
            height:46px;
            content: " ";
            position:absolute;
            bottom:0px;
            left:30px;
            background-image: url("/wp-content/themes/toussaint/images/quote_icon_2.png");
            background-size: contain;
            background-repeat: no-repeat;
        }

        #stimmen .swiper-slide:after{
            width: 46px;
            height:46px;
            content: " ";
            position:absolute;
            top:-0px;
            right:30px;
            background-image: url("/wp-content/themes/toussaint/images/quote_icon_1.png");
            background-size: contain;
            background-repeat: no-repeat;
        }

        /*#stimmen .bg{*/
        /*    position: absolute;*/
        /*    bottom: -120px;*/
        /*    left: 50%;*/
        /*    margin-left: -375px;*/
        /*    width: 750px;*/
        /*    z-index: 1;*/
        /*    text-align: center;*/
        /*    padding: 30px;*/
        /*}*/

        @media (max-width: 776px) {

            #stimmen .swiper-slide {
                padding-left: 30px;
                padding-right: 30px;
                position: relative;
                padding-top: 50px;
                padding-bottom: 30px;
            }

            #stimmen .swiper-slide:before {
                bottom: -25px;
            }

            #stimmen .swiper-slide:after {
                top: 0;
            }
        }

    </style>
<?php endif; ?>