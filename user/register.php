<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['register'])) {
    $name = sanitize($_POST['name'], $conn);
    $email = sanitize($_POST['email'], $conn);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $acc_num = generateAccountNumber($conn);
    $default_pin = password_hash('1234', PASSWORD_DEFAULT);

    // Check if email exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $_SESSION['msg'] = "Email already registered!";
        $_SESSION['msg_type'] = "danger";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, account_number, transaction_pin) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $password, $acc_num, $default_pin);
        
        if ($stmt->execute()) {
            $_SESSION['msg'] = "Registration successful! Your Account Number is: <strong>$acc_num</strong>. Default PIN is: 1234";
            $_SESSION['msg_type'] = "success";
            header("Location: login.php");
            exit();
        } else {
            $_SESSION['msg'] = "Error: " . $conn->error;
            $_SESSION['msg_type'] = "danger";
        }
    }
}

require_once '../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-container glass animate-fade">
    <div style="text-align: center; margin-bottom: 3.5rem;">
        <div style="background: rgba(88, 80, 236, 0.1); color: var(--primary); display: inline-flex; padding: 18px; border-radius: 20px; margin-bottom: 1.5rem;">
            <i data-lucide="user-plus" style="width: 38px; height: 38px;"></i>
        </div>
        <h1 style="font-family: 'Outfit', sans-serif; letter-spacing: -0.02em;">Create Account</h1>
        <p class="text-muted">Start your journey with Neo Bank today.</p>
    </div>

    <form method="POST">
        <div class="form-group form-floating">
            <input type="text" name="name" id="name" class="form-control" placeholder=" " required>
            <label for="name">Full Name</label>
        </div>
        <div class="form-group form-floating">
            <input type="email" name="email" id="email" class="form-control" placeholder=" " required>
            <label for="email">Email Address</label>
        </div>
        <div class="form-group form-floating" style="margin-bottom: 1rem;">
            <input type="password" name="password" id="password" class="form-control" placeholder=" " required>
            <label for="password">Security Password</label>
        </div>
        
        <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 2rem;">
            By joining, you agree to our Terms of Service and Privacy Policy.
        </div>

        <button type="submit" name="register" class="btn btn-primary" style="width: 100%; justify-content: center;">
            <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i> Get Started
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 2rem; font-size: 0.875rem;">
        <span class="text-muted">Already have an account?</span> 
        <a href="login.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">Login</a>
    </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
