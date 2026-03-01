<?php
require_once '../includes/header.php';
require_once '../includes/auth.php';
checkAdminLogin();

$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>

<div class="animate-fade">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>User Directory</h2>
        <a href="dashboard.php" class="btn btn-outline" style="font-size: 0.875rem;">Back to Dashboard</a>
    </div>

    <div class="card glass" style="padding: 2rem;">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Account No</th>
                        <th>Email</th>
                        <th>Balance</th>
                        <th>Joined Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users->num_rows > 0): ?>
                        <?php while ($row = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td style="font-weight: 600;"><?php echo $row['name']; ?></td>
                                <td style="font-family: monospace;"><?php echo $row['account_number']; ?></td>
                                <td style="color: var(--text-muted);"><?php echo $row['email']; ?></td>
                                <td style="font-weight: 600; color: var(--success);"><?php echo formatCurrency($row['balance']); ?></td>
                                <td style="font-size: 0.875rem; color: var(--text-muted);"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td style="text-align: right;">
                                    <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-outline" style="padding: 0.5rem 0.875rem; font-size: 0.8125rem;" title="Edit User">
                                        <i data-lucide="pencil" style="width: 16px; height: 16px;"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center; padding: 2rem;">No users found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
