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

if (isset($_POST['pay_pending'])) {
    $bill_id = (int)$_POST['bill_id'];
    $pin = $_POST['pin'];

    // Fetch bill details
    $bill_stmt = $conn->prepare("SELECT * FROM bills WHERE id = ? AND user_id = ? AND status = 'pending'");
    $bill_stmt->bind_param("ii", $bill_id, $user['id']);
    $bill_stmt->execute();
    $bill = $bill_stmt->get_result()->fetch_assoc();

    if (!$bill) {
        $_SESSION['msg'] = "Bill not found or already paid!";
        $_SESSION['msg_type'] = "danger";
    } elseif (!password_verify($pin, $user['transaction_pin'])) {
        $_SESSION['msg'] = "Invalid PIN!";
        $_SESSION['msg_type'] = "danger";
    } elseif ($bill['amount'] > $user['balance']) {
        $_SESSION['msg'] = "Insufficient balance!";
        $_SESSION['msg_type'] = "danger";
    } else {
        $conn->begin_transaction();
        try {
            $amount = $bill['amount'];
            $bill_type = $bill['bill_type'];
            
            $conn->query("UPDATE users SET balance = balance - $amount WHERE id = " . $user['id']);
            $conn->query("UPDATE bills SET status = 'paid' WHERE id = $bill_id");
            
            $stmt2 = $conn->prepare("INSERT INTO transactions (sender_id, amount, type, description) VALUES (?, ?, 'bill', ?)");
            $desc = "Paid $bill_type bill (#$bill_id)";
            $stmt2->bind_param("ids", $user['id'], $amount, $desc);
            $stmt2->execute();
            
            $conn->commit();
            addNotification($user['id'], "Bill Paid", "Your payment for $bill_type bill (#$bill_id) of " . formatCurrency($amount) . " was successful.", "success");
            $_SESSION['msg'] = "$bill_type bill paid successfully!";
            $_SESSION['msg_type'] = "success";
            header("Location: bills.php");
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['msg'] = "Payment failed!";
            $_SESSION['msg_type'] = "danger";
        }
    }
}

// Mock bill generator for demo
if (isset($_GET['generate_mock'])) {
    $mock_bills = [
        ['Electricity', 85.50],
        ['Internet', 60.00],
        ['Water', 32.25]
    ];
    foreach ($mock_bills as $mb) {
        $stmt = $conn->prepare("INSERT INTO bills (user_id, bill_type, amount, status) VALUES (?, ?, ?, 'pending')");
        $stmt->bind_param("isd", $user['id'], $mb[0], $mb[1]);
        $stmt->execute();
    }
    $_SESSION['msg'] = "Sample bills generated!";
    $_SESSION['msg_type'] = "success";
    header("Location: bills.php");
    exit();
}

// Fetch bills
$pending_bills = $conn->query("SELECT * FROM bills WHERE user_id = " . $user['id'] . " AND status = 'pending' ORDER BY created_at DESC");
$paid_bills = $conn->query("SELECT * FROM bills WHERE user_id = " . $user['id'] . " AND status = 'paid' ORDER BY created_at DESC LIMIT 10");

require_once '../includes/header.php';
?>

<div class="animate-fade" style="max-width: 800px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div style="background: rgba(99, 102, 241, 0.1); color: var(--primary); width: 80px; height: 80px; border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
            <i data-lucide="receipt" style="width: 40px; height: 40px;"></i>
        </div>
        <h1>Bills & Utilities</h1>
        <p class="text-muted" style="max-width: 500px; margin: 0 auto;">Manage and pay your utility bills instantly from your secure digital wallet.</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <!-- Outstanding Bills -->
        <div class="card glass">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3 style="margin: 0;">Outstanding Bills</h3>
                <a href="?generate_mock=1" class="btn btn-outline" style="font-size: 0.7rem; padding: 4px 8px;">Demo: Generate Bills</a>
            </div>
            
            <?php if ($pending_bills->num_rows > 0): ?>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php while ($row = $pending_bills->fetch_assoc()): ?>
                        <div style="background: var(--bg-body); padding: 1.25rem; border-radius: 16px; border: 1px solid var(--border);">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                                <div>
                                    <div style="font-weight: 700; color: var(--text-main);"><?php echo $row['bill_type']; ?></div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">Due by <?php echo date('M d, Y', strtotime($row['created_at'] . ' + 15 days')); ?></div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-weight: 800; font-size: 1.125rem; color: var(--primary);"><?php echo formatCurrency($row['amount']); ?></div>
                                </div>
                            </div>
                            <form method="POST" style="display: flex; gap: 8px; align-items: center;">
                                <input type="hidden" name="bill_id" value="<?php echo $row['id']; ?>">
                                <input type="password" name="pin" placeholder="PIN" maxlength="4" required 
                                       style="width: 80px; padding: 8px; border-radius: 8px; border: 1px solid var(--border); font-size: 0.8125rem;">
                                <button type="submit" name="pay_pending" class="btn btn-primary" style="flex: 1; padding: 8px; font-size: 0.8125rem; justify-content: center;">
                                    Pay Now
                                </button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 4rem 1rem; opacity: 0.6;">
                    <i data-lucide="shield-check" style="width: 48px; height: 48px; margin-bottom: 1rem; color: var(--success);"></i>
                    <p style="font-weight: 600;">You're all caught up!</p>
                    <p style="font-size: 0.75rem;">No outstanding bills found for your account.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Payment History -->
        <div class="card glass">
            <h3 style="margin-bottom: 1.5rem;">Payment History</h3>
            <?php if ($paid_bills->num_rows > 0): ?>
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <?php while ($row = $paid_bills->fetch_assoc()): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid var(--border);">
                            <div>
                                <div style="font-weight: 600; font-size: 0.875rem;"><?php echo $row['bill_type']; ?></div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-weight: 700;"><?php echo formatCurrency($row['amount']); ?></div>
                                <div style="font-size: 0.65rem; color: var(--success); font-weight: 800; text-transform: uppercase;">Paid</div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 4rem 1rem; opacity: 0.4;">
                    <i data-lucide="history" style="width: 40px; height: 40px; margin-bottom: 1rem;"></i>
                    <p style="font-size: 0.8125rem;">No transaction history yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
