<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = sanitize($_POST['email'], $conn);
    $password = $_POST['password'];

    // Debugging point:
    // echo "Submitting for: " . $email; flush(); 

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Generate simulated OTP
            $otp = rand(100000, 999999);
            $update = $conn->prepare("UPDATE users SET otp_code = ? WHERE id = ?");
            $update->bind_param("si", $otp, $user['id']);
            $update->execute();

            $_SESSION['temp_user_id'] = $user['id'];
            $_SESSION['msg'] = "6-digit OTP sent to your registered email.";
            $_SESSION['msg_type'] = "success";
            header("Location: verify_otp.php");
            ob_end_clean(); // Clear buffer before exit
            exit();
        } else {
            $_SESSION['msg'] = "Invalid password!";
            $_SESSION['msg_type'] = "danger";
        }
    } else {
        $_SESSION['msg'] = "Email not found!";
        $_SESSION['msg_type'] = "danger";
    }
}

require_once '../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-container glass animate-fade">
    <div style="text-align: center; margin-bottom: 3.5rem;">
        <div style="background: rgba(88, 80, 236, 0.1); color: var(--primary); display: inline-flex; padding: 18px; border-radius: 20px; margin-bottom: 1.5rem;">
            <i data-lucide="lock" style="width: 38px; height: 38px;"></i>
        </div>
        <h1 style="font-family: 'Outfit', sans-serif; letter-spacing: -0.02em;">Welcome Back</h1>
        <p class="text-muted">Securely access your Neo Bank account.</p>
    </div>

    <form method="POST">
        <div class="form-group form-floating">
            <input type="email" name="email" id="email" class="form-control" placeholder=" " required>
            <label for="email">Email Address</label>
        </div>
        <div class="form-group form-floating">
            <input type="password" name="password" id="password" class="form-control" placeholder=" " required>
            <label for="password">Password</label>
        </div>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <label style="display: flex; align-items: center; gap: 8px; font-size: 0.8125rem; color: var(--text-muted); cursor: pointer;">
                <input type="checkbox" style="width: 16px; height: 16px; accent-color: var(--primary);"> Remember me
            </label>
            <a href="forgot_password.php" style="font-size: 0.8125rem; color: var(--primary); text-decoration: none; font-weight: 500;">Forgot Password?</a>
        </div>

        <button type="submit" name="login" class="btn btn-primary" style="width: 100%; justify-content: center;">
            <i data-lucide="log-in" style="width: 18px; height: 18px;"></i> Sign In
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 2rem; font-size: 0.875rem;">
        <span class="text-muted">Don't have an account?</span> 
        <a href="register.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">Create One</a>
    </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
