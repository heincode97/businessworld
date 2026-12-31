<?php
// search results template
get_header();
?>

<main class="site-main pd-lg">
    <div class="container">
        <header class="page-header pb-md mb-4" style="border-bottom: 1px solid #e6e6e6;">
            <h1 class="page-title">
                <?php
                printf(
                    /* translators: %s: search query */
                    esc_html__( 'Search Results for: %s', 'dd-theme' ),
                    '<span>' . esc_html( get_search_query() ) . '</span>'
                );
                ?>
            </h1>
            <div class="search-result-count">
                <p>
                    <?php
                    global $wp_query;
                    printf(
                        /* translators: %d: number of results */
                        esc_html( _n( '%d result found', '%d results found', (int) $wp_query->found_posts, 'dd-theme' ) ),
                        (int) $wp_query->found_posts
                    );
                    ?>
                </p>
            </div>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="search-results-list">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'search-result-item pb-md mb-4' ); ?>
                        style="border-bottom: 1px solid #f0f0f0;">
                        <h2 class="search-result-item__title">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>
                        <div class="search-result-item__meta mb-2" style="font-size: 14px; color: #555555;">
                            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                <?php echo esc_html( get_the_date() ); ?>
                            </time>
                        </div>
                        <div class="search-result-item__excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="pagination-wrapper mt-5">
                <?php
                the_posts_pagination( array(
                    'prev_text' => __( '&laquo; Previous', 'dd-theme' ),
                    'next_text' => __( 'Next &raquo;', 'dd-theme' ),
                ) );
                ?>
            </div>
        <?php else : ?>
            <div class="no-results not-found pb-lg">
                <p><?php esc_html_e( 'Sorry, no results matched your search terms. Please try searching with different keywords.', 'dd-theme' ); ?>
                </p>
                <div class="mt-4" style="max-width: 480px;">
                    <?php get_search_form(); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();