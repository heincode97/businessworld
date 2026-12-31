<?php
// button template
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$text  = isset( $args['text'] ) ? $args['text'] : __( 'Learn More', 'dd-theme' );
$url   = isset( $args['url'] ) ? $args['url'] : '#';
$class = ! empty( $args['class'] ) ? ' ' . sanitize_html_class( $args['class'] ) : '';
?>
<a href="<?php echo esc_url( $url ); ?>" class="btn<?php echo esc_attr( $class ); ?>">
    <?php echo esc_html( $text ); ?>
</a>