<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (isset($_POST['forgot_password'])) {
    $email = sanitize($_POST['email'], $conn);
    
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $otp = rand(100000, 999999);
        
        $update = $conn->prepare("UPDATE users SET otp_code = ? WHERE id = ?");
        $update->bind_param("si", $otp, $user['id']);
        $update->execute();

        $_SESSION['reset_email'] = $email;
        $_SESSION['msg'] = "Recovery OTP sent to your registered email address.";
        $_SESSION['msg_type'] = "info";
        header("Location: reset_password.php");
        exit();
    } else {
        $_SESSION['msg'] = "Email address not found!";
        $_SESSION['msg_type'] = "danger";
    }
}

require_once '../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-container glass animate-fade">
        <div style="text-align: center; margin-bottom: 3rem;">
            <div style="background: rgba(88, 80, 236, 0.1); color: var(--primary); display: inline-flex; padding: 18px; border-radius: 20px; margin-bottom: 1.5rem;">
                <i data-lucide="key-round" style="width: 38px; height: 38px;"></i>
            </div>
            <h1 style="font-family: 'Outfit', sans-serif; letter-spacing: -0.02em;">Find Your Account</h1>
            <p class="text-muted">Enter your email for a recovery code.</p>
        </div>

        <form method="POST">
            <div class="form-group form-floating">
                <input type="email" name="email" id="email" class="form-control" placeholder=" " required>
                <label for="email">Email Address</label>
            </div>
            
            <button type="submit" name="forgot_password" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                Send Recovery Code
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 2rem; font-size: 0.875rem;">
            <a href="login.php" style="color: var(--text-muted); text-decoration: none;">Back to Login</a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
