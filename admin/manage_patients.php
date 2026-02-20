<?php
// admin/manage_patients.php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php"); exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'patient'")->execute([$id]);
    header("Location: manage_patients.php"); exit;
}

$patients = $pdo->query("SELECT id, name, email FROM users WHERE role = 'patient' ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Patients - Admin</title>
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
                <a href="manage_patients.php" class="active"><span class="material-icons-round">people</span> Manage Patients</a>
                <a href="all_appointments.php"><span class="material-icons-round">event_note</span> All Appointments</a>
            </div>
        </aside>

        <main class="main-content">
            <nav class="top-navbar">
                <div class="page-title" style="margin: 0;">Manage Patients</div>
                <div class="user-info">
                    <span class="material-icons-round">account_circle</span><span><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <a href="../auth/logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;"><span class="material-icons-round" style="font-size: 16px;">logout</span></a>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="card">
                    <div class="card-header">Registered Patients</div>
                    <table class="data-table">
                        <thead><tr><th>Name</th><th>Email</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php foreach($patients as $pat): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($pat['name']); ?></td>
                                <td><?php echo htmlspecialchars($pat['email']); ?></td>
                                <td><a href="manage_patients.php?delete=<?php echo $pat['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Delete this patient?');"><span class="material-icons-round" style="font-size: 14px;">delete</span> Delete</a></td>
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