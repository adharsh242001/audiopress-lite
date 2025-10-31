<?php
/**
 * Schema Generator - Adds structured data for SEO
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add JSON-LD schema to post head
 */
function audiopress_add_schema() {
    // Only on single posts
    if (!is_single()) {
        return;
    }
    
    // Check if schema is enabled
    if (get_option('audiopress_enable_schema', '1') !== '1') {
        return;
    }
    
    $post_id = get_the_ID();
    $audio_text = function_exists('audiopress_get_audio_text')
    ? audiopress_get_audio_text($post_id)
    : '';

    
    if (!$audio_text) {
        return;
    }
    
    $post = get_post($post_id);
    $author = get_the_author_meta('display_name', $post->post_author);
    
    // Build schema
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => get_the_title($post_id),
        'description' => get_the_excerpt($post_id),
        'author' => array(
            '@type' => 'Person',
            'name' => $author
        ),
        'datePublished' => get_the_date('c', $post_id),
        'dateModified' => get_the_modified_date('c', $post_id),
        'mainEntityOfPage' => array(
            '@type' => 'WebPage',
            '@id' => get_permalink($post_id)
        ),
        'publisher' => array(
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'logo' => array(
                '@type' => 'ImageObject',
                'url' => get_site_icon_url()
            )
        )
    );
    
    // Add AudioObject
    $schema['associatedMedia'] = array(
        '@type' => 'AudioObject',
        'name' => get_the_title($post_id) . ' - Audio Version',
        'description' => 'Audio narration of the article',
        'encodingFormat' => 'audio/mpeg',
        'inLanguage' => get_bloginfo('language'),
        'transcript' => $audio_text
    );
    
    // Add thumbnail if available
    if (has_post_thumbnail($post_id)) {
        $thumbnail_id = get_post_thumbnail_id($post_id);
        $thumbnail = wp_get_attachment_image_src($thumbnail_id, 'full');
        if ($thumbnail) {
            $schema['image'] = array(
                '@type' => 'ImageObject',
                'url' => $thumbnail[0],
                'width' => $thumbnail[1],
                'height' => $thumbnail[2]
            );
        }
    }
    
    // Output schema
    echo '<script type="application/ld+json">';
    echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    echo '</script>' . "\n";
}
add_action('wp_head', 'audiopress_add_schema');

/**
 * Add Speakable schema for voice assistants
 */
function audiopress_add_speakable_schema() {
    // Only on single posts
    if (!is_single()) {
        return;
    }
    
    // Check if schema is enabled
    if (get_option('audiopress_enable_schema', '1') !== '1') {
        return;
    }
    
    $post_id = get_the_ID();
    
    if (!audiopress_has_audio($post_id)) {
        return;
    }
    
    // Add Speakable specification
    $speakable = array(
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        '@id' => get_permalink($post_id),
        'speakable' => array(
            '@type' => 'SpeakableSpecification',
            'cssSelector' => array('.entry-title', '.entry-content')
        )
    );
    
    echo '<script type="application/ld+json">';
    echo wp_json_encode($speakable, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    echo '</script>' . "\n";
}
add_action('wp_head', 'audiopress_add_speakable_schema');
