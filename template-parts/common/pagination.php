<?php
// template part: common pagination
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

global $wp_query;
if ( $wp_query->max_num_pages <= 1 ) {
    return;
}
?>
<nav class="dd-pagination" aria-label="<?php esc_attr_e( 'Pagination', 'dd-theme' ); ?>">
    <?php
    echo paginate_links( array(
        'base'      => esc_url( str_replace( 999999999, '%#%', get_pagenum_link( 999999999 ) ) ),
        'format'    => '?paged=%#%',
        'current'   => max( 1, get_query_var( 'paged' ) ),
        'total'     => $wp_query->max_num_pages,
        'type'      => 'plain',
        'prev_text' => '&laquo; ' . __( 'Prev', 'dd-theme' ),
        'next_text' => __( 'Next', 'dd-theme' ) . ' &raquo;',
    ) );
    ?>
</nav>