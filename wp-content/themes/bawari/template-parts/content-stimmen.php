<?php if ($feedback = get_field('feedback', 'option')): ?>
    <div id="stimmen">
        <div class="container container-big">
            <div class="slider">
                <div class="mb-2 text-center">DAS SAGEN UNSERE PATIENTEN</div>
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
    </div>
<?php endif; ?>