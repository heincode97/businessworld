<?php
get_header();

use Elementor\Plugin;

$is_elementor = class_exists( '\Elementor\Plugin' )
    && Plugin::$instance->documents->get( get_the_ID() )
    && Plugin::$instance->documents->get( get_the_ID() )->is_built_with_elementor();
?>

<main class="site-main">
    <?php
    while ( have_posts() ) :
        the_post();

        if ( $is_elementor ) {
            the_content();
        } else {
            echo '<div class="container">';
            the_content();
            echo '</div>';
        }
    endwhile;
    ?>
</main>

<?php
get_footer();