<?php
/**
 * SOS Emergency System - Submit Incident API
 * Handles emergency call logging and incident creation in one unified request
 * Merges functionality from: api_log_call.php + api_incident_action.php
 */

// Enable error reporting for development/debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
require_once "db.php";

$response = ['status' => 'error', 'message' => 'Invalid request'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Retrieve and validate POST data
        $latitude = isset($_POST['latitude']) ? floatval($_POST['latitude']) : null;
        $longitude = isset($_POST['longitude']) ? floatval($_POST['longitude']) : null;
        $type = isset($_POST['type']) ? trim($_POST['type']) : null;
        $description = isset($_POST['description']) ? trim($_POST['description']) : null;

        // Validation
        if ($latitude === null || $longitude === null || !$type) {
            $response['message'] = 'Missing required fields: latitude, longitude, type';
            echo json_encode($response);
            exit;
        }

        // Validate incident type against enum values
        $valid_types = ['Fire', 'Flood', 'Accident', 'Earthquake', 'Other'];
        if (!in_array($type, $valid_types)) {
            $response['message'] = 'Invalid incident type';
            echo json_encode($response);
            exit;
        }

        // If type is 'Other', description is required
        if ($type === 'Other' && empty($description)) {
            $response['message'] = 'Description required for type "Other"';
            echo json_encode($response);
            exit;
        }

        // Step 1: Insert into emergency_call table
        $stmt = $conn->prepare("INSERT INTO emergency_call (Caller_Phone, Latitude, Longitude, Call_Timestamp) VALUES (?, ?, ?, NOW())");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }

        $caller_phone = "SOS_BUTTON"; // Default for automated SOS
        $stmt->bind_param("sdd", $caller_phone, $latitude, $longitude);

        if (!$stmt->execute()) {
            throw new Exception("Call insert failed: " . $stmt->error);
        }

        // Get the Call_ID of the inserted record
        $call_id = $stmt->insert_id;
        $stmt->close();

        // Step 2: Insert into incident table with the returned Call_ID
        $stmt = $conn->prepare("INSERT INTO incident (Trigger_Call_ID, Type, Severity, City, Description, Status, Reported_At) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }

        $severity = 3; // Default severity (medium)
        $city = "Detecting..."; // Placeholder - can be updated later via reverse geocoding
        $status = "Active";

        $stmt->bind_param("isssss", $call_id, $type, $severity, $city, $description, $status);

        if (!$stmt->execute()) {
            throw new Exception("Incident insert failed: " . $stmt->error);
        }

        // Get the Incident_ID of the newly created incident
        $incident_id = $stmt->insert_id;
        $stmt->close();

        // Success response
        $response = [
            'status' => 'success',
            'message' => 'Incident created successfully',
            'data' => [
                'incident_id' => $incident_id,
                'call_id' => $call_id,
                'type' => $type,
                'latitude' => $latitude,
                'longitude' => $longitude
            ]
        ];

    } catch (Exception $e) {
        $response = [
            'status' => 'error',
            'message' => 'Database operation failed: ' . $e->getMessage()
        ];
    }
}

echo json_encode($response);
exit;
?>
