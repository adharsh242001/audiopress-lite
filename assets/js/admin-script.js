/**
 * AudioPress Admin JavaScript
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        // Preview audio button functionality
        $('#audiopress-preview-btn').on('click', function() {
            var btn = $(this);
            var postId = $('[name="post_ID"]').val();
            
            if (!window.puter) {
                alert('Puter.js is not loaded. Please refresh the page.');
                return;
            }
            
            btn.prop('disabled', true).text('Loading...');
            
            // Get audio text via AJAX
            $.ajax({
                url: audiopress_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'audiopress_get_audio_text',
                    post_id: postId,
                    nonce: audiopress_ajax.nonce
                },
                success: function(response) {
                    if (response.success && response.data.text) {
                        // Generate and play preview
                        puter.ai.txt2speech(response.data.text)
                            .then(function(audio) {
                                audio.play();
                                btn.text('Preview Audio');
                                
                                audio.addEventListener('ended', function() {
                                    btn.prop('disabled', false);
                                });
                            })
                            .catch(function(error) {
                                console.error('Preview error:', error);
                                alert('Failed to preview audio');
                                btn.prop('disabled', false).text('Preview Audio');
                            });
                    } else {
                        alert('No audio text available');
                        btn.prop('disabled', false).text('Preview Audio');
                    }
                },
                error: function() {
                    alert('Failed to load audio text');
                    btn.prop('disabled', false).text('Preview Audio');
                }
            });
        });
    });
    
})(jQuery);

// AJAX handler for getting audio text (add to audio-generator.php)
