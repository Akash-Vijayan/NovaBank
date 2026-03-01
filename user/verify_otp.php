<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['temp_user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['verify'])) {
    $otp = sanitize($_POST['otp'], $conn);
    $user_id = $_SESSION['temp_user_id'];

    $stmt = $conn->prepare("SELECT otp_code FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result['otp_code'] === $otp) {
        // Clear OTP and log in
        $conn->query("UPDATE users SET otp_code = NULL WHERE id = $user_id");
        $_SESSION['user_id'] = $user_id;
        unset($_SESSION['temp_user_id']);
        $_SESSION['msg'] = "Welcome back!";
        $_SESSION['msg_type'] = "success";
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['msg'] = "Invalid OTP code!";
        $_SESSION['msg_type'] = "danger";
    }
}

require_once '../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-container glass animate-fade">
        <h2 style="text-align: center; margin-bottom: 2rem;">Verify OTP</h2>
        
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 2rem;">
            Enter the 6-digit code sent to your registered email.
        </p>

        <?php
        // Fetch current OTP for simulation box
        $uid = $_SESSION['temp_user_id'];
        $q = $conn->query("SELECT otp_code FROM users WHERE id = $uid");
        $u_data = $q->fetch_assoc();
        if ($u_data && $u_data['otp_code']): 
        ?>
        <div style="background: rgba(88, 80, 236, 0.05); border: 1px dashed var(--primary); padding: 1.25rem; border-radius: 16px; margin-bottom: 2rem; text-align: center; position: relative; overflow: hidden;">
            <div style="font-size: 0.65rem; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem; opacity: 0.7;">Simulated Email Notification</div>
            <div style="font-size: 1.25rem; font-weight: 800; color: var(--text-main); letter-spacing: 0.1em;">Your Code: <span style="color: var(--primary);"><?php echo $u_data['otp_code']; ?></span></div>
            <div style="position: absolute; top: -10px; right: -10px; width: 40px; height: 40px; background: var(--primary); opacity: 0.05; border-radius: 50%;"></div>
        </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['msg'])): ?>
            <div class="alert alert-<?php echo $_SESSION['msg_type']; ?>">
                <?php echo $_SESSION['msg']; unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <input type="text" name="otp" class="form-control" placeholder="123456" maxlength="6" style="text-align: center; font-size: 1.5rem; letter-spacing: 0.5rem;" required>
            </div>
            <button type="submit" name="verify" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Verify & Continue</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
