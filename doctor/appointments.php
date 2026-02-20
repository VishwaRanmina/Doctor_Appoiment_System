<?php
// doctor/appointments.php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../auth/login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];
$message = '';

// Status Update Logic
if (isset($_POST['update_status'])) {
    $appt_id = $_POST['appt_id'];
    $status = $_POST['status'];
    
    $update = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ? AND doctor_id = ?");
    if ($update->execute([$status, $appt_id, $doctor_id])) {
        $message = '<div class="alert alert-success">Appointment status updated successfully!</div>';
    }
}

// Fetch All Appointments
$stmt = $pdo->prepare("
    SELECT a.*, u.name as patient_name 
    FROM appointments a 
    JOIN users u ON a.patient_id = u.id 
    WHERE a.doctor_id = ? 
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$stmt->execute([$doctor_id]);
$appointments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Appointments - Doctor</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        
        <aside class="sidebar">
            <div class="sidebar-header"><span class="material-icons-round">health_and_safety</span> MediCare</div>
            <div class="sidebar-menu">
                <a href="dashboard.php"><span class="material-icons-round">dashboard</span> Dashboard</a>
                <a href="appointments.php" class="active"><span class="material-icons-round">event_note</span> Appointments</a>
                <a href="my_patients.php"><span class="material-icons-round">people</span> My Patients</a>
            </div>
        </aside>

        <main class="main-content">
            <nav class="top-navbar">
                <div class="page-title" style="margin: 0;">Manage Appointments</div>
                <div class="user-info">
                    <span class="material-icons-round">account_circle</span>
                    <span>Dr. <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <a href="../auth/logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;"><span class="material-icons-round" style="font-size: 16px;">logout</span></a>
                </div>
            </nav>

            <div class="content-wrapper">
                <?php echo $message; ?>
                <div class="card">
                    <div class="card-header">All Appointments</div>
                    
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Date & Time</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $appt): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($appt['patient_name']); ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($appt['appointment_date']); ?><br>
                                        <small style="color: var(--text-muted);"><?php echo htmlspecialchars($appt['appointment_time']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($appt['reason']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo htmlspecialchars($appt['status']); ?>">
                                            <?php echo ucfirst(htmlspecialchars($appt['status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form action="appointments.php" method="POST" style="display:flex; gap:10px; align-items:center;">
                                            <input type="hidden" name="appt_id" value="<?php echo $appt['id']; ?>">
                                            <select name="status" style="padding: 6px; border-radius: 6px; border: 1px solid #ccc; font-size: 13px; outline:none;">
                                                <option value="pending" <?php if($appt['status']=='pending') echo 'selected'; ?>>Pending</option>
                                                <option value="confirmed" <?php if($appt['status']=='confirmed') echo 'selected'; ?>>Confirmed</option>
                                                <option value="completed" <?php if($appt['status']=='completed') echo 'selected'; ?>>Completed</option>
                                                <option value="cancelled" <?php if($appt['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn" style="padding: 6px 12px; font-size: 13px;"><span class="material-icons-round" style="font-size: 16px;">save</span></button>
                                        </form>
                                    </td>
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