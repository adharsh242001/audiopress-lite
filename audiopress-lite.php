<?php
/**
 * Plugin Name: AudioPress Lite
 * Plugin URI: https://yoursite.com/audiopress-lite
 * Description: Automatically generate AI-powered audio versions of your posts using Puter.js TTS. Includes audio player, schema markup, and SEO optimization.
 * Version: 1.0.3
 * Author: Adharsh GS
 * Author URI: https://yoursite.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: audiopress-lite
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('AUDIOPRESS_VERSION', '1.0.3');
define('AUDIOPRESS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AUDIOPRESS_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include required files
require_once AUDIOPRESS_PLUGIN_DIR . 'includes/admin-settings.php';
require_once AUDIOPRESS_PLUGIN_DIR . 'includes/audio-generator.php';
require_once AUDIOPRESS_PLUGIN_DIR . 'includes/audio-player.php';
require_once AUDIOPRESS_PLUGIN_DIR . 'includes/schema-generator.php';

/**
 * Activation hook
 */
function audiopress_activate() {
    // Set default options
    $defaults = array(
        'auto_generate' => '1',
        'player_position' => 'above',
        'enable_schema' => '1',
        'max_content_length' => '5000'
    );

    foreach ($defaults as $key => $value) {
        if (get_option('audiopress_' . $key) === false) {
            add_option('audiopress_' . $key, $value);
        }
    }
}
register_activation_hook(__FILE__, 'audiopress_activate');

/**
 * Deactivation hook
 */
function audiopress_deactivate() {
    // Clean up if needed
}
register_deactivation_hook(__FILE__, 'audiopress_deactivate');

/**
 * Initialize the plugin
 */
function audiopress_init() {
    // Load text domain for translations
    load_plugin_textdomain('audiopress-lite', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'audiopress_init');

/**
 * Enqueue admin scripts and styles
 */
function audiopress_admin_enqueue_scripts($hook) {
    // Only load on plugin settings page and post editor
    if ($hook === 'settings_page_audiopress-settings' || $hook === 'post.php' || $hook === 'post-new.php') {
        wp_enqueue_style('audiopress-admin-css', AUDIOPRESS_PLUGIN_URL . 'assets/css/admin-style.css', array(), AUDIOPRESS_VERSION);
        wp_enqueue_script('audiopress-admin-js', AUDIOPRESS_PLUGIN_URL . 'assets/js/admin-script.js', array('jquery'), AUDIOPRESS_VERSION, true);

        // Pass AJAX URL and nonce
        wp_localize_script('audiopress-admin-js', 'audiopress_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('audiopress_nonce')
        ));
    }
}
add_action('admin_enqueue_scripts', 'audiopress_admin_enqueue_scripts');

/**
 * Enqueue frontend scripts and styles
 */
/**
 * Enqueue frontend scripts and styles
 */
if ( ! function_exists('audiopress_enqueue_scripts') ) {
    function audiopress_enqueue_scripts() {
        if (is_single()) {
            // Puter.js
            wp_enqueue_script('puter-js', 'https://js.puter.com/v2/', [], null, true);

            // Player JS
            wp_enqueue_script(
                'audiopress-player',
                AUDIOPRESS_PLUGIN_URL . 'assets/js/player.js',
                ['puter-js'],
                AUDIOPRESS_VERSION,
                true
            );

            // Pass AJAX + nonce to JS
            wp_localize_script('audiopress-player', 'AudioPressVars', [
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce'   => wp_create_nonce('audiopress_nonce'),
            ]);

            // Styles
            wp_enqueue_style(
                'audiopress-style',
                AUDIOPRESS_PLUGIN_URL . 'assets/css/style.css',
                [],
                AUDIOPRESS_VERSION
            );
        }
    }
}
// Only add the hook once
if ( ! has_action('wp_enqueue_scripts', 'audiopress_enqueue_scripts') ) {
    add_action('wp_enqueue_scripts', 'audiopress_enqueue_scripts');
}


/**
 * Add audio player to post content
 */
/**
 * Add audio player to post content
 */
if ( ! function_exists('audiopress_add_player_to_content') ) {
    function audiopress_add_player_to_content($content) {
        if (is_single()) {
            $post_id     = get_the_ID();
            $audio_files = get_post_meta($post_id, '_audiopress_audio_files', true);

            if (!empty($audio_files)) {
                $audio_player_html = '';
                foreach ($audio_files as $audio_file) {
                    $audio_player_html .= $audio_file; // buttons per chunk
                }

                $position = get_option('audiopress_player_position', 'above');
                return ($position === 'above')
                    ? ($audio_player_html . $content)
                    : ($content . $audio_player_html);
            }
        }
        return $content;
    }
}
// Only add the hook once
if ( ! has_filter('the_content', 'audiopress_add_player_to_content') ) {
    add_filter('the_content', 'audiopress_add_player_to_content');
}


/**
 * Handle the combined audio upload via AJAX
 */
/**
 * Handle the combined audio upload via AJAX
 */
function handle_combined_audio_upload() {
    // Security checks
    if ( ! isset($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'audiopress_nonce') ) {
        wp_send_json_error(['message' => 'Invalid nonce.'], 403);
    }
    if ( ! current_user_can('upload_files') ) {
        wp_send_json_error(['message' => 'Insufficient permissions.'], 403);
    }

    if ( empty($_FILES['audio_file']) || ! isset($_FILES['audio_file']['tmp_name']) ) {
        wp_send_json_error(['message' => 'No file received.'], 400);
    }

    $file       = $_FILES['audio_file'];
    $file_name  = sanitize_file_name($file['name']);
    $upload_dir = wp_upload_dir();

    // Validate MIME/type
    $allowed_mimes = [
        'mp3'  => 'audio/mpeg',
        'mpeg' => 'audio/mpeg',
        'wav'  => 'audio/wav',
        'm4a'  => 'audio/mp4',
        'ogg'  => 'audio/ogg',
    ];
    $check = wp_check_filetype($file_name, $allowed_mimes);
    if ( empty($check['ext']) || empty($check['type']) ) {
        wp_send_json_error(['message' => 'Unsupported file type.'], 415);
    }

    // Ensure unique filename in uploads path
    $unique_name = wp_unique_filename($upload_dir['path'], $file_name);
    $file_path   = trailingslashit($upload_dir['path']) . $unique_name;

    // Move uploaded file
    if ( ! @move_uploaded_file($file['tmp_name'], $file_path) ) {
        wp_send_json_error(['message' => 'Failed to upload audio file.'], 500);
    }

    // Build URL and respond
    $audio_url = trailingslashit($upload_dir['url']) . $unique_name;
    wp_send_json_success(['audio_url' => $audio_url], 200);
}
add_action('wp_ajax_save_combined_audio', 'handle_combined_audio_upload');
add_action('wp_ajax_nopriv_save_combined_audio', 'handle_combined_audio_upload');

