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

if (isset($_POST['transfer'])) {
    $receiver_acc = sanitize($_POST['acc_num'], $conn);
    $amount = (float)$_POST['amount'];
    $pin = $_POST['pin'];
    $description = sanitize($_POST['desc'], $conn);

    if (!password_verify($pin, $user['transaction_pin'])) {
        $_SESSION['msg'] = "Invalid Transaction PIN!";
        $_SESSION['msg_type'] = "danger";
    } elseif ($receiver_acc === $user['account_number']) {
        $_SESSION['msg'] = "You cannot transfer to yourself!";
        $_SESSION['msg_type'] = "danger";
    } elseif ($amount <= 0) {
        $_SESSION['msg'] = "Invalid amount!";
        $_SESSION['msg_type'] = "danger";
    } elseif ($amount > $user['balance']) {
        $_SESSION['msg'] = "Insufficient balance!";
        $_SESSION['msg_type'] = "danger";
    } else {
        $receiver = getUserByAccountNumber($receiver_acc, $conn);
        if (!$receiver) {
            $_SESSION['msg'] = "Receiver account not found!";
            $_SESSION['msg_type'] = "danger";
        } else {
            $conn->begin_transaction();
            try {
                $conn->query("UPDATE users SET balance = balance - $amount WHERE id = " . $user['id']);
                $conn->query("UPDATE users SET balance = balance + $amount WHERE id = " . $receiver['id']);
                $stmt = $conn->prepare("INSERT INTO transactions (sender_id, receiver_id, amount, type, description) VALUES (?, ?, ?, 'transfer', ?)");
                $stmt->bind_param("iids", $user['id'], $receiver['id'], $amount, $description);
                $stmt->execute();
                
                $conn->commit();
                addNotification($user['id'], "Transfer Sent", "You sent " . formatCurrency($amount) . " to " . $receiver['name'] . ".", "info");
                addNotification($receiver['id'], "Funds Received", "You received " . formatCurrency($amount) . " from " . $user['name'] . ".", "success");
                $_SESSION['msg'] = "Transfer of " . formatCurrency($amount) . " to " . $receiver['name'] . " successful!";
                $_SESSION['msg_type'] = "success";
                header("Location: dashboard.php");
                exit();
            } catch (Exception $e) {
                $conn->rollback();
                $_SESSION['msg'] = "Transaction failed!";
                $_SESSION['msg_type'] = "danger";
            }
        }
    }
}

require_once '../includes/header.php';
?>

<div class="animate-fade" style="max-width: 600px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div style="background: rgba(99, 102, 241, 0.1); color: var(--primary); width: 80px; height: 80px; border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
            <i data-lucide="send" style="width: 40px; height: 40px;"></i>
        </div>
        <h1>Transfer Funds</h1>
        <p class="text-muted" style="max-width: 500px; margin: 0 auto;">Send money instantly to any registered account within our secure network.</p>
    </div>

    <div class="card glass">
        <form method="POST">
            <div class="form-group form-floating">
                <input type="text" name="acc_num" id="acc_num" class="form-control" placeholder=" " required>
                <label for="acc_num">Recipient Account Number</label>
            </div>

            <div class="form-group form-floating">
                <input type="number" name="amount" id="amount" step="0.01" class="form-control" placeholder=" " required>
                <label for="amount">Amount to Transfer ($)</label>
            </div>

            <div class="form-group form-floating">
                <input type="password" name="pin" id="pin" class="form-control" placeholder=" " maxlength="4" required>
                <label for="pin">Transaction PIN</label>
            </div>

            <div class="form-group form-floating">
                <textarea name="desc" id="desc" class="form-control" style="height: 100px;" placeholder=" "></textarea>
                <label for="desc">Transaction Reference (Optional)</label>
            </div>

            <button type="submit" name="transfer" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                <i data-lucide="shield-check" style="width: 18px; height: 18px;"></i> Authorize Transfer
            </button>
        </form>
    </div>

    <div style="margin-top: 2rem; display: flex; align-items: center; gap: 12px; background: rgba(99, 102, 241, 0.05); padding: 1rem; border-radius: 12px; border: 1px dashed var(--primary);">
        <i data-lucide="zap" style="width: 24px; height: 24px; color: var(--primary);"></i>
        <div style="font-size: 0.8125rem; color: var(--text-muted);">
            Funds are transferred instantly between internal accounts. Ensure the recipient's details are correct.
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
