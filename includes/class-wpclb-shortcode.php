<?php

class WPCLB_Shortcode {

    public function __construct() {
        add_shortcode( 'logic_block', [ $this, 'render_logic_block' ] );
    }

    public function render_logic_block( $atts, $content = null ) {

        $atts = shortcode_atts([
            'rule'  => '',
            'value' => '',
        ], $atts);

        if ( $this->check_rule( $atts['rule'], $atts['value'] ) ) {
            return do_shortcode( $content );
        }

        return '';
    }

    private function check_rule( $rule, $value ) {

        switch ( $rule ) {

            case 'logged_in':
                return is_user_logged_in();

            case 'user_role':
                if ( ! is_user_logged_in() ) return false;
                $user = wp_get_current_user();
                return in_array( $value, (array) $user->roles );

            case 'day':
                return strtolower( date('l') ) === strtolower( $value );

        }

        return false;
    }
}
