<?php
// admin/manage_doctors.php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php"); exit;
}

$message = '';
// Add Doctor
if (isset($_POST['add_doctor'])) {
    $name = trim($_POST['name']); $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->rowCount() > 0) {
        $message = '<div class="alert alert-error" style="margin-bottom:20px;">Email is already taken!</div>';
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'doctor')");
        if ($stmt->execute([$name, $email, $password])) {
            $message = '<div class="alert alert-success" style="margin-bottom:20px;">Doctor added successfully!</div>';
        }
    }
}

// Delete Doctor
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'doctor'")->execute([$id]);
    header("Location: manage_doctors.php"); exit;
}

$doctors = $pdo->query("SELECT id, name, email FROM users WHERE role = 'doctor' ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Doctors - Admin</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="sidebar-header"><span class="material-icons-round">health_and_safety</span> MediCare</div>
            <div class="sidebar-menu">
                <a href="dashboard.php"><span class="material-icons-round">dashboard</span> Dashboard</a>
                <a href="manage_doctors.php" class="active"><span class="material-icons-round">medical_services</span> Manage Doctors</a>
                <a href="manage_patients.php"><span class="material-icons-round">people</span> Manage Patients</a>
                <a href="all_appointments.php"><span class="material-icons-round">event_note</span> All Appointments</a>
            </div>
        </aside>

        <main class="main-content">
            <nav class="top-navbar">
                <div class="page-title" style="margin: 0;">Manage Doctors</div>
                <div class="user-info">
                    <span class="material-icons-round">account_circle</span>
                    <span><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <a href="../auth/logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;"><span class="material-icons-round" style="font-size: 16px;">logout</span></a>
                </div>
            </nav>

            <div class="content-wrapper">
                <?php echo $message; ?>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    
                    <div class="card" style="flex: 1; min-width: 300px;">
                        <div class="card-header">Add New Doctor</div>
                        <form action="manage_doctors.php" method="POST">
                            <div class="form-group"><label>Doctor Name</label><input type="text" name="name" required></div>
                            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
                            <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                            <button type="submit" name="add_doctor" class="btn"><span class="material-icons-round">add</span> Add Doctor</button>
                        </form>
                    </div>

                    <div class="card" style="flex: 2; min-width: 400px;">
                        <div class="card-header">Registered Doctors</div>
                        <table class="data-table">
                            <thead><tr><th>Name</th><th>Email</th><th>Action</th></tr></thead>
                            <tbody>
                                <?php foreach($doctors as $doc): ?>
                                <tr>
                                    <td>Dr. <?php echo htmlspecialchars($doc['name']); ?></td>
                                    <td><?php echo htmlspecialchars($doc['email']); ?></td>
                                    <td><a href="manage_doctors.php?delete=<?php echo $doc['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Delete this doctor?');"><span class="material-icons-round" style="font-size: 14px;">delete</span> Delete</a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>