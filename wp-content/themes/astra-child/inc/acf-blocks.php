<?php
// Exit if accessed directly
if ( ! defined('ABSPATH') ) {
    exit;
}

add_action('acf/init', 'register_acf_blocks');
function register_acf_blocks() {

    if ( ! function_exists('acf_register_block_type') ) {
        return;
    }

    // Hero Banner
    acf_register_block_type([
        'name'            => 'hero-banner',
        'title'           => __('Hero Banner'),
        'description'     => __('Hero section with background image and CTA'),
        'render_template' => get_template_directory() . '/template-parts/blocks/hero-banner.php',
        'category'        => 'layout',
        'icon'            => 'cover-image',
        'keywords'        => ['hero', 'banner'],
        'supports'        => [
            'align'  => ['full'],
            'anchor' => true,
        ],
    ]);

    // Future blocks go here
}
