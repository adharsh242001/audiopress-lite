<?php
/**
 * Audio Player - Handles frontend display
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}
// Fallback: get audio text for a post (meta or stripped content)
if ( ! function_exists('audiopress_get_audio_text') ) {
    function audiopress_get_audio_text($post_id) {
        // If you store generated text in post meta, try it first.
        $text = get_post_meta($post_id, '_audiopress_audio_text', true);
        if ( ! $text ) {
            $post = get_post($post_id);
            if ($post) {
                $text = wp_strip_all_tags($post->post_content);
            }
        }
        return $text ?: '';
    }
}


/**
 * Add audio player to post content
 */
function audiopress_add_player_to_content($content) {
    // Only on single post pages
    if (!is_single()) {
        return $content;
    }
    
    // Check if manual mode
    $position = get_option('audiopress_player_position', 'above');
    if ($position === 'manual') {
        return $content;
    }
    
    $post_id = get_the_ID();
    $audio_text = audiopress_get_audio_text($post_id);
    
    if (!$audio_text) {
        return $content;
    }
    
    $player_html = audiopress_get_player_html($post_id, $audio_text);
    
    // Add player based on position
    if ($position === 'above') {
        return $player_html . $content;
    } else {
        return $content . $player_html;
    }
}
add_filter('the_content', 'audiopress_add_player_to_content');

/**
 * Generate player HTML
 */
function audiopress_get_player_html($post_id, $audio_text) {
    $title = get_the_title($post_id);
    
    ob_start();
    ?>
    <div class="audiopress-player-wrapper" id="audiopress-player-<?php echo esc_attr($post_id); ?>">
        <div class="audiopress-header">
            <span class="audiopress-icon">🔊</span>
            <span class="audiopress-label"><?php _e('Listen to this article', 'audiopress-lite'); ?></span>
        </div>
        
        <div class="audiopress-controls">
            <button class="audiopress-play-btn" data-post-id="<?php echo esc_attr($post_id); ?>">
                <span class="play-icon">▶</span>
                <span class="pause-icon" style="display:none;">⏸</span>
            </button>
            
            <div class="audiopress-progress-container">
                <div class="audiopress-progress-bar">
                    <div class="audiopress-progress-fill"></div>
                </div>
                <div class="audiopress-time">
                    <span class="audiopress-current-time">0:00</span>
                    <span class="audiopress-duration">0:00</span>
                </div>
            </div>
            
            <div class="audiopress-volume-control">
                <button class="audiopress-mute-btn">
                    <span class="volume-icon">🔊</span>
                    <span class="mute-icon" style="display:none;">🔇</span>
                </button>
            </div>
        </div>
        
        <div class="audiopress-status"></div>
    </div>
    
    <script type="text/javascript">
    (function() {
        var audioText = <?php echo json_encode($audio_text); ?>;
        var postId = <?php echo json_encode($post_id); ?>;
        
        // Store for later use
        if (!window.audiopressData) {
            window.audiopressData = {};
        }
        window.audiopressData[postId] = {
            text: audioText,
            audio: null,
            isPlaying: false,
            isLoading: false
        };
    })();
    </script>
    <?php
    return ob_get_clean();
}

/**
 * Shortcode for manual player placement
 */
function audiopress_shortcode($atts) {
    $atts = shortcode_atts(array(
        'post_id' => get_the_ID()
    ), $atts);
    
    $post_id = intval($atts['post_id']);
    $audio_text = audiopress_get_audio_text($post_id);
    
    if (!$audio_text) {
        return '<p class="audiopress-notice">' . __('No audio available for this post.', 'audiopress-lite') . '</p>';
    }
    
    return audiopress_get_player_html($post_id, $audio_text);
}
add_shortcode('audiopress', 'audiopress_shortcode');
