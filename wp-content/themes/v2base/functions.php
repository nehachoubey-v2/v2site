<?php
/**
 * V2base functions and definitions
 * */
add_action('after_setup_theme', function () {

    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    add_theme_support('custom-logo');
    add_theme_support('title-tag');

});
