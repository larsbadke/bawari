<?php

$image = get_field('header_bild');

?>

<?php if ($image) : ?>

    <style>
        .lb-header-image {
            background: url('<?php echo $image['url']; ?> ');
            height: 550px;
            background-size: cover;
            background-position: center center;
            position: relative;
        }

        .lb-header-image .text{
            position: absolute;
            top: 50%;
            max-width: 350px;
            transform: translateY(-50%);
            color: white;
        }

        .lb-header-image .text p,
        .lb-header-image .text .h1,
        .lb-header-image .text h1{
            color: white;
        }

         .lb-header-image .text .h1,
         .lb-header-image .text h1{
            font-weight: 300;
             font-style: italic;
        }

        .lb-header-image .header_link{
             margin-top: 5px;
         }
    </style>

    <div class="lb-header-image">
        <div class="container container-big" style="position:relative; height: 100%">
            <div class="text">
                <?php echo get_field('header_content'); ?>
                <?php if($link = get_field('header_link')): ?>
                    <a class="header_link brand-btn" href="<?php echo $link['url']; ?>"><?php echo $link['title']; ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php endif; ?>


