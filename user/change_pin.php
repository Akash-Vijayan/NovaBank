<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
checkUserLogin();

$user = getUserById($_SESSION['user_id'], $conn);

if (isset($_POST['update_pin'])) {
    $old_pin = $_POST['old_pin'];
    $new_pin = $_POST['new_pin'];
    $confirm_pin = $_POST['confirm_pin'];

    if (!password_verify($old_pin, $user['transaction_pin'])) {
        $_SESSION['msg'] = "Current PIN is incorrect!";
        $_SESSION['msg_type'] = "danger";
    } elseif ($new_pin !== $confirm_pin) {
        $_SESSION['msg'] = "New PINs do not match!";
        $_SESSION['msg_type'] = "danger";
    } elseif (!preg_match('/^[0-9]{4}$/', $new_pin)) {
        $_SESSION['msg'] = "PIN must be exactly 4 digits!";
        $_SESSION['msg_type'] = "danger";
    } else {
        $hashed_pin = password_hash($new_pin, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET transaction_pin = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_pin, $user['id']);
        
        if ($stmt->execute()) {
            $_SESSION['msg'] = "Transaction PIN updated successfully!";
            $_SESSION['msg_type'] = "success";
            header("Location: profile.php");
            exit();
        } else {
            $_SESSION['msg'] = "Error updating PIN.";
            $_SESSION['msg_type'] = "danger";
        }
    }
}

require_once '../includes/header.php';
?>

<div class="animate-fade" style="max-width: 500px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 2.5rem;">
        <i data-lucide="key" style="width: 48px; height: 48px; color: var(--warning); margin-bottom: 1rem;"></i>
        <h1>Update Security PIN</h1>
        <p class="text-muted">Change your 4-digit transaction authorization PIN.</p>
    </div>

    <div class="card glass">
        <form method="POST">
            <div class="form-group form-floating">
                <input type="password" name="old_pin" id="old_pin" class="form-control" placeholder=" " maxlength="4" required>
                <label for="old_pin">Current PIN</label>
            </div>

            <div class="form-group form-floating">
                <input type="password" name="new_pin" id="new_pin" class="form-control" placeholder=" " maxlength="4" required>
                <label for="new_pin">New 4-Digit PIN</label>
            </div>

            <div class="form-group form-floating">
                <input type="password" name="confirm_pin" id="confirm_pin" class="form-control" placeholder=" " maxlength="4" required>
                <label for="confirm_pin">Confirm New PIN</label>
            </div>

            <button type="submit" name="change_pin" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                <i data-lucide="save" style="width: 18px; height: 18px;"></i> Update PIN Securely
            </button>
        </form>
    </div>

    <div style="margin-top: 2rem; display: flex; align-items: flex-start; gap: 12px; background: rgba(245, 158, 11, 0.05); padding: 1rem; border-radius: 12px; border: 1px dashed var(--warning);">
        <i data-lucide="alert-triangle" style="width: 24px; height: 24px; color: var(--warning);"></i>
        <div style="font-size: 0.8125rem; color: var(--text-muted);">
            Your Transaction PIN is required for transfers and bill payments. Do not reuse your login password.
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
