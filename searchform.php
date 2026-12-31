<?php
// search form template
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$unique_id = wp_unique_id( 'search-form-' );
?>

<form role="search" method="get" class="dd-search-form search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr( $unique_id ); ?>">
        <?php echo esc_html_x( 'Search for:', 'label', 'dd-theme' ); ?>
    </label>
    <div class="dd-search-form__group">
        <input type="search" id="<?php echo esc_attr( $unique_id ); ?>"
            class="dd-form-control dd-search-form__input search-field"
            placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'dd-theme' ); ?>"
            value="<?php echo get_search_query(); ?>" name="s" required />
        <button type="submit" class="dd-btn dd-btn--primary dd-search-form__submit search-submit"
            aria-label="<?php echo esc_attr_x( 'Submit search', 'submit button', 'dd-theme' ); ?>">
            <span class="dd-btn__icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </span>
            <span class="screen-reader-text"><?php echo esc_html_x( 'Search', 'submit button', 'dd-theme' ); ?></span>
        </button>
    </div>
</form>