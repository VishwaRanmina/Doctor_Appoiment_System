
function validateAppointment() {
    let d = document.getElementById("doctor").value;
    let da = document.getElementById("date").value;
    let t = document.getElementById("time").value;

    if (d == "" || da == "" || t == "") {
        alert("All fields are required!");
        return false;
    }

    // Date check
    let selectedDate = new Date(da);
    let today = new Date();
    today.setHours(0, 0, 0, 0);

    if (selectedDate < today) {
        alert("Cannot book an appointment in the past.");
        return false;
    }

    return true;
}

document.addEventListener('DOMContentLoaded', function () {
    // Register Form Validation
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long.');
                return;
            }

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match.');
                return;
            }
        });
    }

    // Login Form Validation
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            // Basic required check is handled by HTML5
        });
    }
});
