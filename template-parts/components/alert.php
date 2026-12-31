<?php
// template part: alert callout
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args    = isset( $args ) && is_array( $args ) ? $args : array();
$type    = ! empty( $args['type'] ) ? sanitize_html_class( $args['type'] ) : 'info';
$message = ! empty( $args['message'] ) ? $args['message'] : '';
$title   = ! empty( $args['title'] ) ? $args['title'] : '';
?>
<div class="dd-alert dd-alert--<?php echo esc_attr( $type ); ?>" role="alert">
    <?php if ( $title ) : ?>
        <strong class="dd-alert__title"><?php echo esc_html( $title ); ?>: </strong>
    <?php endif; ?>
    <span class="dd-alert__message"><?php echo wp_kses_post( $message ); ?></span>
</div>
