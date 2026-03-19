<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOS Emergency System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .sos-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            flex-direction: column;
            background: linear-gradient(135deg, #1a6b3c 0%, #2d9e5f 100%);
        }

        .sos-card {
            text-align: center;
            background: white;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 400px;
        }

        .sos-card h1 {
            color: #1a6b3c;
            font-size: 28px;
            margin-bottom: 20px;
        }

        .sos-card p {
            color: #666;
            font-size: 16px;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .sos-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: linear-gradient(135deg, #d32f2f, #ff6f00);
            color: white;
            border: none;
            font-size: 32px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(211, 47, 47, 0.4);
            margin: 20px auto;
            flex-direction: column;
            gap: 10px;
        }

        .sos-btn:hover {
            background: linear-gradient(135deg, #b71c1c, #e65100);
            box-shadow: 0 12px 30px rgba(211, 47, 47, 0.6);
            transform: scale(1.05);
        }

        .sos-btn:active {
            transform: scale(0.95);
        }

        .sos-icon {
            font-size: 40px;
        }

        .status-text {
            margin-top: 20px;
            color: #999;
            font-size: 14px;
        }

        .status-text.loading {
            color: #1a6b3c;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="sos-container">
        <div class="sos-card">
            <div class="logo-area" style="justify-content: center; margin-bottom: 20px;">
                <i class="fa-solid fa-truck-medical logo" style="font-size: 48px; color: #1a6b3c;"></i>
            </div>

            <h1>🚨 Emergency SOS</h1>
            <p>Press the button below to report an emergency. Your location will be automatically captured.</p>

            <button class="sos-btn" id="sosBtn" onclick="handleSOS()">
                <span class="sos-icon">📍</span>
                <span>SOS BUTTON</span>
            </button>

            <div class="status-text" id="statusText">Click to report emergency</div>

            <footer style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee;">
                <p style="color: #999; font-size: 13px;">SOS Emergency System v1.0 | Restructured Edition</p>
            </footer>
        </div>
    </div>

    <script>
        function handleSOS() {
            const btn = document.getElementById('sosBtn');
            const statusText = document.getElementById('statusText');

            // Disable button and show loading status
            btn.disabled = true;
            statusText.textContent = '📍 Detecting your location...';
            statusText.classList.add('loading');

            // Request geolocation
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        // Success - got location
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;

                        statusText.textContent = '📍 Location captured! Redirecting...';

                        // Redirect to report page with coordinates
                        setTimeout(() => {
                            window.location.href = `report.php?lat=${lat}&lng=${lng}`;
                        }, 500);
                    },
                    (error) => {
                        // Error getting location
                        statusText.textContent = '⚠️ Location access denied. Continuing...';
                        statusText.classList.remove('loading');

                        // Continue without location after 2 seconds
                        setTimeout(() => {
                            window.location.href = 'report.php?lat=0&lng=0';
                        }, 2000);
                    }
                );
            } else {
                // Geolocation not supported
                alert('Geolocation not supported by your browser. Continuing without location.');
                window.location.href = 'report.php?lat=0&lng=0';
            }
        }

        // Optional: Allow keyboard shortcut (S key for SOS)
        document.addEventListener('keydown', (e) => {
            if (e.key.toLowerCase() === 's' || e.key === 'Enter') {
                handleSOS();
            }
        });
    </script>
</body>
</html>
