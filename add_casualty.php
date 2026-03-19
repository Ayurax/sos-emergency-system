<?php
/**
 * SOS Emergency System - Add Casualty Form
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

// Fetch all hospitals
$hospitals = [];
try {
    $result = $conn->query("SELECT Hospital_ID, Name, City, Available_Beds FROM hospital ORDER BY Name");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $hospitals[] = $row;
        }
    }
} catch (Exception $e) {
    // Handle silently
}

// Fetch casualties for this incident (to show count)
$casualty_count = 0;
if ($incident_id > 0) {
    try {
        $result = $conn->query("SELECT COUNT(*) as count FROM casualty WHERE Incident_ID = $incident_id");
        if ($result && $row = $result->fetch_assoc()) {
            $casualty_count = $row['count'];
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
    <title>Add Casualty - SOS Emergency System</title>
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
    <h2>🚑 Report a Casualty</h2>

    <?php if ($incident): ?>
        <div style="background: #f0f8f5; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            <strong>Incident Details:</strong><br>
            <small>
                ID: #<?php echo htmlspecialchars($incident['Incident_ID']); ?> |
                Type: <?php echo htmlspecialchars($incident['Type']); ?> |
                Status: <span class="status status-<?php echo strtolower($incident['Status']); ?>">
                    <?php echo htmlspecialchars($incident['Status']); ?>
                </span> |
                City: <?php echo htmlspecialchars($incident['City']); ?> |
                Casualties: <?php echo intval($casualty_count); ?>
            </small>
        </div>

        <form id="casualtyForm">
            <input type="hidden" name="incident_id" value="<?php echo intval($incident_id); ?>">

            <label for="name">👤 Victim Name (Optional):</label>
            <input type="text" id="name" name="name" placeholder="Leave blank for 'Unknown'" maxlength="100">

            <label for="age">🎂 Age (Optional):</label>
            <input type="number" id="age" name="age" min="0" max="120" placeholder="">

            <label for="triage_color">🔴 Triage Color (Priority):</label>
            <select id="triage_color" name="triage_color" required style="padding: 12px;">
                <option value="">-- Select Triage Color --</option>
                <option value="Red">🔴 Red - Critical (Immediate)</option>
                <option value="Yellow">🟡 Yellow - Serious (Urgent)</option>
                <option value="Green">🟢 Green - Minor (Delayed)</option>
                <option value="Black">⚫ Black - Deceased/Expectant</option>
            </select>

            <label for="admitted_hospital_id">🏥 Hospital to Admit (Optional):</label>
            <select id="admitted_hospital_id" name="admitted_hospital_id">
                <option value="">-- Not Assigned --</option>
                <?php foreach ($hospitals as $hospital): ?>
                    <option value="<?php echo intval($hospital['Hospital_ID']); ?>">
                        <?php echo htmlspecialchars($hospital['Name']); ?>
                        (<?php echo htmlspecialchars($hospital['City']); ?> - <?php echo intval($hospital['Available_Beds']); ?> beds)
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-success">
                <i class="fa-solid fa-plus"></i> Add Casualty
            </button>
        </form>

        <?php if ($casualty_count > 0): ?>
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                <h3>Casualties for this Incident (<?php echo intval($casualty_count); ?>):</h3>
                <p style="color: #666; font-size: 13px;">Total casualties already reported. Add more using the form above.</p>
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
    SOS Emergency System | Casualty Management
</footer>

<script>
    <?php if ($incident): ?>
    document.getElementById("casualtyForm").addEventListener("submit", function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = e.target.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;

        // Validate triage color
        if (!formData.get('triage_color')) {
            alert("⚠️ Please select a triage color");
            return;
        }

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Adding...';

        fetch("api_add_casualty.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            data = data.trim();

            if (data === "SUCCESS") {
                alert("✓ Casualty added successfully!");
                // Reset form and stay on page
                document.getElementById("casualtyForm").reset();
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                // Optionally reload to show updated count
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
