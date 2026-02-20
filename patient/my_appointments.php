<?php
// patient/my_appointments.php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../auth/login.php");
    exit;
}

$patient_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("
    SELECT a.*, u.name as doctor_name 
    FROM appointments a 
    JOIN users u ON a.doctor_id = u.id 
    WHERE a.patient_id = ? 
    ORDER BY a.appointment_date DESC, a.appointment_time ASC
");
$stmt->execute([$patient_id]);
$appointments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - Patient</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <span class="material-icons-round">health_and_safety</span>
                MediCare
            </div>
            <div class="sidebar-menu">
                <a href="dashboard.php">
                    <span class="material-icons-round">dashboard</span> Dashboard
                </a>
                <a href="book_appointment.php">
                    <span class="material-icons-round">add_circle</span> Book Appointment
                </a>
                <a href="my_appointments.php" class="active">
                    <span class="material-icons-round">event_note</span> My Appointments
                </a>
            </div>
        </aside>

        <main class="main-content">
            <nav class="top-navbar">
                <div class="page-title" style="margin: 0;">My Appointments</div>
                <div class="user-info">
                    <span class="material-icons-round" style="color: #6c757d;">account_circle</span>
                    <span><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <a href="../auth/logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;">
                        <span class="material-icons-round" style="font-size: 16px;">logout</span>
                    </a>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="card">
                    <div class="card-header">Appointment History</div>
                    <?php if (count($appointments) > 0): ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($appointments as $appt): ?>
                                    <tr>
                                        <td>Dr. <?php echo htmlspecialchars($appt['doctor_name']); ?></td>
                                        <td><?php echo htmlspecialchars($appt['appointment_date']); ?></td>
                                        <td><?php echo htmlspecialchars($appt['appointment_time']); ?></td>
                                        <td><?php echo htmlspecialchars($appt['reason']); ?></td>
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
                        <p style="color: var(--text-muted);">No appointments found. <a href="book_appointment.php" style="color: var(--primary-color);">Book one now?</a></p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>