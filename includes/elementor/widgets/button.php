<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DD_Elementor_Button extends \Elementor\Widget_Base {

    public function get_name() {
        return 'dd_button';
    }
    public function get_title() {
        return 'DD Button';
    }
    public function get_icon() {
        return 'eicon-button';
    }
    public function get_categories() {
        return array( 'dd-theme' );
    }

    protected function register_controls() {
        $c = \Elementor\Controls_Manager::class;

        $this->start_controls_section( 'content', array( 'label' => 'Button' ) );

        $this->add_control( 'text', array(
            'label'   => 'Text',
            'type'    => $c::TEXT,
            'default' => 'Learn More',
            'dynamic' => array( 'active' => true ),
        ) );

        $this->add_control( 'link', array(
            'label'   => 'Link',
            'type'    => $c::URL,
            'dynamic' => array( 'active' => true ),
        ) );

        $this->add_control( 'variant', array(
            'label'   => 'Style',
            'type'    => $c::SELECT,
            'default' => 'primary',
            'options' => array(
                'primary' => 'Primary',
                'outline' => 'Outline',
            ),
        ) );

        $this->add_control( 'size', array(
            'label'   => 'Size',
            'type'    => $c::SELECT,
            'default' => 'md',
            'options' => array( 'sm' => 'Small', 'md' => 'Medium' ),
        ) );

        $this->add_control( 'icon', array(
            'label'       => 'Icon',
            'type'        => $c::TEXT,
            'default'     => 'arrow-right',
            'description' => 'Name used by dd_get_icon(), or "none".',
        ) );

        $this->add_control( 'icon_pos', array(
            'label'   => 'Icon position',
            'type'    => $c::SELECT,
            'default' => 'right',
            'options' => array( 'left' => 'Left', 'right' => 'Right' ),
        ) );

        $this->end_controls_section();
    }

    protected function render() {
        $s    = $this->get_settings_for_display(); // dynamic tags already resolved
        $link = isset( $s['link'] ) ? $s['link'] : array();

        dd_button( array(
            'text'     => $s['text'],
            'url'      => ! empty( $link['url'] ) ? $link['url'] : '#',
            'target'   => ! empty( $link['is_external'] ) ? '_blank' : '_self',
            'variant'  => $s['variant'],
            'size'     => $s['size'],
            'icon'     => $s['icon'],
            'icon_pos' => $s['icon_pos'],
        ) );
    }
}