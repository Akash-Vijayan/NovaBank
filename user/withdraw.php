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

if (isset($_POST['withdraw'])) {
    $amount = (float)$_POST['amount'];
    $pin = $_POST['pin'];
    $method = sanitize($_POST['method'], $conn);

    if (!password_verify($pin, $user['transaction_pin'])) {
        $_SESSION['msg'] = "Invalid PIN!";
        $_SESSION['msg_type'] = "danger";
    } elseif ($amount <= 0) {
        $_SESSION['msg'] = "Please enter a valid amount!";
        $_SESSION['msg_type'] = "danger";
    } elseif ($amount > $user['balance']) {
        $_SESSION['msg'] = "Insufficient balance!";
        $_SESSION['msg_type'] = "danger";
    } else {
        $conn->begin_transaction();
        try {
            // Update balance
            $conn->query("UPDATE users SET balance = balance - $amount WHERE id = " . $user['id']);
            
            // Log transaction
            $stmt = $conn->prepare("INSERT INTO transactions (sender_id, amount, type, description) VALUES (?, ?, 'transfer', ?)");
            $desc = "Withdrawal to $method";
            $stmt->bind_param("ids", $user['id'], $amount, $desc);
            $stmt->execute();
            
            $conn->commit();
            addNotification($user['id'], "Withdrawal Successful", "You have successfully withdrawn " . formatCurrency($amount) . " from your account.", "warning");
            $_SESSION['msg'] = "Withdrawal of " . formatCurrency($amount) . " successful!";
            $_SESSION['msg_type'] = "success";
            header("Location: dashboard.php");
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['msg'] = "Withdrawal failed!";
            $_SESSION['msg_type'] = "danger";
        }
    }
}

require_once '../includes/header.php';
?>

<div class="animate-fade" style="max-width: 600px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div style="background: rgba(239, 68, 68, 0.1); color: var(--danger); width: 80px; height: 80px; border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
            <i data-lucide="arrow-up-from-line" style="width: 40px; height: 40px;"></i>
        </div>
        <h1>Withdraw Funds</h1>
        <p class="text-muted">Simulate a withdrawal from your Neo Bank account to an external service.</p>
    </div>

    <div class="card glass">
        <form method="POST">
            <div class="form-group form-floating">
                <select name="method" id="method" class="form-control" style="padding-top: 1.25rem;">
                    <option value="Linked Bank Account">Linked Bank Account</option>
                    <option value="ATM Cash Out">ATM Cash Out (Simulated)</option>
                    <option value="External Wallet">External Wallet</option>
                </select>
                <label for="method">Withdrawal Method</label>
            </div>

            <div class="form-group form-floating">
                <input type="number" name="amount" id="amount" step="0.01" class="form-control" placeholder=" " required>
                <label for="amount">Amount to Withdraw ($)</label>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 5px;">Your Balance: <?php echo formatCurrency($user['balance']); ?></p>
            </div>

            <div class="form-group form-floating">
                <input type="password" name="pin" id="pin" class="form-control" placeholder=" " maxlength="4" required>
                <label for="pin">Transaction PIN</label>
            </div>

            <button type="submit" name="withdraw" class="btn btn-primary" style="width: 100%; background: var(--danger); border-color: var(--danger); justify-content: center; margin-top: 1rem;">
                <i data-lucide="minus" style="width: 18px; height: 18px;"></i> Confirm Withdrawal
            </button>
        </form>
    </div>

    <div style="margin-top: 2rem; background: var(--bg-card); padding: 1.5rem; border-radius: 16px; border: 1px solid var(--border);">
        <h4 style="margin-bottom: 1rem; display: flex; align-items: center; gap: 8px;">
            <i data-lucide="shield" style="width: 20px; height: 20px; color: var(--danger);"></i> Security Reminder
        </h4>
        <p style="font-size: 0.875rem; color: var(--text-muted); line-height: 1.5;">
            Withdrawals are processed instantly for the purpose of this demonstration. In high-value scenarios, additional manual review would be performed by our security team.
        </p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
