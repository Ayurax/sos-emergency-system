<?php
/**
 * SOS Emergency System - Dashboard
 * Display and manage incidents
 */

// Enable error reporting for development/debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "db.php";

// Get incidents from database
$incidents = [];
try {
    $result = $conn->query("
        SELECT
            i.Incident_ID,
            i.Trigger_Call_ID,
            i.Type,
            i.Severity,
            i.City,
            i.Description,
            i.Reported_At,
            i.Status,
            COUNT(c.Sequence_No) as Casualty_Count
        FROM incident i
        LEFT JOIN casualty c ON i.Incident_ID = c.Incident_ID
        GROUP BY i.Incident_ID
        ORDER BY i.Reported_At DESC
    ");

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $incidents[] = $row;
        }
    }
} catch (Exception $e) {
    // Handle error silently, show in UI
}

// Get statistics
$stats = [
    'total_incidents' => 0,
    'active_incidents' => 0,
    'total_casualties' => 0
];

try {
    $stats_result = $conn->query("
        SELECT
            COUNT(*) as total_incidents,
            SUM(CASE WHEN Status = 'Active' THEN 1 ELSE 0 END) as active_incidents,
            (SELECT COUNT(*) FROM casualty) as total_casualties
        FROM incident
    ");

    if ($stats_result && $row = $stats_result->fetch_assoc()) {
        $stats = $row;
    }
} catch (Exception $e) {
    // Use default stats
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SOS Emergency System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo-area">
        <i class="fa-solid fa-truck-medical logo"></i>
        <h1>SOS Emergency System Dashboard</h1>
    </div>
    <nav>
        <a href="index.php">New SOS</a>
        <a href="dashboard.php">Dashboard</a>
    </nav>
</header>

<div class="container">
    <!-- Quick Stats -->
    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 30px;">
        <div class="card">
            <h2><?php echo isset($stats['total_incidents']) ? $stats['total_incidents'] : '0'; ?></h2>
            <p>Total Incidents</p>
        </div>
        <div class="card">
            <h2 style="color: #d32f2f;"><?php echo isset($stats['active_incidents']) ? $stats['active_incidents'] : '0'; ?></h2>
            <p>Active Incidents</p>
        </div>
        <div class="card">
            <h2><?php echo isset($stats['total_casualties']) ? $stats['total_casualties'] : '0'; ?></h2>
            <p>Total Casualties</p>
        </div>
    </div>

    <!-- Incidents List -->
    <div style="margin-top: 30px;">
        <h2 style="margin-bottom: 20px;">
            <i class="fa-solid fa-list"></i> All Incidents
        </h2>

        <?php if (count($incidents) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Severity</th>
                        <th>Status</th>
                        <th>City</th>
                        <th>Casualties</th>
                        <th>Reported At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($incidents as $incident): ?>
                        <tr>
                            <td><strong>#<?php echo htmlspecialchars($incident['Incident_ID']); ?></strong></td>
                            <td>
                                <?php
                                $icons = [
                                    'Fire' => '🔥',
                                    'Flood' => '💧',
                                    'Accident' => '🚗',
                                    'Earthquake' => '🏚️',
                                    'Other' => '❓'
                                ];
                                $icon = isset($icons[$incident['Type']]) ? $icons[$incident['Type']] : '?';
                                echo $icon . ' ' . htmlspecialchars($incident['Type']);
                                ?>
                            </td>
                            <td>
                                <span class="severity severity-<?php echo intval($incident['Severity']); ?>">
                                    <?php echo intval($incident['Severity']); ?>/5
                                </span>
                            </td>
                            <td>
                                <span class="status status-<?php echo strtolower($incident['Status']); ?>">
                                    <?php echo htmlspecialchars($incident['Status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($incident['City']); ?></td>
                            <td><?php echo intval($incident['Casualty_Count']); ?></td>
                            <td>
                                <small><?php echo date('M d, H:i', strtotime($incident['Reported_At'])); ?></small>
                            </td>
                            <td>
                                <a href="assign_team.php?incident_id=<?php echo urlencode($incident['Incident_ID']); ?>"
                                   class="btn" style="width: auto; padding: 6px 12px; margin-bottom: 5px; font-size: 12px;">
                                    👥 Team
                                </a>
                                <a href="add_casualty.php?incident_id=<?php echo urlencode($incident['Incident_ID']); ?>"
                                   class="btn" style="width: auto; padding: 6px 12px; margin-bottom: 5px; font-size: 12px;">
                                    🚑 Casualty
                                </a>
                                <button onclick="viewDetails(<?php echo intval($incident['Incident_ID']); ?>)"
                                        class="btn btn-secondary" style="width: auto; padding: 6px 12px; margin-bottom: 5px; font-size: 12px;">
                                    📋 View
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fa-solid fa-info-circle"></i> No incidents reported yet. <a href="index.php">Report an emergency</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Incident Details (Modal-like) -->
    <div id="detailsContainer" class="hidden" style="margin-top: 30px; padding: 20px; background: #f0f8f5; border-radius: 8px; border-left: 4px solid #1a6b3c;">
        <button onclick="closeDetails()" class="btn" style="width: auto; float: right; margin-bottom: 0;">Close</button>
        <h3 id="detailsTitle">Incident Details</h3>
        <div id="detailsContent"></div>
    </div>
</div>

<footer>
    SOS Emergency System | Dashboard v1.0
</footer>

<script>
    function viewDetails(incidentId) {
        // In a real app, this would fetch details via AJAX
        // For now, reload with a parameter and display
        window.location.href = `dashboard.php?incident_id=${incidentId}#details`;
    }

    function closeDetails() {
        document.getElementById('detailsContainer').classList.add('hidden');
    }

    // Check if we need to show details for a specific incident
    const params = new URLSearchParams(window.location.search);
    const incidentId = params.get('incident_id');

    if (incidentId) {
        // Highlight the row
        const detailsBtn = document.querySelector(`button[onclick="viewDetails(${incidentId})"]`);
        if (detailsBtn) {
            // Scroll to incident row
            detailsBtn.closest('tr').scrollIntoView({ behavior: 'smooth' });
        }
    }

    // Auto-refresh dashboard every 30 seconds
    setInterval(() => {
        location.reload();
    }, 30000);
</script>

</body>
</html>
