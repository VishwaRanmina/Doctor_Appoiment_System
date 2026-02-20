<?php
// admin/all_appointments.php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php"); exit;
}

// Fetch all appointments with Doctor and Patient names
$stmt = $pdo->query("
    SELECT a.*, p.name as patient_name, d.name as doctor_name 
    FROM appointments a 
    JOIN users p ON a.patient_id = p.id 
    JOIN users d ON a.doctor_id = d.id 
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$appointments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Appointments - Admin</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="sidebar-header"><span class="material-icons-round">health_and_safety</span> MediCare</div>
            <div class="sidebar-menu">
                <a href="dashboard.php"><span class="material-icons-round">dashboard</span> Dashboard</a>
                <a href="manage_doctors.php"><span class="material-icons-round">medical_services</span> Manage Doctors</a>
                <a href="manage_patients.php"><span class="material-icons-round">people</span> Manage Patients</a>
                <a href="all_appointments.php" class="active"><span class="material-icons-round">event_note</span> All Appointments</a>
            </div>
        </aside>

        <main class="main-content">
            <nav class="top-navbar">
                <div class="page-title" style="margin: 0;">System Appointments</div>
                <div class="user-info">
                    <span class="material-icons-round">account_circle</span><span><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <a href="../auth/logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;"><span class="material-icons-round" style="font-size: 16px;">logout</span></a>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="card">
                    <div class="card-header">Appointment History & Schedule</div>
                    <table class="data-table">
                        <thead><tr><th>Date</th><th>Time</th><th>Patient</th><th>Doctor</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($appointments as $appt): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($appt['appointment_date']); ?></td>
                                <td><?php echo htmlspecialchars($appt['appointment_time']); ?></td>
                                <td><?php echo htmlspecialchars($appt['patient_name']); ?></td>
                                <td>Dr. <?php echo htmlspecialchars($appt['doctor_name']); ?></td>
                                <td><span class="status-badge status-<?php echo htmlspecialchars($appt['status']); ?>"><?php echo ucfirst(htmlspecialchars($appt['status'])); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>