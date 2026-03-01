<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

if (isset($_POST['reset_password'])) {
    $otp = sanitize($_POST['otp'], $conn);
    $new_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_SESSION['reset_email'];

    $stmt = $conn->prepare("SELECT otp_code, id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user['otp_code'] === $otp) {
        $update = $conn->prepare("UPDATE users SET password = ?, otp_code = NULL WHERE id = ?");
        $update->bind_param("si", $new_password, $user['id']);
        
        if ($update->execute()) {
            unset($_SESSION['reset_email']);
            $_SESSION['msg'] = "Password reset successful! You can now login.";
            $_SESSION['msg_type'] = "success";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['msg'] = "Invalid recovery code!";
        $_SESSION['msg_type'] = "danger";
    }
}

require_once '../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-container glass animate-fade">
        <div style="text-align: center; margin-bottom: 3rem;">
            <div style="background: rgba(34, 197, 94, 0.1); color: var(--success); display: inline-flex; padding: 18px; border-radius: 20px; margin-bottom: 1.5rem;">
                <i data-lucide="shield-check" style="width: 38px; height: 38px;"></i>
            </div>
            <h1 style="font-family: 'Outfit', sans-serif; letter-spacing: -0.02em;">Reset Password</h1>
            <p class="text-muted">Enter your code and new credentials.</p>
        </div>

        <?php
        // Fetch current OTP for simulation box
        $remail = $_SESSION['reset_email'];
        $q = $conn->query("SELECT otp_code FROM users WHERE email = '$remail'");
        $u_data = $q->fetch_assoc();
        if ($u_data && $u_data['otp_code']): 
        ?>
        <div style="background: rgba(34, 197, 94, 0.05); border: 1px dashed var(--success); padding: 1.25rem; border-radius: 16px; margin-bottom: 2rem; text-align: center; position: relative; overflow: hidden;">
            <div style="font-size: 0.65rem; font-weight: 800; color: var(--success); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem; opacity: 0.7;">Simulated Recovery Email</div>
            <div style="font-size: 1.25rem; font-weight: 800; color: var(--text-main); letter-spacing: 0.1em;">Your Code: <span style="color: var(--success);"><?php echo $u_data['otp_code']; ?></span></div>
            <div style="position: absolute; top: -10px; right: -10px; width: 40px; height: 40px; background: var(--success); opacity: 0.05; border-radius: 50%;"></div>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label style="font-size: 0.8125rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.5rem; display: block;">6-Digit Recovery Code</label>
                <input type="text" name="otp" class="form-control" placeholder="••••••" maxlength="6" style="text-align: center; font-size: 1.5rem; letter-spacing: 0.5rem;" required>
            </div>

            <div class="form-group form-floating" style="margin-top: 1.5rem;">
                <input type="password" name="password" id="password" class="form-control" placeholder=" " required>
                <label for="password">New Secure Password</label>
            </div>
            
            <button type="submit" name="reset_password" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                Reset & Login
            </button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
