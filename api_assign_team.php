<?php
/**
 * SOS Emergency System - API: Assign Team to Incident
 * Merged from Backend/api_assign_team.php, now uses root db.php
 */

// Enable error reporting for development/debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "db.php";

$response = ['status' => 'error', 'message' => 'Invalid request'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $incident_id = isset($_POST["incident_id"]) ? intval($_POST["incident_id"]) : 0;
        $team_id = isset($_POST["team_id"]) ? intval($_POST["team_id"]) : 0;

        // Validate inputs
        if ($incident_id <= 0 || $team_id <= 0) {
            echo "ERROR: Incident ID and Team ID required";
            exit();
        }

        // Check duplicate assignment
        $check = $conn->prepare("SELECT * FROM assigned_to WHERE Incident_ID=? AND Team_ID=?");
        if (!$check) {
            echo "ERROR: Database error";
            exit();
        }

        $check->bind_param("ii", $incident_id, $team_id);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            echo "ERROR: Team already assigned to this incident";
            exit();
        }

        $check->close();

        // Insert assignment
        $stmt = $conn->prepare("INSERT INTO assigned_to (Incident_ID, Team_ID, Assigned_At) VALUES (?, ?, NOW())");
        if (!$stmt) {
            echo "ERROR: " . $conn->error;
            exit();
        }

        $stmt->bind_param("ii", $incident_id, $team_id);

        if (!$stmt->execute()) {
            echo "ERROR: " . $stmt->error;
            $stmt->close();
            exit();
        }

        $stmt->close();

        // Update team status to 'Deployed'
        $update = $conn->prepare("UPDATE rescue_team SET Status='Deployed' WHERE Team_ID=?");
        if (!$update) {
            echo "ERROR: Could not update team status";
            exit();
        }

        $update->bind_param("i", $team_id);
        $update->execute();
        $update->close();

        echo "SUCCESS";

    } catch (Exception $e) {
        echo "ERROR: " . $e->getMessage();
    }
} else {
    echo "POST request required";
}

$conn->close();
?>
