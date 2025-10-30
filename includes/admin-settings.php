<?php
/**
 * Admin Settings Page
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add settings page to WordPress admin
 */
function audiopress_add_admin_menu() {
    add_options_page(
        __('AudioPress Settings', 'audiopress-lite'),
        __('AudioPress', 'audiopress-lite'),
        'manage_options',
        'audiopress-settings',
        'audiopress_settings_page'
    );
}
add_action('admin_menu', 'audiopress_add_admin_menu');

/**
 * Register settings
 */
function audiopress_register_settings() {
    register_setting('audiopress_settings', 'audiopress_auto_generate');
    register_setting('audiopress_settings', 'audiopress_player_position');
    register_setting('audiopress_settings', 'audiopress_enable_schema');
    register_setting('audiopress_settings', 'audiopress_max_content_length');
    register_setting('audiopress_settings', 'audiopress_post_types');
}
add_action('admin_init', 'audiopress_register_settings');

/**
 * Settings page content
 */
function audiopress_settings_page() {
    ?>
    <div class="wrap">
        <h1><?php _e('AudioPress Settings', 'audiopress-lite'); ?></h1>
        
        <div class="audiopress-notice" style="background: #e7f5ff; border-left: 4px solid #0073aa; padding: 12px; margin: 20px 0;">
            <p><strong>🎯 <?php _e('How AudioPress Works:', 'audiopress-lite'); ?></strong></p>
            <ul style="margin-left: 20px;">
                <li><?php _e('Uses Puter.js AI to convert your article text to natural speech', 'audiopress-lite'); ?></li>
                <li><?php _e('Audio is generated client-side in the browser (no server processing)', 'audiopress-lite'); ?></li>
                <li><?php _e('Automatically adds an audio player to your posts', 'audiopress-lite'); ?></li>
                <li><?php _e('Includes Schema.org markup for better SEO', 'audiopress-lite'); ?></li>
            </ul>
        </div>
        
        <form method="post" action="options.php">
            <?php settings_fields('audiopress_settings'); ?>
            
            <table class="form-table">
                <!-- Auto Generate -->
                <tr>
                    <th scope="row">
                        <label for="audiopress_auto_generate">
                            <?php _e('Auto-Generate Audio', 'audiopress-lite'); ?>
                        </label>
                    </th>
                    <td>
                        <label>
                            <input type="checkbox" 
                                   id="audiopress_auto_generate" 
                                   name="audiopress_auto_generate" 
                                   value="1" 
                                   <?php checked(get_option('audiopress_auto_generate', '1'), '1'); ?>>
                            <?php _e('Automatically generate audio when publishing/updating posts', 'audiopress-lite'); ?>
                        </label>
                    </td>
                </tr>
                
                <!-- Player Position -->
                <tr>
                    <th scope="row">
                        <label for="audiopress_player_position">
                            <?php _e('Player Position', 'audiopress-lite'); ?>
                        </label>
                    </th>
                    <td>
                        <select id="audiopress_player_position" name="audiopress_player_position">
                            <option value="above" <?php selected(get_option('audiopress_player_position', 'above'), 'above'); ?>>
                                <?php _e('Above Content', 'audiopress-lite'); ?>
                            </option>
                            <option value="below" <?php selected(get_option('audiopress_player_position', 'above'), 'below'); ?>>
                                <?php _e('Below Content', 'audiopress-lite'); ?>
                            </option>
                            <option value="manual" <?php selected(get_option('audiopress_player_position', 'above'), 'manual'); ?>>
                                <?php _e('Manual (use [audiopress] shortcode)', 'audiopress-lite'); ?>
                            </option>
                        </select>
                        <p class="description">
                            <?php _e('Where to display the audio player in your posts', 'audiopress-lite'); ?>
                        </p>
                    </td>
                </tr>
                
                <!-- Enable Schema -->
                <tr>
                    <th scope="row">
                        <label for="audiopress_enable_schema">
                            <?php _e('Enable Schema Markup', 'audiopress-lite'); ?>
                        </label>
                    </th>
                    <td>
                        <label>
                            <input type="checkbox" 
                                   id="audiopress_enable_schema" 
                                   name="audiopress_enable_schema" 
                                   value="1" 
                                   <?php checked(get_option('audiopress_enable_schema', '1'), '1'); ?>>
                            <?php _e('Add AudioObject schema for better SEO', 'audiopress-lite'); ?>
                        </label>
                        <p class="description">
                            <?php _e('Helps search engines understand your audio content', 'audiopress-lite'); ?>
                        </p>
                    </td>
                </tr>
                
                <!-- Max Content Length -->
                <tr>
                    <th scope="row">
                        <label for="audiopress_max_content_length">
                            <?php _e('Max Content Length', 'audiopress-lite'); ?>
                        </label>
                    </th>
                    <td>
                        <input type="number" 
                               id="audiopress_max_content_length" 
                               name="audiopress_max_content_length" 
                               value="<?php echo esc_attr(get_option('audiopress_max_content_length', '5000')); ?>" 
                               min="100" 
                               max="50000"
                               class="regular-text">
                        <p class="description">
                            <?php _e('Maximum characters to convert to audio (longer content will be truncated)', 'audiopress-lite'); ?>
                        </p>
                    </td>
                </tr>
            </table>
            
            <?php submit_button(); ?>
        </form>
        
        <hr>
        
        <h2><?php _e('Usage Instructions', 'audiopress-lite'); ?></h2>
        <div style="background: #fff; padding: 20px; border: 1px solid #ddd;">
            <h3>📝 <?php _e('Method 1: Automatic Generation', 'audiopress-lite'); ?></h3>
            <ol>
                <li><?php _e('Enable "Auto-Generate Audio" above', 'audiopress-lite'); ?></li>
                <li><?php _e('Publish or update any post', 'audiopress-lite'); ?></li>
                <li><?php _e('Audio player will appear automatically!', 'audiopress-lite'); ?></li>
            </ol>
            
            <h3>🎛️ <?php _e('Method 2: Manual Generation', 'audiopress-lite'); ?></h3>
            <ol>
                <li><?php _e('Edit any post', 'audiopress-lite'); ?></li>
                <li><?php _e('Look for the "AudioPress" box in the sidebar', 'audiopress-lite'); ?></li>
                <li><?php _e('Click "Generate Audio Version"', 'audiopress-lite'); ?></li>
            </ol>
            
            <h3>📍 <?php _e('Method 3: Using Shortcode', 'audiopress-lite'); ?></h3>
            <p><?php _e('Add this shortcode anywhere in your post:', 'audiopress-lite'); ?></p>
            <code style="background: #f5f5f5; padding: 10px; display: block; margin: 10px 0;">
                [audiopress]
            </code>
        </div>
    </div>
    <?php
}
