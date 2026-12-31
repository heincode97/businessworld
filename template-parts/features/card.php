<?php
// template part: corporate card
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args       = isset( $args ) && is_array( $args ) ? $args : array();
$title      = ! empty( $args['title'] ) ? $args['title'] : get_the_title();
$url        = ! empty( $args['url'] ) ? $args['url'] : get_permalink();
$excerpt    = ! empty( $args['excerpt'] ) ? $args['excerpt'] : get_the_excerpt();
$image_url  = ! empty( $args['image_url'] ) ? $args['image_url'] : get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
$badge_text = ! empty( $args['badge_text'] ) ? $args['badge_text'] : '';
$meta_text  = ! empty( $args['meta_text'] ) ? $args['meta_text'] : get_the_date();
?>
<article class="dd-card">
    <?php if ( $image_url ) : ?>
        <div class="dd-card__media">
            <a href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
                <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
            </a>
        </div>
    <?php endif; ?>

    <div class="dd-card__body">
        <?php if ( $badge_text ) : ?>
            <div class="dd-card__meta">
                <span class="dd-badge dd-badge--primary"><?php echo esc_html( $badge_text ); ?></span>
                <?php if ( $meta_text ) : ?>
                    <span class="dd-text-muted"><?php echo esc_html( $meta_text ); ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <h3 class="dd-card__title">
            <a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a>
        </h3>

        <?php if ( $excerpt ) : ?>
            <p class="dd-card__text"><?php echo esc_html( wp_trim_words( $excerpt, 20 ) ); ?></p>
        <?php endif; ?>

        <div class="dd-card__footer">
            <a href="<?php echo esc_url( $url ); ?>" class="dd-btn dd-btn--sm dd-btn--tertiary">
                <span><?php esc_html_e( 'Read More', 'dd-theme' ); ?></span>
            </a>
        </div>
    </div>
</article>