<?php
// admin/dashboard.php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch stats
$total_doctors = $pdo->query("SELECT COUNT(*) FROM users WHERE role='doctor'")->fetchColumn();
$total_patients = $pdo->query("SELECT COUNT(*) FROM users WHERE role='patient'")->fetchColumn();
$total_appointments = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Modern</title>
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
                <a href="dashboard.php" class="active">
                    <span class="material-icons-round">dashboard</span> Dashboard
                </a>
                <a href="manage_doctors.php">
                    <span class="material-icons-round">medical_services</span> Manage Doctors
                </a>
                <a href="manage_patients.php">
                    <span class="material-icons-round">people</span> Manage Patients
                </a>
                <a href="#">
                    <span class="material-icons-round">event_note</span> All Appointments
                </a>
            </div>
        </aside>

        <main class="main-content">
            <nav class="top-navbar">
                <div class="page-title" style="margin: 0;">Admin Overview</div>
                <div class="user-info">
                    <span class="material-icons-round" style="color: #6c757d;">account_circle</span>
                    <span><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <a href="../auth/logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;">
                        <span class="material-icons-round" style="font-size: 16px;">logout</span>
                    </a>
                </div>
            </nav>

            <div class="content-wrapper">
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h3>Total Doctors</h3>
                            <div class="stat-number"><?php echo $total_doctors; ?></div>
                        </div>
                        <div class="stat-icon">
                            <span class="material-icons-round">stethoscope</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-info">
                            <h3>Total Patients</h3>
                            <div class="stat-number"><?php echo $total_patients; ?></div>
                        </div>
                        <div class="stat-icon" style="color: var(--success-color); background: rgba(16, 185, 129, 0.1);">
                            <span class="material-icons-round">accessible</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-info">
                            <h3>Appointments</h3>
                            <div class="stat-number"><?php echo $total_appointments; ?></div>
                        </div>
                        <div class="stat-icon" style="color: var(--warning-color); background: rgba(245, 158, 11, 0.1);">
                            <span class="material-icons-round">calendar_today</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">Welcome to the Admin Panel</div>
                    <p style="color: var(--text-muted); line-height: 1.6;">
                        You have full control over the system. Use the sidebar to manage doctors, view patient records, and monitor appointments. The system is designed with a modern aesthetic to ensure smooth navigation and efficiency.
                    </p>
                </div>

            </div>
        </main>
    </div>
</body>
</html>