<?php
// header layout
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$has_main_menu = has_nav_menu( 'main' );
?>
<header class="site-header">
    <div class="container">
        <div class="site-header__inner">
            <div class="site-header__brand">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a class="site-header__logo-text" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                        <?php bloginfo( 'name' ); ?>
                    </a>
                <?php endif; ?>
            </div>

            <?php if ( $has_main_menu ) : ?>
                <button type="button" class="dd-nav-burger" aria-controls="main-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'dd-theme' ); ?>">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <div class="dd-nav-overlay" aria-hidden="true"></div>

                <nav class="dd-nav" id="main-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'dd-theme' ); ?>">
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'main',
                        'container'      => false,
                        'menu_class'     => 'dd-nav__list',
                        'fallback_cb'    => false,
                    ) );
                    ?>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</header>
