<?php
/**
 * The template for displaying the header
 *
 * Displays all of the head element and everything up until the "site-content" div.
 *
 * @package WordPress
 * @subpackage Twenty_Sixteen
 * @since Twenty Sixteen 1.0
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="http://gmpg.org/xfn/11">
	<?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
        <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<?php endif; ?>
	<?php wp_head(); ?>
    <style>
        html {
            margin-top: 0 !important;
        }

        #wpadminbar{
            display: none;
        }
    </style>
</head>
<body <?php post_class((is_front_page()) ? 'front_page' : ''); ?>>
<div id="page">
    <header id="main-header">
        <div id="top_bar">
            <div class="container container-big">
                <?php wp_nav_menu( array(
                    'theme_location' => 'top-menu',
                    'menu_class'     => 'top-menu'
                ) );
                ?>
            </div>
        </div>
        <div class="container container-big" style="position: relative">
            <div class="nav_wrapper">
                <a href="/" id="logo">
                    <img src="/wp-content/themes/bawari/images/Logo_Bawari.svg">
                </a>
                <?php wp_nav_menu( array(
                    'theme_location' => 'header-menu',
                    'menu_class'     => 'header-menu'
                ) );
                ?>
                <a id="phone_ctr" href="tel:0049221734662">
                    <img style="height: 30px; margin-right: 7px" src="/wp-content/themes/bawari/images/Icon_Telefon.svg">
                    <span>
                        0221 - 734 662
                    </span>
                </a>
                <div id="navBtn">
                    <i id="showNavBtn" class="fa fa-bars"></i>
                </div>
            </div>
        </div>
    </header>
