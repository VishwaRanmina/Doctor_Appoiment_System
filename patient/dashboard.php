<?php
// patient/dashboard.php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - Modern</title>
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
                <a href="book_appointment.php">
                    <span class="material-icons-round">add_circle</span> Book Appointment
                </a>
                <a href="my_appointments.php">
                    <span class="material-icons-round">event_note</span> My Appointments
                </a>
            </div>
        </aside>

        <main class="main-content">
            <nav class="top-navbar">
                <div class="page-title" style="margin: 0;">Patient Portal</div>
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
                    <div class="card-header">Welcome to your Health Portal</div>
                    <p style="color: var(--text-muted); line-height: 1.6; margin-bottom: 25px;">
                        Manage your healthcare easily. You can book new appointments with our doctors or view your upcoming schedule.
                    </p>
                    <div style="display: flex; gap: 15px;">
                        <a href="book_appointment.php" class="btn">
                            <span class="material-icons-round">calendar_today</span> Book Appointment
                        </a>
                        <a href="my_appointments.php" class="btn btn-outline" style="background: white; border: 1px solid #d1d5db; color: #374151;">
                            <span class="material-icons-round">visibility</span> View Appointments
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>