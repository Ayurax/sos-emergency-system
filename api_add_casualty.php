<?php
/**
 * SOS Emergency System - API: Add Casualty
 * Merged from Backend/api_add_casualty.php, now uses root db.php
 */

// Enable error reporting for development/debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "This endpoint only accepts POST requests.";
    exit;
}

try {
    // Collect and validate inputs
    $incident_id = isset($_POST['incident_id']) ? intval($_POST['incident_id']) : 0;
    $triage_color = isset($_POST['triage_color']) ? trim($_POST['triage_color']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $age = (isset($_POST['age']) && $_POST['age'] !== '') ? intval($_POST['age']) : NULL;
    $admitted_hospital_id = (!empty($_POST['admitted_hospital_id'])) ? intval($_POST['admitted_hospital_id']) : NULL;

    // Default name to 'Unknown' if not provided
    if (empty($name)) {
        $name = 'Unknown';
    }

    // Validation
    if ($incident_id <= 0 || empty($triage_color)) {
        echo "Incident ID and triage color are required.";
        exit;
    }

    // Validate triage color against enum values
    $valid_colors = ['Red', 'Yellow', 'Green', 'Black'];
    if (!in_array($triage_color, $valid_colors)) {
        echo "Invalid triage color.";
        exit;
    }

    // Check if Incident exists
    $stmt = $conn->prepare("SELECT Incident_ID FROM incident WHERE Incident_ID = ?");
    if (!$stmt) {
        echo "ERROR: " . $conn->error;
        exit;
    }

    $stmt->bind_param("i", $incident_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "Incident not found.";
        $stmt->close();
        exit;
    }

    $stmt->close();

    // If hospital ID provided, check if it exists
    if ($admitted_hospital_id !== NULL) {
        $stmt = $conn->prepare("SELECT Hospital_ID FROM hospital WHERE Hospital_ID = ?");
        if (!$stmt) {
            echo "ERROR: " . $conn->error;
            exit;
        }

        $stmt->bind_param("i", $admitted_hospital_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            echo "Invalid hospital ID.";
            $stmt->close();
            exit;
        }

        $stmt->close();
    }

    // Get next sequence number for casualty
    $stmt = $conn->prepare("SELECT COALESCE(MAX(Sequence_No), 0) AS max_seq FROM casualty WHERE Incident_ID = ?");
    if (!$stmt) {
        echo "ERROR: " . $conn->error;
        exit;
    }

    $stmt->bind_param("i", $incident_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $next_seq = intval($row['max_seq']) + 1;
    $stmt->close();

    // Insert casualty
    $stmt = $conn->prepare("
        INSERT INTO casualty
        (Incident_ID, Sequence_No, Name, Age, Triage_Color, Admitted_Hospital_ID)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        echo "ERROR: " . $conn->error;
        exit;
    }

    $stmt->bind_param(
        "iisisi",
        $incident_id,
        $next_seq,
        $name,
        $age,
        $triage_color,
        $admitted_hospital_id
    );

    if ($stmt->execute()) {
        echo "SUCCESS";
    } else {
        echo "ERROR: " . $stmt->error;
    }

    $stmt->close();

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}

$conn->close();
?>
