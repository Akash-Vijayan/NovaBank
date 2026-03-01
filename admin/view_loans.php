<?php
require_once '../includes/header.php';
require_once '../includes/auth.php';
checkAdminLogin();

$loans = $conn->query("
    SELECT l.*, u.name as user_name, u.account_number 
    FROM loans l 
    JOIN users u ON l.user_id = u.id 
    ORDER BY l.created_at DESC
");
?>

<div class="animate-fade">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem;">
        <div>
            <h1>Loan Requests</h1>
            <p class="text-muted">Review and process credit applications from your customers.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline">
            <i data-lucide="layout-dashboard"></i> Back to Dashboard
        </a>
    </div>

    <div class="card glass">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>User & Account</th>
                        <th>Loan Details</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($loans->num_rows > 0): ?>
                        <?php while ($row = $loans->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 600; font-size: 0.9375rem;"><?php echo $row['user_name']; ?></div>
                                    <div style="font-family: monospace; font-size: 0.75rem; color: var(--text-muted);"><?php echo $row['account_number']; ?></div>
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: var(--text-main);"><?php echo formatCurrency($row['amount']); ?></div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></div>
                                </td>
                                <td>
                                    <span style="font-size: 0.8125rem; background: var(--bg-body); padding: 4px 10px; border-radius: 8px;">
                                        <?php echo $row['purpose'] ?? 'Personal'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 6px; font-size: 0.8125rem; font-weight: 600; color: <?php 
                                        echo $row['status'] == 'approved' ? 'var(--success)' : ($row['status'] == 'rejected' ? 'var(--danger)' : 'var(--warning)'); 
                                    ?>;">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: currentColor;"></div>
                                        <?php echo ucfirst($row['status']); ?>
                                    </div>
                                </td>
                                <td style="text-align: right;">
                                    <?php if ($row['status'] == 'pending'): ?>
                                        <div style="display: inline-flex; gap: 0.5rem;">
                                            <a href="approve_loan.php?id=<?php echo $row['id']; ?>&action=approve" class="btn btn-primary" style="padding: 0.5rem 0.875rem; font-size: 0.8125rem;" title="Approve">
                                                <i data-lucide="check" style="width: 16px; height: 16px;"></i>
                                            </a>
                                            <a href="approve_loan.php?id=<?php echo $row['id']; ?>&action=reject" class="btn btn-outline" style="padding: 0.5rem 0.875rem; font-size: 0.8125rem; color: var(--danger);" title="Reject">
                                                <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <button class="btn btn-outline no-spin" disabled style="padding: 0.4rem 0.75rem; font-size: 0.75rem; opacity: 0.5;">
                                            Processed
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center; padding: 2rem;">No loan applications</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
