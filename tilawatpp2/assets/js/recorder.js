// Audio/Video Recorder for Quran Recitation Platform

let mediaRecorder;
let audioChunks = [];
let videoChunks = [];
let isRecording = false;
let recordingType = 'audio'; // 'audio' or 'video'

const recordBtn = document.getElementById('recordBtn');
const stopBtn = document.getElementById('stopBtn');
const videoRecordBtn = document.getElementById('videoRecordBtn');
const videoStopBtn = document.getElementById('videoStopBtn');
const audioPreview = document.getElementById('audioPreview');
const videoPreview = document.getElementById('videoPreview');
const audioPlayback = document.getElementById('audioPlayback');
const videoPlayback = document.getElementById('videoPlayback');
const recordedAudioInput = document.getElementById('recorded_audio');
const recordedVideoInput = document.getElementById('recorded_video');
const uploadForm = document.getElementById('uploadForm');

if (recordBtn && stopBtn) {
    recordBtn.addEventListener('click', () => startRecording('audio'));
    stopBtn.addEventListener('click', stopRecording);
}

if (videoRecordBtn && videoStopBtn) {
    videoRecordBtn.addEventListener('click', () => startRecording('video'));
    videoStopBtn.addEventListener('click', stopRecording);
}

async function startRecording(type = 'audio') {
    try {
        recordingType = type;
        const constraints = type === 'video' 
            ? { audio: true, video: { facingMode: 'user' } }
            : { audio: true };
        
        const stream = await navigator.mediaDevices.getUserMedia(constraints);
        
        // Determine MIME type based on browser support
        let mimeType = type === 'video' ? 'video/webm;codecs=vp8,opus' : 'audio/webm;codecs=opus';
        if (!MediaRecorder.isTypeSupported(mimeType)) {
            mimeType = type === 'video' ? 'video/webm' : 'audio/webm';
        }
        if (!MediaRecorder.isTypeSupported(mimeType)) {
            mimeType = ''; // Let browser choose
        }
        
        const options = mimeType ? { mimeType: mimeType } : {};
        mediaRecorder = new MediaRecorder(stream, options);
        
        if (type === 'video') {
            videoChunks = [];
            // Show video preview during recording
            if (videoPlayback) {
                videoPlayback.srcObject = stream;
                videoPlayback.autoplay = true;
                videoPlayback.muted = true;
                videoPlayback.playsInline = true;
                videoPlayback.style.display = 'block';
                videoPlayback.play().catch(err => console.error('Error playing video:', err));
            }
        } else {
            audioChunks = [];
        }
        
        // Store the current recording type for use in callbacks
        const currentType = type;
        const currentStream = stream;
        
        mediaRecorder.ondataavailable = (event) => {
            if (event.data && event.data.size > 0) {
                if (currentType === 'video') {
                    videoChunks.push(event.data);
                    console.log('Video chunk received:', event.data.size, 'bytes');
                } else {
                    audioChunks.push(event.data);
                }
            }
        };
        
        mediaRecorder.onerror = (event) => {
            console.error('MediaRecorder error:', event.error);
            alert('حدث خطأ أثناء التسجيل: ' + (event.error?.message || 'خطأ غير معروف'));
        };
        
        mediaRecorder.onstop = () => {
            console.log('Recording stopped. Type:', currentType);
            
            if (currentType === 'video') {
                console.log('Video chunks count:', videoChunks.length);
                console.log('Total video chunks size:', videoChunks.reduce((sum, chunk) => sum + chunk.size, 0));
                
                if (videoChunks.length === 0) {
                    alert('لم يتم تسجيل أي بيانات فيديو. يرجى المحاولة مرة أخرى.');
                    currentStream.getTracks().forEach(track => track.stop());
                    return;
                }
                
                const videoBlob = new Blob(videoChunks, { type: 'video/webm' });
                console.log('Video blob created:', videoBlob.size, 'bytes');
                
                if (videoBlob.size === 0) {
                    alert('ملف الفيديو فارغ. يرجى المحاولة مرة أخرى.');
                    currentStream.getTracks().forEach(track => track.stop());
                    return;
                }
                
                const videoUrl = URL.createObjectURL(videoBlob);
                if (videoPlayback) {
                    videoPlayback.srcObject = null;
                    videoPlayback.src = videoUrl;
                    videoPlayback.muted = false;
                    videoPlayback.style.display = 'block';
                }
                if (videoPreview) {
                    videoPreview.classList.add('active');
                }
                
                // Convert to base64 for form submission
                const reader = new FileReader();
                reader.onerror = () => {
                    console.error('Error reading video file');
                    alert('خطأ في قراءة ملف الفيديو');
                };
                reader.onloadend = () => {
                    if (recordedVideoInput) {
                        recordedVideoInput.value = reader.result;
                        console.log('Video data converted to base64, length:', reader.result?.length || 0);
                    }
                };
                reader.readAsDataURL(videoBlob);
            } else {
                const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                const audioUrl = URL.createObjectURL(audioBlob);
                if (audioPlayback) {
                    audioPlayback.src = audioUrl;
                }
                if (audioPreview) {
                    audioPreview.classList.add('active');
                }
                
                // Convert to base64 for form submission
                const reader = new FileReader();
                reader.onloadend = () => {
                    if (recordedAudioInput) {
                        recordedAudioInput.value = reader.result;
                    }
                };
                reader.readAsDataURL(audioBlob);
            }
            
            // Stop all tracks
            currentStream.getTracks().forEach(track => track.stop());
        };
        
        // Start recording with timeslice to ensure data is collected regularly
        mediaRecorder.start(1000); // Collect data every second
        isRecording = true;
        
        if (type === 'video') {
            if (videoRecordBtn) videoRecordBtn.style.display = 'none';
            if (videoStopBtn) videoStopBtn.style.display = 'inline-block';
        } else {
            if (recordBtn) recordBtn.style.display = 'none';
            if (stopBtn) stopBtn.style.display = 'inline-block';
        }
        
    } catch (error) {
        console.error('Error accessing media:', error);
        const errorMsg = type === 'video' 
            ? 'خطأ في الوصول إلى الكاميرا والميكروفون. يرجى التحقق من الصلاحيات.'
            : 'خطأ في الوصول إلى الميكروفون. يرجى التحقق من الصلاحيات.';
        alert(errorMsg);
    }
}

