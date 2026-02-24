<?php
function acf_hero_before_content() {

    if ( ! is_single() || get_post_type() !== 'post' ) {
        return;
    }

    $bg = get_field('hero_background');
    if ( empty($bg) || !isset($bg['url']) ) {
        return;
    }

    $title = get_field('hero_title') ?: get_the_title();
    $subtitle = get_field('hero_subtitle');

    echo '<section class="acf-hero" style="background-image:url('. esc_url($bg['url']) .')">';
    echo '<div class="acf-hero-inner">';
    echo '<h1>'. esc_html($title ) .'</h1>';

    if ($subtitle) {
        echo '<p class="acf-hero-subtitle">'. esc_html($subtitle) .'</p>';
    }

    echo '</div></section>';
}

add_action( 'astra_primary_content_top', 'acf_hero_before_content' );
