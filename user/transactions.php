<?php
require_once '../includes/header.php';
require_once '../includes/auth.php';
checkUserLogin();

$user = getUserById($_SESSION['user_id'], $conn);
$user_id = $user['id'];

// Fetch all transactions
$stmt = $conn->prepare("
    SELECT t.*, u_send.name as sender_name, u_recv.name as receiver_name 
    FROM transactions t
    LEFT JOIN users u_send ON t.sender_id = u_send.id
    LEFT JOIN users u_recv ON t.receiver_id = u_recv.id
    WHERE t.sender_id = ? OR t.receiver_id = ? 
    ORDER BY t.created_at DESC
");
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$transactions = $stmt->get_result();
?>

<div class="animate-fade">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;" class="no-print">
        <div>
            <h1>Transaction History</h1>
            <p class="text-muted">A detailed record of all your account activities.</p>
        </div>
        <button onclick="window.print()" class="btn btn-outline">
            <i data-lucide="download" style="width: 18px; height: 18px;"></i> Export PDF
        </button>
    </div>

    <div class="card glass animate-fade">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th style="width: 150px;">Date & Time</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th style="text-align: right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($transactions->num_rows > 0): ?>
                        <?php while ($row = $transactions->fetch_assoc()): ?>
                            <tr>
                                <td style="font-size: 0.8125rem; color: var(--text-muted);">
                                    <?php echo date('M d, Y', strtotime($row['created_at'])); ?><br>
                                    <span style="font-size: 0.7rem;"><?php echo date('H:i A', strtotime($row['created_at'])); ?></span>
                                </td>
                                <td>
                                    <div style="font-weight: 600; font-size: 0.875rem;">
                                        <?php if ($row['type'] == 'transfer'): ?>
                                            <?php echo $row['sender_id'] == $user_id ? 'Transfer to ' . $row['receiver_name'] : 'Received from ' . $row['sender_name']; ?>
                                        <?php elseif ($row['type'] == 'bill'): ?>
                                            Bill Payment: <?php echo $row['description'] ?? 'Utility'; ?>
                                        <?php elseif ($row['type'] == 'loan'): ?>
                                            Loan Disbursement
                                        <?php else: ?>
                                            System Transaction
                                        <?php endif; ?>
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo $row['description'] ?? ''; ?></div>
                                </td>
                                <td>
                                    <span style="background: var(--bg-body); color: var(--text-muted); padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; text-transform: uppercase;">
                                        <?php echo $row['type']; ?>
                                    </span>
                                </td>
                                <td style="text-align: right; font-weight: 700; font-size: 1rem; color: <?php echo ($row['sender_id'] == $user_id) ? 'var(--danger)' : 'var(--success)'; ?>;">
                                    <?php echo ($row['sender_id'] == $user_id) ? '-' : '+'; ?> <?php echo formatCurrency($row['amount']); ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                            <i data-lucide="file-x" style="width: 48px; height: 48px; margin-bottom: 1rem; color: var(--border);"></i>
                            <p>No transaction history found.</p>
                        </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
@media print {
    .sidebar, .top-nav, .no-print, .btn { display: none !important; }
    .main-content { margin-left: 0 !important; padding: 0 !important; }
    .glass { box-shadow: none !important; border: 1px solid #eee !important; }
    body { background: white !important; color: black !important; }
    th { border-bottom: 2px solid #000 !important; }
}
</style>

<?php require_once '../includes/footer.php'; ?>
