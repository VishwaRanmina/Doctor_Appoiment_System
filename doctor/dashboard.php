<?php
// doctor/dashboard.php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../auth/login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];

// Fetch Stats
$total_patients = $pdo->prepare("SELECT COUNT(DISTINCT patient_id) FROM appointments WHERE doctor_id = ?");
$total_patients->execute([$doctor_id]);
$pat_count = $total_patients->fetchColumn();

$today_appts = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND appointment_date = CURDATE()");
$today_appts->execute([$doctor_id]);
$today_count = $today_appts->fetchColumn();

$total_appts = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ?");
$total_appts->execute([$doctor_id]);
$appt_count = $total_appts->fetchColumn();

// Upcoming 5 appointments
$stmt = $pdo->prepare("
    SELECT a.*, u.name as patient_name 
    FROM appointments a 
    JOIN users u ON a.patient_id = u.id 
    WHERE a.doctor_id = ? AND a.appointment_date >= CURDATE()
    ORDER BY a.appointment_date ASC, a.appointment_time ASC LIMIT 5
");
$stmt->execute([$doctor_id]);
$appointments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - Modern</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        
        <aside class="sidebar">
            <div class="sidebar-header">
                <span class="material-icons-round">health_and_safety</span> MediCare
            </div>
            <div class="sidebar-menu">
                <a href="dashboard.php" class="active">
                    <span class="material-icons-round">dashboard</span> Dashboard
                </a>
                <a href="appointments.php">
                    <span class="material-icons-round">event_note</span> Appointments
                </a>
                <a href="my_patients.php">
                    <span class="material-icons-round">people</span> My Patients
                </a>
            </div>
        </aside>

        <main class="main-content">
            <nav class="top-navbar">
                <div class="page-title" style="margin: 0;">Doctor Portal</div>
                <div class="user-info">
                    <span class="material-icons-round" style="color: #6c757d;">account_circle</span>
                    <span>Dr. <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <a href="../auth/logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;">
                        <span class="material-icons-round" style="font-size: 16px;">logout</span>
                    </a>
                </div>
            </nav>

            <div class="content-wrapper">
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h3>My Patients</h3>
                            <div class="stat-number"><?php echo $pat_count; ?></div>
                        </div>
                        <div class="stat-icon" style="color: var(--success-color); background: rgba(16, 185, 129, 0.1);">
                            <span class="material-icons-round">people</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-info">
                            <h3>Today's Appointments</h3>
                            <div class="stat-number"><?php echo $today_count; ?></div>
                        </div>
                        <div class="stat-icon" style="color: var(--warning-color); background: rgba(245, 158, 11, 0.1);">
                            <span class="material-icons-round">today</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-info">
                            <h3>Total Appointments</h3>
                            <div class="stat-number"><?php echo $appt_count; ?></div>
                        </div>
                        <div class="stat-icon">
                            <span class="material-icons-round">event_available</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">Upcoming Appointments (Next 5)</div>
                    <?php if (count($appointments) > 0): ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($appointments as $appt): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($appt['patient_name']); ?></td>
                                        <td><?php echo htmlspecialchars($appt['appointment_date']); ?></td>
                                        <td><?php echo htmlspecialchars($appt['appointment_time']); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo htmlspecialchars($appt['status']); ?>">
                                                <?php echo ucfirst(htmlspecialchars($appt['status'])); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p style="color: var(--text-muted);">No upcoming appointments.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>