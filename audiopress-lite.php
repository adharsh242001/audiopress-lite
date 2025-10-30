<?php
/**
 * Plugin Name: AudioPress Lite
 * Plugin URI: https://yoursite.com/audiopress-lite
 * Description: Automatically generate AI-powered audio versions of your posts using Puter.js TTS. Includes audio player, schema markup, and SEO optimization.
 * Version: 1.0.0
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
        wp_enqueue_style('audiopress-style', AUDIOPRESS_PLUGIN_URL . 'assets/css/style.css', array(), AUDIOPRESS_VERSION);
        wp_enqueue_script('puter-js', 'https://js.puter.com/v2/', array(), null, true);
        wp_enqueue_script('audiopress-player', AUDIOPRESS_PLUGIN_URL . 'assets/js/player.js', array('puter-js'), AUDIOPRESS_VERSION, true);
    }
}
add_action('wp_enqueue_scripts', 'audiopress_enqueue_scripts');

/**
 * Add meta box to post editor
 */
function audiopress_add_meta_box() {
    add_meta_box(
        'audiopress_meta_box',
        __('AudioPress - Audio Version', 'audiopress-lite'),
        'audiopress_meta_box_callback',
        'post',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'audiopress_add_meta_box');

/**
 * Meta box content
 */
function audiopress_meta_box_callback($post) {
    $audio_text = get_post_meta($post->ID, '_audiopress_audio_text', true);
    $audio_status = get_post_meta($post->ID, '_audiopress_audio_status', true);
    
    ?>
    <div class="audiopress-meta-box">
        <p>
            <strong><?php _e('Status:', 'audiopress-lite'); ?></strong>
            <span id="audiopress-status">
                <?php 
                if ($audio_text) {
                    echo '<span style="color: green;">✓ ' . __('Audio Ready', 'audiopress-lite') . '</span>';
                } else {
                    echo '<span style="color: orange;">⚬ ' . __('No Audio Generated', 'audiopress-lite') . '</span>';
                }
                ?>
            </span>
        </p>
        
        <p>
            <button type="button" class="button button-primary" id="audiopress-generate-btn">
                <?php _e('Generate Audio Version', 'audiopress-lite'); ?>
            </button>
        </p>
        
        <p id="audiopress-meta-message" style="display:none;"></p>
        
        <?php if ($audio_text): ?>
        <p>
            <button type="button" class="button" id="audiopress-preview-btn">
                <?php _e('Preview Audio', 'audiopress-lite'); ?>
            </button>
        </p>
        <?php endif; ?>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        $('#audiopress-generate-btn').on('click', function() {
            var btn = $(this);
            var message = $('#audiopress-meta-message');
            
            btn.prop('disabled', true).text('<?php _e('Generating...', 'audiopress-lite'); ?>');
            message.hide();
            
            $.ajax({
                url: audiopress_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'audiopress_generate_audio',
                    post_id: <?php echo $post->ID; ?>,
                    nonce: audiopress_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        message.html('<span style="color: green;">' + response.data.message + '</span>').show();
                        $('#audiopress-status').html('<span style="color: green;">✓ <?php _e('Audio Ready', 'audiopress-lite'); ?></span>');
                        location.reload();
                    } else {
                        message.html('<span style="color: red;">' + response.data.message + '</span>').show();
                    }
                },
                error: function() {
                    message.html('<span style="color: red;"><?php _e('Error generating audio', 'audiopress-lite'); ?></span>').show();
                },
                complete: function() {
                    btn.prop('disabled', false).text('<?php _e('Generate Audio Version', 'audiopress-lite'); ?>');
                }
            });
        });
    });
    </script>
    <?php
}
