<?php
/** 
 * Audio Generator - Prepares content for TTS 
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Generate audio when post is saved
 */
function audiopress_auto_generate_on_save($post_id, $post, $update) {
    // Check if auto-generate is enabled
    if (get_option('audiopress_auto_generate', '1') !== '1') {
        return;
    }
    
    // Don't run on autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Check post type
    if ($post->post_type !== 'post') {
        return;
    }
    
    // Check post status
    if ($post->post_status !== 'publish') {
        return;
    }
    
    // Generate audio text
    audiopress_generate_audio_text($post_id);
}
add_action('save_post', 'audiopress_auto_generate_on_save', 10, 3);

/**
 * Generate audio text from post content
 */
function audiopress_generate_audio_text($post_id) {
    $post = get_post($post_id);
    
    if (!$post) {
        return false;
    }

    // Get the post content
    $content = $post->post_content;
    
    // Define chunk size (3000 characters)
    $chunk_size = 3000;
    $chunks = str_split($content, $chunk_size);
    
    $audio_files = []; // Array to store individual audio files

    // Loop through each chunk and generate an audio file (client-side)
    foreach ($chunks as $index => $chunk) {
        $audio_files[] = audiopress_generate_audio_chunk($chunk, $index + 1);
    }

    // Save the audio files to post meta (or you can handle this differently if needed)
    update_post_meta($post_id, '_audiopress_audio_files', $audio_files);
}

/**
 * Generate audio for a single chunk of text (Client-Side)
 */
function audiopress_generate_audio_chunk($chunk, $index) {
    // Prepare the audio player HTML to be used in the frontend
    $audio_player = '<button class="audiopress-play-btn" data-chunk-index="' . $index . '">Play Audio</button>';
    $audio_player .= '<textarea class="audiopress-text-input" style="display:none;">' . esc_html($chunk) . '</textarea>';
    
    return $audio_player;
}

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
 * Render Audio Player HTML in the post content
 */
function audiopress_render_audio_player($content) {
    if (is_single()) {
        $post_id = get_the_ID();
        $audio_files = get_post_meta($post_id, '_audiopress_audio_files', true);
        
        if (!empty($audio_files)) {
            $audio_player_html = '';
            foreach ($audio_files as $audio_file) {
                $audio_player_html .= $audio_file;  // Append the generated buttons for each chunk
            }

            // Append the audio player HTML to the content
            $content .= '<div class="audiopress-player">' . $audio_player_html . '</div>';
        }
    }

    return $content;
}
add_filter('the_content', 'audiopress_render_audio_player');
