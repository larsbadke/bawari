<div id="leistungen">
    <div class="container container-small">
        <div class="h4">Übersicht</div>
        <h2>Unsere Leistungen</h2>
        <div class="row">
            <?php foreach (get_field('leistungen') as $leistung): ?>
                <div class="col-lg-3 col-md-6 leistung">
                    <a href="<?php echo get_permalink($leistung['seite']->ID); ?>">
                        <img class="w-100" src="<?php echo $leistung['bild']['url']; ?>" alt="<?php echo $leistung['seite']->post_title; ?>">
                        <span class="title"><?php echo $leistung['seite']->post_title; ?></span>
                        <img class="arrow" src="/wp-content/themes/bawari/images/Pfeil_Leistungen.svg">
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>