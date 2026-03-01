<?php
require_once '../includes/header.php';
require_once '../includes/auth.php';
checkAdminLogin();

$transactions = $conn->query("
    SELECT t.*, u_send.name as sender_name, u_recv.name as receiver_name 
    FROM transactions t
    LEFT JOIN users u_send ON t.sender_id = u_send.id
    LEFT JOIN users u_recv ON t.receiver_id = u_recv.id
    ORDER BY t.created_at DESC
");
?>

<div class="animate-fade">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Global Transaction Logs</h2>
        <a href="dashboard.php" class="btn btn-outline" style="font-size: 0.875rem;">Back to Dashboard</a>
    </div>

    <div class="card glass" style="padding: 2rem;">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sender</th>
                        <th>Receiver</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($transactions->num_rows > 0): ?>
                        <?php while ($row = $transactions->fetch_assoc()): ?>
                            <tr>
                                <td style="font-family: monospace; color: var(--text-muted);">#<?php echo $row['id']; ?></td>
                                <td><?php echo $row['sender_name'] ?? 'SYSTEM'; ?></td>
                                <td><?php echo $row['receiver_name'] ?? '-'; ?></td>
                                <td style="font-weight: 600;"><?php echo formatCurrency($row['amount']); ?></td>
                                <td><span style="background: rgba(99, 102, 241, 0.1); color: var(--primary); padding: 4px 8px; border-radius: 4px; font-size: 0.75rem;"><?php echo strtoupper($row['type']); ?></span></td>
                                <td style="font-size: 0.875rem; color: var(--text-muted);"><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center; padding: 2rem;">No logs found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
