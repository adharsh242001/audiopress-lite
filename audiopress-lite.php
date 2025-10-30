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
define('AUDIOPRESS_VERSION', '1.0.0');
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
function audiopress_enqueue_scripts() {
    if (is_single()) {
        // Enqueue Puter.js script
        wp_enqueue_script('puter-js', 'https://js.puter.com/v2/', [], null, true);

        // Enqueue custom script for handling TTS
        wp_enqueue_script('audiopress-player', AUDIOPRESS_PLUGIN_URL . 'assets/js/player.js', ['puter-js'], AUDIOPRESS_VERSION, true);

        // Add custom CSS for the player buttons
        wp_enqueue_style('audiopress-style', AUDIOPRESS_PLUGIN_URL . 'assets/css/style.css', [], AUDIOPRESS_VERSION);
    }
}
add_action('wp_enqueue_scripts', 'audiopress_enqueue_scripts');

/**
 * Add audio player to post content
 */
function audiopress_add_player_to_content($content) {
    if (is_single()) {
        $post_id = get_the_ID();
        $audio_files = get_post_meta($post_id, '_audiopress_audio_files', true);

        if (!empty($audio_files)) {
            $audio_player_html = '';
            foreach ($audio_files as $audio_file) {
                $audio_player_html .= $audio_file;  // Append the generated buttons for each chunk
            }

            // Append the audio player HTML to the content
            $position = get_option('audiopress_player_position', 'above');
            if ($position === 'above') {
                return $audio_player_html . $content;
            } else {
                return $content . $audio_player_html;
            }
        }
    }

    return $content;
}
add_filter('the_content', 'audiopress_add_player_to_content');

/**
 * Handle the combined audio upload via AJAX
 */
function handle_combined_audio_upload() {
    if (isset($_FILES['audio_file'])) {
        $file = $_FILES['audio_file'];
        $upload_dir = wp_upload_dir(); // Get the WordPress uploads directory
        $file_path = $upload_dir['path'] . '/' . $file['name'];

        // Move the uploaded file to the server's upload directory
        if (move_uploaded_file($file['tmp_name'], $file_path)) {
            // Return success response with the URL of the uploaded file
            $audio_url = $upload_dir['url'] . '/' . $file['name'];
            wp_send_json_success(['audio_url' => $audio_url]);
        } else {
            // Return error response if the file couldn't be uploaded
            wp_send_json_error(['message' => 'Failed to upload audio file.']);
        }
    } else {
        wp_send_json_error(['message' => 'No file received.']);
    }
}

add_action('wp_ajax_save_combined_audio', 'handle_combined_audio_upload');
add_action('wp_ajax_nopriv_save_combined_audio', 'handle_combined_audio_upload');