function stopRecording() {
    if (mediaRecorder && isRecording) {
        console.log('Stopping recording, type:', recordingType);
        console.log('MediaRecorder state:', mediaRecorder.state);
        
        if (mediaRecorder.state === 'recording') {
            // Request final data chunk before stopping
            try {
                mediaRecorder.requestData();
            } catch (e) {
                console.warn('Could not request data:', e);
            }
            
            // Stop the recorder
            try {
                mediaRecorder.stop();
            } catch (e) {
                console.error('Error stopping recorder:', e);
            }
        }
        
        isRecording = false;
        
        // Update UI immediately
        if (recordingType === 'video') {
            if (videoRecordBtn) videoRecordBtn.style.display = 'inline-block';
            if (videoStopBtn) videoStopBtn.style.display = 'none';
        } else {
            if (recordBtn) recordBtn.style.display = 'inline-block';
            if (stopBtn) stopBtn.style.display = 'none';
        }
    }
}

// Handle form submission
if (uploadForm) {
    uploadForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(uploadForm);
        const submitBtn = uploadForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        
        submitBtn.disabled = true;
        submitBtn.textContent = 'جاري الرفع...';
        
        try {
            const response = await fetch('api/upload_recitation.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('تم رفع التلاوة بنجاح!');
                window.location.reload();
            } else {
                alert('خطأ: ' + result.message);
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        } catch (error) {
            console.error('Error:', error);
            alert('حدث خطأ أثناء رفع التلاوة');
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });
}

