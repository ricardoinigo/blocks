<?php
/**
 * Plugin Name: WP Conditional Logic Blocks
 * Description: Display content based on dynamic conditions like user role, date, or device.
 * Version: 1.0
 * Author: Ricardo Iñigo
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once plugin_dir_path(__FILE__) . 'includes/class-wpclb-shortcode.php';

new WPCLB_Shortcode();
