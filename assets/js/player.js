document.addEventListener('DOMContentLoaded', function() {
    const chunks = document.querySelectorAll('.audiopress-text-input');
    let currentChunk = 0;
    const audioQueue = [];

    // Start processing chunks as soon as the page loads
    processNextChunk();

    function processNextChunk() {
        if (currentChunk < chunks.length) {
            const chunkText = chunks[currentChunk].value;

            puter.ai.txt2speech(chunkText)
                .then(audio => {
                    audioQueue.push(audio);
                    currentChunk++;
                    processNextChunk(); // Process the next chunk once current chunk is done
                })
                .catch(error => {
                    console.error('Error:', error);
                    currentChunk++;
                    processNextChunk(); // Continue processing the next chunk even if there's an error
                });
        } else {
            // After all chunks are processed, combine the audio and either upload or prompt download
            combineAudioFiles(audioQueue);
        }
    }

    // Function to combine the audio files into one
    function combineAudioFiles(audioFiles) {
        const audioBlob = new Blob(audioFiles, { type: 'audio/mp3' });
        
        // Option 1: Upload the combined audio to the server
        uploadAudioToServer(audioBlob);

        // Option 2: Alternatively, prompt the user to download the combined audio file
        // promptDownload(audioBlob);
    }

    // Function to upload the combined audio to the server
    function uploadAudioToServer(audioBlob) {
        const formData = new FormData();
        formData.append('audio_file', audioBlob, 'combined_audio.mp3');

        // Send the FormData to the server using Fetch API
        fetch('/wp-admin/admin-ajax.php?action=save_combined_audio', {
            method: 'POST',
            body: formData,
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Audio file successfully uploaded!');
                console.log('Audio URL:', data.audio_url); // Use this URL to display or link the file
            } else {
                alert('Error uploading audio.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    // Function to prompt the user to download the combined audio
    function promptDownload(audioBlob) {
        const audioURL = URL.createObjectURL(audioBlob);
        const link = document.createElement('a');
        link.href = audioURL;
        link.download = 'combined_audio.mp3'; // The name of the file that will be downloaded
        link.click();
    }
});
