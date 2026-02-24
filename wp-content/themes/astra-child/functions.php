<?php
// Enqueue parent and child styles
function astra_child_enqueue_styles() {
    wp_enqueue_style('astra-parent-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('astra-child-style', get_stylesheet_uri(), ['astra-parent-style']);
}
add_action('wp_enqueue_scripts', 'astra_child_enqueue_styles');

/**
 * Load ACF Blocks
 */
require_once get_stylesheet_directory() . '/inc/acf-blocks.php';

// Set save path for ACF JSON
add_filter('acf/settings/save_json', function($path) {
    $path = get_stylesheet_directory() . '/acf-json';
    return $path;
});

// Set load path for ACF JSON
add_filter('acf/settings/load_json', function($paths) {
    $paths[] = get_stylesheet_directory() . '/acf-json';
    return $paths;
});

require_once get_stylesheet_directory() . '/inc/post-layout.php';

/*add_action( 'astra_entry_before', function() {

    if ( ! is_single() ) {
        return;
    }

    $headline             = get_field('headline');
    $subheadline          = get_field('subheadline');
    $primary_cta_text     = get_field('primary_cta_text');
    $primary_cta_link     = get_field('primary_cta_link');
    $secondary_cta_text   = get_field('secondary_cta_text');
    $secondary_cta_link   = get_field('secondary_cta_link');
    $badge_image          = get_field('highlight_badge_image');
    $background_image     = get_field('background_image');

    if ( ! $headline && ! $background_image ) {
        return;
    }
    ?>

    <section class="acf-hero-banner" style="
        <?php if ( $background_image ) : ?>
            background-image:url('<?php echo esc_url( $background_image['url'] ); ?>');
        <?php endif; ?>
    ">

        <div class="acf-hero-inner">

            <?php if ( $badge_image ) : ?>
                <img class="hero-badge"
                     src="<?php echo esc_url( $badge_image['url'] ); ?>"
                     alt="<?php echo esc_attr( $badge_image['alt'] ); ?>">
            <?php endif; ?>

            <?php if ( $headline ) : ?>
                <h1><?php echo esc_html( $headline ); ?></h1>
            <?php endif; ?>

            <?php if ( $subheadline ) : ?>
                <p class="subheadline"><?php echo esc_html( $subheadline ); ?></p>
            <?php endif; ?>

            <div class="hero-ctas">
                <?php if ( $primary_cta_text && $primary_cta_link ) : ?>
                    <a href="<?php echo esc_url( $primary_cta_link ); ?>" class="btn btn-primary">
                        <?php echo esc_html( $primary_cta_text ); ?>
                    </a>
                <?php endif; ?>

                <?php if ( $secondary_cta_text && $secondary_cta_link ) : ?>
                    <a href="<?php echo esc_url( $secondary_cta_link ); ?>" class="btn btn-secondary">
                        <?php echo esc_html( $secondary_cta_text ); ?>
                    </a>
                <?php endif; ?>
            </div>

        </div>
    </section>

<?php
});*/

