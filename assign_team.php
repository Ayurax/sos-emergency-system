<?php
/**
 * SOS Emergency System - Assign Team to Incident
 */

// Enable error reporting for development/debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "db.php";

// Get incident ID from URL parameter
$incident_id = isset($_GET['incident_id']) ? intval($_GET['incident_id']) : 0;

// Fetch incident details
$incident = null;
if ($incident_id > 0) {
    $stmt = $conn->prepare("SELECT Incident_ID, Type, Status, City FROM incident WHERE Incident_ID = ?");
    $stmt->bind_param("i", $incident_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $incident = $result->fetch_assoc();
    }
    $stmt->close();
}

// Fetch all rescue teams
$teams = [];
try {
    $result = $conn->query("SELECT Team_ID, Name, Status FROM rescue_team ORDER BY Status DESC, Name");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $teams[] = $row;
        }
    }
} catch (Exception $e) {
    // Handle silently
}

// Fetch already assigned teams for this incident (to show as disabled/info)
$assigned_teams = [];
if ($incident_id > 0) {
    try {
        $result = $conn->query("
            SELECT rt.Team_ID, rt.Name
            FROM rescue_team rt
            INNER JOIN assigned_to a ON rt.Team_ID = a.Team_ID
            WHERE a.Incident_ID = $incident_id
        ");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $assigned_teams[] = $row['Team_ID'];
            }
        }
    } catch (Exception $e) {
        // Handle silently
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Team - SOS Emergency System</title>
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
        <a href="dashboard.php">Dashboard</a>
        <a href="<?php echo $incident_id ? "dashboard.php?incident_id=$incident_id" : 'dashboard.php'; ?>">Back</a>
    </nav>
</header>

<div class="container">
    <h2>👥 Assign Rescue Team to Incident</h2>

    <?php if ($incident): ?>
        <div style="background: #f0f8f5; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            <strong>Incident Details:</strong><br>
            <small>
                ID: #<?php echo htmlspecialchars($incident['Incident_ID']); ?> |
                Type: <?php echo htmlspecialchars($incident['Type']); ?> |
                Status: <span class="status status-<?php echo strtolower($incident['Status']); ?>">
                    <?php echo htmlspecialchars($incident['Status']); ?>
                </span> |
                City: <?php echo htmlspecialchars($incident['City']); ?>
            </small>
        </div>

        <form id="assignForm">
            <input type="hidden" name="incident_id" value="<?php echo intval($incident_id); ?>">

            <label for="team_id">Select Team to Assign:</label>
            <select id="team_id" name="team_id" required>
                <option value="">-- Choose a team --</option>
                <?php foreach ($teams as $team): ?>
                    <?php
                    $is_assigned = in_array($team['Team_ID'], $assigned_teams);
                    $disabled = $is_assigned ? 'disabled' : '';
                    $label = $team['Name'] . ' (' . $team['Status'] . ')';
                    if ($is_assigned) {
                        $label .= ' - Already Assigned';
                    }
                    ?>
                    <option value="<?php echo intval($team['Team_ID']); ?>" <?php echo $disabled; ?>>
                        <?php echo htmlspecialchars($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-success">
                <i class="fa-solid fa-plus"></i> Assign Team
            </button>
        </form>

        <?php if (!empty($assigned_teams)): ?>
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                <h3>Already Assigned Teams:</h3>
                <ul style="list-style: none; padding: 0;">
                    <?php foreach ($teams as $team): ?>
                        <?php if (in_array($team['Team_ID'], $assigned_teams)): ?>
                            <li style="padding: 8px 0; color: #1a6b3c;">
                                <i class="fa-solid fa-check-circle"></i> <?php echo htmlspecialchars($team['Name']); ?>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="alert alert-error">
            <i class="fa-solid fa-exclamation-circle"></i> Invalid incident ID or incident not found.
        </div>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    <?php endif; ?>
</div>

<footer>
    SOS Emergency System | Team Assignment
</footer>

<script>
    <?php if ($incident): ?>
    document.getElementById("assignForm").addEventListener("submit", function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = e.target.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Assigning...';

        fetch("api_assign_team.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            data = data.trim();

            if (data === "SUCCESS") {
                alert("✓ Team assigned successfully!");
                // Reload page to show updated assignments
                location.reload();
            } else {
                alert("❌ " + data);
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        })
        .catch(error => {
            alert("❌ Error: " + error);
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });
    <?php endif; ?>
</script>

</body>
</html>
