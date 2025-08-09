<?php

add_action('wp_enqueue_scripts', 'assets_enqueue');

function assets_enqueue()
{
    wp_enqueue_script('jquery', get_assets_dir('js/jquery-3.7.1.min.js'));
    wp_enqueue_script('bootstrap-js', get_assets_dir('js/bootstrap.bundle.min.js'));
    wp_enqueue_script('owl-js', get_assets_dir('js/owl.carousel.min.js'));
    wp_enqueue_script('magnific-js', get_assets_dir('js/jquery.magnific-popup.min.js'));
    wp_enqueue_script('custom-js', get_assets_dir('js/script.js'));
    

    wp_enqueue_style('bootstrap-css', get_assets_dir('css/bootstrap.min.css'));
    wp_enqueue_style('owl-css', get_assets_dir('css/owl.carousel.min.css'));
    wp_enqueue_style('owl-theme-css', get_assets_dir('css/owl.theme.default.min.css'));
    wp_enqueue_style('magnific-css', get_assets_dir('css/magnific-popup.css'));
    wp_enqueue_style('custom-css', get_assets_dir('css/style.css'));
}

