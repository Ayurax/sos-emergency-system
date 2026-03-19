<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Emergency - SOS System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo-area">
        <i class="fa-solid fa-truck-medical logo"></i>
        <h1>SOS Emergency System</h1>
    </div>
    <nav>
        <a href="index.php">Back</a>
    </nav>
</header>

<div class="container">
    <h2>🔴 Report Emergency Incident</h2>
    <p style="color: #666; margin-bottom: 20px;">Select the type of emergency you want to report:</p>

    <!-- Auto-filled location info -->
    <div style="background: #f0f8f5; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <small style="color: #1a6b3c; font-weight: 600;">
            <i class="fa-solid fa-location-dot"></i>
            Location: <span id="locText">Detecting...</span>
            (Lat: <span id="latVal">-</span>, Lng: <span id="lngVal">-</span>)
        </small>
    </div>

    <!-- Form -->
    <form id="reportForm" method="POST" action="submit_incident.php">
        <!-- Hidden location inputs -->
        <input type="hidden" id="latitude" name="latitude">
        <input type="hidden" id="longitude" name="longitude">

        <!-- Incident Type Selection -->
        <label style="margin-top: 0;">Select Incident Type:</label>
        <div class="incident-buttons">
            <button type="button" class="incident-btn" data-type="Fire" onclick="selectType('Fire')">
                <span class="incident-emoji">🔥</span>
                <span>Fire</span>
            </button>
            <button type="button" class="incident-btn" data-type="Flood" onclick="selectType('Flood')">
                <span class="incident-emoji">💧</span>
                <span>Flood</span>
            </button>
            <button type="button" class="incident-btn" data-type="Accident" onclick="selectType('Accident')">
                <span class="incident-emoji">🚗</span>
                <span>Accident</span>
            </button>
            <button type="button" class="incident-btn" data-type="Earthquake" onclick="selectType('Earthquake')">
                <span class="incident-emoji">🏚️</span>
                <span>Earthquake</span>
            </button>
            <button type="button" class="incident-btn" data-type="Other" onclick="selectType('Other')">
                <span class="incident-emoji">❓</span>
                <span>Other</span>
            </button>
        </div>

        <!-- Selected Type (hidden) -->
        <input type="hidden" id="type" name="type" required>

        <!-- Description for "Other" type (shown conditionally) -->
        <div id="descriptionContainer" class="hidden" style="margin-top: 20px;">
            <label for="description">📝 Describe the emergency:</label>
            <textarea id="description" name="description" placeholder="Please provide details about the emergency..."></textarea>

            <button type="button" id="voiceBtn" class="btn btn-secondary" style="display: none;">
                <i class="fa-solid fa-microphone"></i> Speak (Voice Input)
            </button>
        </div>

        <!-- Alert if no type selected -->
        <div id="alertContainer" class="hidden">
            <div class="alert alert-error">
                <i class="fa-solid fa-exclamation-circle"></i> Please select an incident type before submitting.
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-success" style="margin-top: 20px;">
            <i class="fa-solid fa-paper-plane"></i> Submit Report
        </button>
    </form>
</div>

<footer>
    SOS Emergency System | Fast, Simple, Automated
</footer>

<script>
    // Parse URL parameters for location
    function getURLParam(param) {
        const params = new URLSearchParams(window.location.search);
        return params.get(param);
    }

    // Initialize location
    function initializeLocation() {
        const lat = getURLParam('lat');
        const lng = getURLParam('lng');

        if (lat && lng && lat !== '0' && lng !== '0') {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            document.getElementById('latVal').textContent = parseFloat(lat).toFixed(4);
            document.getElementById('lngVal').textContent = parseFloat(lng).toFixed(4);
            document.getElementById('locText').textContent = '✓ Captured';
        } else {
            document.getElementById('locText').textContent = 'Not available';
            document.getElementById('latVal').textContent = 'N/A';
            document.getElementById('lngVal').textContent = 'N/A';
        }
    }

    // Select incident type
    let selectedType = null;

    function selectType(type) {
        // Remove active class from all buttons
        document.querySelectorAll('.incident-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        // Add active class to selected button
        event.target.closest('.incident-btn').classList.add('active');

        // Store selected type
        selectedType = type;
        document.getElementById('type').value = type;

        // Show/hide description container based on type
        if (type === 'Other') {
            document.getElementById('descriptionContainer').classList.remove('hidden');
            document.getElementById('description').focus();

            // Show voice input if browser supports Web Speech API
            if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
                document.getElementById('voiceBtn').style.display = 'inline-block';
            }
        } else {
            document.getElementById('descriptionContainer').classList.add('hidden');
            document.getElementById('description').value = ''; // Clear description
        }

        // Clear alert if shown
        document.getElementById('alertContainer').classList.add('hidden');
    }

    // Voice input functionality
    let recognition;
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (SpeechRecognition) {
        recognition = new SpeechRecognition();
        recognition.language = 'en-US';
        recognition.continuous = false;
        recognition.interimResults = true;

        recognition.onstart = () => {
            document.getElementById('voiceBtn').style.background = '#ff9800';
            document.getElementById('voiceBtn').textContent = '🎤 Listening...';
        };

        recognition.onresult = (event) => {
            let transcript = '';
            for (let i = event.resultIndex; i < event.results.length; i++) {
                transcript += event.results[i][0].transcript;
            }
            document.getElementById('description').value = transcript;
        };

        recognition.onend = () => {
            document.getElementById('voiceBtn').style.background = '#666';
            document.getElementById('voiceBtn').textContent = '🎤 Speak (Voice Input)';
        };

        document.getElementById('voiceBtn').addEventListener('click', () => {
            recognition.start();
        });
    }

    // Form submission
    document.getElementById('reportForm').addEventListener('submit', (e) => {
        e.preventDefault();

        // Validate type selection
        if (!selectedType || !document.getElementById('type').value) {
            document.getElementById('alertContainer').classList.remove('hidden');
            return;
        }

        // For "Other" type, ensure description is not empty
        if (selectedType === 'Other' && !document.getElementById('description').value.trim()) {
            alert('Please provide a description for "Other" type incidents.');
            document.getElementById('description').focus();
            return;
        }

        // Show loading state
        const submitBtn = e.target.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = '⏳ Submitting...';

        // Prepare form data
        const formData = new FormData(this);

        // Submit via AJAX
        fetch('submit_incident.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Success - redirect to dashboard with incident ID
                alert('✓ Incident reported successfully!');
                window.location.href = `dashboard.php?incident_id=${data.data.incident_id}`;
            } else {
                // Error
                alert('❌ Error: ' + (data.message || 'Failed to submit incident'));
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        })
        .catch(error => {
            alert('❌ Connection error: ' + error.message);
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        });
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', initializeLocation);
</script>

</body>
</html>
