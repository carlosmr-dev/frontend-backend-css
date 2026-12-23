<?php
/**
 * Plugin Name: Frontend & Backend CSS
 * Description: Manage public and dashboard CSS separately with preview and rollback.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Carlos Martínez Romero
 * Author URI: https://carlosmr.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: frontend-backend-css
 * Domain Path: /languages
 */

namespace CarlosMR\cmr_dual_css;

defined( 'ABSPATH' ) || exit;

add_action( 'init', static function () {
    // Bundled Spanish translations also work in standalone ZIP installs.
    load_plugin_textdomain( 'frontend-backend-css', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}, 0 );

function allowed() {
    return current_user_can( 'manage_options' ) && current_user_can( 'unfiltered_html' ) ;
}

function options() {
    return (array) get_option( 'cmr_dual_css', array() );
}

add_action( 'admin_menu', static function () {
    if ( ! allowed() ) return;
    add_options_page( 'Frontend & Backend CSS', __('Custom CSS', 'frontend-backend-css'), 'manage_options', 'cmr-dual-css', static function () {
        if ( ! allowed() ) return;
        $o = options();
        echo '<div class="wrap"><h1>Frontend & Backend CSS</h1>';
        if ( isset( $_GET['saved'] ) ) echo '<div class="notice notice-success"><p>' . esc_html( __('Saved.', 'frontend-backend-css') ) . '</p></div>';
        echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="cmr_dual_css">';
        wp_nonce_field( 'cmr_dual_css' );
        echo '<p>' . esc_html( __('Recovery URL', 'frontend-backend-css') ) . ' <code>' . esc_html( admin_url( '?cmr_safe=1' ) ) . '</code></p>';
        foreach ( areas() as $area => $label ) {
            $url = 'admin' === $area ? admin_url( '?cmr_safe=1' ) : home_url( '/?cmr_safe=1' );
            echo '<h2>' . esc_html( $label ) . '</h2><label><input type="checkbox" name="on[' . esc_attr( $area ) . ']" ' . checked( ! empty( $o[$area]['on'] ), true, false ) . '>' . esc_html( __('Enabled', 'frontend-backend-css') ) . '</label> ';
            if ( isset( $o[$area]['previous'] ) ) echo '<label><input type="checkbox" name="restore[' . esc_attr( $area ) . ']">' . esc_html( __('Restore previous CSS on save', 'frontend-backend-css') ) . '</label>';
            echo '<p><textarea aria-label="' . esc_attr( $label ) . '" name="css[' . esc_attr( $area ) . ']" rows="10" class="large-text code">' . esc_textarea( $o[$area]['css'] ?? '' ) . '</textarea></p>';
            echo '<button type="button" class="button cmr-preview" data-url="' . esc_url( $url ) . '">' . esc_html( __('Preview', 'frontend-backend-css') ) . '</button>';
        }
        wp_enqueue_script( 'cmr-dual-css', plugins_url( 'preview.js', __FILE__ ), array(), '1.0.0', true );
        submit_button();
        echo '</form></div>';
    } );
} );

add_action( 'admin_post_cmr_dual_css', static function () {
    if ( ! allowed() ) wp_die( 403 );
    check_admin_referer( 'cmr_dual_css' );
    $input = wp_unslash( $_POST );
    $next = array();
    $old = options();
    foreach ( areas() as $area => $label ) {
        if ( ! isset( $input['css'][$area] ) ) wp_die( 400 );
        $css = isset( $input['restore'][$area] ) ? ( $old[$area]['previous'] ?? '' ) : $input['css'][$area];
        if ( ! is_string( $css ) || false !== strpos( $css, '<' ) ) wp_die( esc_html( __('Use plain CSS without angle brackets.', 'frontend-backend-css') ) );
        $prior = $old[$area]['css'] ?? '';
        $next[$area] = array( 'css' => $css, 'on' => isset( $input['on'][$area] ), 'previous' => $css !== $prior ? $prior : ( $old[$area]['previous'] ?? '' ) );
    }
    update_option( 'cmr_dual_css', $next, false );
    wp_safe_redirect( admin_url( 'options-general.php?page=cmr-dual-css&saved=1' ) );
    exit;
} );

function areas() {
    return array( 'web' => __('Website', 'frontend-backend-css'), 'admin' => __('Dashboard', 'frontend-backend-css') );
}
function styles( $area ) {
    if ( isset( $_GET['cmr_safe'] ) && allowed() ) return;
    if ( 'admin' === $area && 'cmr-dual-css' === sanitize_key( wp_unslash( $_GET['page'] ?? '' ) ) ) return;
    $row = options()[$area] ?? array();
    if ( ! empty( $row['on'] ) && ! empty( $row['css'] ) && false === strpos( $row['css'], '<' ) ) {
        wp_register_style( 'cmr-dual-css', false, array(), '1.0.0' );
        wp_enqueue_style( 'cmr-dual-css' );
        wp_add_inline_style( 'cmr-dual-css', $row['css'] );
    }
}
add_action( 'wp_enqueue_scripts', static function () { styles( 'web' ); }, 100 );
add_action( 'admin_enqueue_scripts', static function () { styles( 'admin' ); }, 100 );
