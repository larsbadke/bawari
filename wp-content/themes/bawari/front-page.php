<?php get_header(); ?>

<?php get_template_part('template-parts/content', 'header'); ?>


<?php $group = get_field('intro'); ?>

    <div id="intro">
        <div class="container container-small">
            <?php if ($value = $group['preline']): ?>
                <h4><?php echo $value; ?></h4>
            <?php endif; ?>
            <div class="row">
                <div class="col-lg-6">
                    <?php if ($value = $group['headline']): ?>
                        <h1 class="h2"><?php echo $value; ?></h1>
                    <?php endif; ?>
                </div>
                <div class="col-lg-6 mt-4 mt-lg-0 pt-2">
                    <?php if ($value = $group['content']): ?>
                        <?php echo $value; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php get_template_part('template-parts/content', 'informationen'); ?>

<?php get_template_part('template-parts/content', 'leistungen'); ?>

    <div class="container container-big">
        <hr class="brand">
    </div>

<?php $group = get_field('impfen'); ?>

    <div id="impfen">
        <div class="container container-small">
            <?php if ($value = $group['preline']): ?>
                <h4><?php echo $value; ?></h4>
            <?php endif; ?>
            <?php if ($value = $group['headline']): ?>
                <h2 class="mb-4"><?php echo $value; ?></h2>
            <?php endif; ?>
            <div class="row">
                <div class="col-lg-4">
                    <?php if ($value = $group['bild']): ?>
                        <img class="w-100" style="max-width: 400px"
                             src="<?php echo $value['url']; ?>" alt="">
                    <?php endif; ?>
                </div>
                <div class="col-lg-8 d-flex align-items-center mt-4 mt-lg-0">
                    <div>
                        <?php if ($value = $group['content']): ?>
                            <?php echo $value; ?>
                        <?php endif; ?>
                        <?php if ($value = $group['link']): ?>
                            <div>
                                <a href="<?php echo $value['url']; ?>"
                                   class="brand-btn brand-btn-reverse mt-3"><?php echo $value['title']; ?></a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>


<?php get_template_part('template-parts/content', 'stimmen'); ?>

<?php $group = get_field('aktuelles'); ?>

    <div id="aktuelles">
        <div class="container container-small">
            <div class="row">
                <div class="col-lg-6">
                    <?php if ($value = $group['bild']): ?>
                        <img class="w-100"
                             src="<?php echo $value['url']; ?>" alt="">
                    <?php endif; ?>
                </div>
                <div class="col-lg-6 mt-4 mt-lg-0">
                    <?php if ($value = $group['preline']): ?>
                        <h4><?php echo $value; ?></h4>
                    <?php endif; ?>
                    <?php if ($value = $group['headline']): ?>
                        <h2 class="mb-4"><?php echo $value; ?></h2>
                    <?php endif; ?>
                    <?php if ($value = $group['content']): ?>
                        <?php echo $value; ?>
                    <?php endif; ?>
                    <?php if ($value = $group['link']): ?>
                        <div>
                            <a href="<?php echo $value['url']; ?>"
                               class="brand-btn brand-btn-reverse mt-3"><?php echo $value['title']; ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container container-big">
        <hr class="brand">
    </div>

<?php $group = get_field('weg_zu_uns'); ?>

    <div id="weg">
        <div class="container container-small">
            <div class="row">
                <div class="col-lg-8 order-lg-2">
                    <?php if ($value = $group['bild']): ?>
                        <img class="w-100"
                             src="<?php echo $value['url']; ?>" alt="">
                    <?php endif; ?>
                </div>
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <?php if ($value = $group['preline']): ?>
                        <h4><?php echo $value; ?></h4>
                    <?php endif; ?>
                    <?php if ($value = $group['headline']): ?>
                        <h2 class="mb-4"><?php echo $value; ?></h2>
                    <?php endif; ?>
                    <?php if ($value = $group['content']): ?>
                        <?php echo $value; ?>
                    <?php endif; ?>
                    <?php if ($value = $group['link']): ?>
                        <div>
                            <a href="<?php echo $value['url']; ?>"
                               class="brand-btn brand-btn-reverse mt-3"><?php echo $value['title']; ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php get_footer(); ?>