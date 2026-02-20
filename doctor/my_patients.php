<?php
// doctor/my_patients.php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../auth/login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];

// Fetch Unique Patients for this doctor
$stmt = $pdo->prepare("
    SELECT DISTINCT u.id, u.name, u.email, 
    (SELECT COUNT(*) FROM appointments WHERE patient_id = u.id AND doctor_id = ?) as total_visits
    FROM users u 
    JOIN appointments a ON u.id = a.patient_id 
    WHERE a.doctor_id = ?
");
$stmt->execute([$doctor_id, $doctor_id]);
$patients = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Patients - Doctor</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        
        <aside class="sidebar">
            <div class="sidebar-header"><span class="material-icons-round">health_and_safety</span> MediCare</div>
            <div class="sidebar-menu">
                <a href="dashboard.php"><span class="material-icons-round">dashboard</span> Dashboard</a>
                <a href="appointments.php"><span class="material-icons-round">event_note</span> Appointments</a>
                <a href="my_patients.php" class="active"><span class="material-icons-round">people</span> My Patients</a>
            </div>
        </aside>

        <main class="main-content">
            <nav class="top-navbar">
                <div class="page-title" style="margin: 0;">My Patients</div>
                <div class="user-info">
                    <span class="material-icons-round">account_circle</span>
                    <span>Dr. <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <a href="../auth/logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;"><span class="material-icons-round" style="font-size: 16px;">logout</span></a>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="card">
                    <div class="card-header">Patient Records</div>
                    
                    <?php if (count($patients) > 0): ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Patient Name</th>
                                    <th>Email</th>
                                    <th>Total Appointments</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($patients as $pat): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($pat['name']); ?></td>
                                        <td><?php echo htmlspecialchars($pat['email']); ?></td>
                                        <td><span style="background: var(--sidebar-bg); color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 13px; font-weight: bold;"><?php echo $pat['total_visits']; ?> Visits</span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p style="color: var(--text-muted);">You have no patients yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>