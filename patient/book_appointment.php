<?php
// patient/book_appointment.php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../auth/login.php");
    exit;
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $doctor_id = $_POST['doctor'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $reason = trim($_POST['reason']);
    $patient_id = $_SESSION['user_id'];

    if (empty($doctor_id) || empty($date) || empty($time)) {
         $message = '<div class="alert alert-error">Please fill in all required fields.</div>';
    } else {
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$patient_id, $doctor_id, $date, $time, $reason])) {
            $message = '<div class="alert alert-success">Appointment booked successfully! <a href="my_appointments.php">View Appointments</a></div>';
        } else {
             $message = '<div class="alert alert-error">Failed to book appointment. Try again.</div>';
        }
    }
}

$doctors = $pdo->query("SELECT id, name FROM users WHERE role = 'doctor'")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Patient</title>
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
                <a href="book_appointment.php" class="active">
                    <span class="material-icons-round">add_circle</span> Book Appointment
                </a>
                <a href="my_appointments.php">
                    <span class="material-icons-round">event_note</span> My Appointments
                </a>
            </div>
        </aside>

        <main class="main-content">
            <nav class="top-navbar">
                <div class="page-title" style="margin: 0;">Book Appointment</div>
                <div class="user-info">
                    <span class="material-icons-round" style="color: #6c757d;">account_circle</span>
                    <span><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <a href="../auth/logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;">
                        <span class="material-icons-round" style="font-size: 16px;">logout</span>
                    </a>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="card" style="max-width: 600px; margin: 0 auto;">
                    <div class="card-header">Schedule a New Appointment</div>
                    <?php echo $message; ?>
                    <form action="book_appointment.php" method="POST" id="appointmentForm" onsubmit="return validateAppointment()">
                        <div class="form-group">
                            <label for="doctor">Select Doctor</label>
                            <select name="doctor" id="doctor" required>
                                <option value="">-- Choose a Doctor --</option>
                                <?php foreach($doctors as $doc): ?>
                                    <option value="<?php echo $doc['id']; ?>">Dr. <?php echo htmlspecialchars($doc['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="date">Date</label>
                            <input type="date" name="date" id="date" required>
                        </div>

                        <div class="form-group">
                            <label for="time">Time</label>
                            <input type="time" name="time" id="time" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="reason">Reason (Optional)</label>
                            <textarea name="reason" id="reason" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn" style="width: 100%;"><span class="material-icons-round">check_circle</span> Confirm Booking</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <script src="../assets/js/validation.js"></script>
    <script>
        const dateInput = document.getElementById('date');
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    </script>
</body>
</html>