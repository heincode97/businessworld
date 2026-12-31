<?php
// template part: common breadcrumb
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( is_front_page() ) {
    return;
}
?>
<nav class="dd-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dd-theme' ); ?>">
    <span class="dd-breadcrumb__item">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
            class="dd-breadcrumb__link"><?php esc_html_e( 'Home', 'dd-theme' ); ?></a>
    </span>
    <?php if ( is_singular() ) : ?>
        <span class="dd-breadcrumb__item">
            <span class="dd-breadcrumb__current" aria-current="page"><?php the_title(); ?></span>
        </span>
    <?php elseif ( is_archive() ) : ?>
        <span class="dd-breadcrumb__item">
            <span class="dd-breadcrumb__current" aria-current="page"><?php the_archive_title(); ?></span>
        </span>
    <?php endif; ?>
</nav>