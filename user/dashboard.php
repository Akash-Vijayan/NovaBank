<?php
require_once '../includes/header.php';
require_once '../includes/auth.php';
checkUserLogin();

$user = getUserById($_SESSION['user_id'], $conn);
$user_id = $user['id'];

// Calculate Stats for current month
$current_month = date('Y-m-01');
$income_stmt = $conn->prepare("SELECT SUM(amount) as total FROM transactions WHERE receiver_id = ? AND created_at >= ?");
$income_stmt->bind_param("is", $user_id, $current_month);
$income_stmt->execute();
$income = $income_stmt->get_result()->fetch_assoc()['total'] ?? 0;

$expense_stmt = $conn->prepare("SELECT SUM(amount) as total FROM transactions WHERE sender_id = ? AND created_at >= ?");
$expense_stmt->bind_param("is", $user_id, $current_month);
$expense_stmt->execute();
$expense = $expense_stmt->get_result()->fetch_assoc()['total'] ?? 0;

// Fetch last 5 transactions with party names
$stmt = $conn->prepare("
    SELECT t.*, 
           u_s.name as sender_name, 
           u_r.name as receiver_name 
    FROM transactions t
    LEFT JOIN users u_s ON t.sender_id = u_s.id
    LEFT JOIN users u_r ON t.receiver_id = u_r.id
    WHERE t.sender_id = ? OR t.receiver_id = ? 
    ORDER BY t.created_at DESC LIMIT 5
");
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$recent_transactions = $stmt->get_result();
?>

<div class="animate-fade">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem;">
        <div>
            <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.25rem; letter-spacing: -0.03em;">Hello, <?php echo explode(' ', $user['name'])[0]; ?>!</h1>
            <p class="text-muted" style="font-size: 1.1rem;">Good to see you. Here's your Neo Bank overview.</p>
        </div>
        <div class="user-profile-mini" style="display: flex; align-items: center; gap: 16px; background: var(--bg-card); padding: 8px 16px; border-radius: 20px; border: 1px solid var(--border);">
            <div style="text-align: right; display: none; @media (min-width: 640px) { display: block; }">
                <div style="font-weight: 700; font-size: 0.875rem; color: var(--text-main);"><?php echo $user['name']; ?></div>
                <div style="font-size: 0.75rem; color: var(--text-muted); font-family: monospace;"><?php echo $user['account_number']; ?></div>
            </div>
            <div style="width: 48px; height: 48px; border-radius: 50%; background: var(--border); overflow: hidden; border: 2px solid var(--primary); box-shadow: var(--shadow-sm);">
                 <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['name']); ?>&background=5850ec&color=fff" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="card-grid">
        <div class="card glass balance-card animate-fade">
            <h2>Current Balance</h2>
            <div class="amount animate-balance" data-value="<?php echo $user['balance']; ?>">$0.00</div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem; opacity: 0.9; font-size: 0.875rem;">
                <span>Account: <?php echo $user['account_number']; ?></span>
                <i data-lucide="eye" style="width: 16px; height: 16px; cursor: pointer;"></i>
            </div>
        </div>

        <div class="card glass animate-fade" style="animation-delay: 0.1s;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 1rem;">
                <div style="background: rgba(34, 197, 94, 0.1); color: var(--success); padding: 10px; border-radius: 12px;">
                    <i data-lucide="trending-up" style="width: 24px; height: 24px;"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">INCOME THIS MONTH</div>
                    <div style="font-size: 1.25rem; font-weight: 700;"><?php echo formatCurrency($income); ?></div>
                </div>
            </div>
            <div style="height: 4px; background: var(--border); border-radius: 2px; overflow: hidden;">
                <div style="height: 100%; width: <?php echo ($income + $expense) > 0 ? ($income / ($income + $expense) * 100) : 0; ?>%; background: var(--success);"></div>
            </div>
            <p class="text-muted" style="font-size: 0.75rem; margin-top: 0.5rem;">Current month overview</p>
        </div>

        <div class="card glass animate-fade" style="animation-delay: 0.2s;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 1rem;">
                <div style="background: rgba(239, 68, 68, 0.1); color: var(--danger); padding: 10px; border-radius: 12px;">
                    <i data-lucide="trending-down" style="width: 24px; height: 24px;"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">EXPENSES THIS MONTH</div>
                    <div style="font-size: 1.25rem; font-weight: 700;"><?php echo formatCurrency($expense); ?></div>
                </div>
            </div>
            <div style="height: 4px; background: var(--border); border-radius: 2px; overflow: hidden;">
                <div style="height: 100%; width: <?php echo ($income + $expense) > 0 ? ($expense / ($income + $expense) * 100) : 0; ?>%; background: var(--danger);"></div>
            </div>
            <p class="text-muted" style="font-size: 0.75rem; margin-top: 0.5rem;">Spending vs Savings</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
        <!-- Recent Transactions Table -->
        <div class="card glass">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3>Recent Activity</h3>
                <a href="transactions.php" style="color: var(--primary); text-decoration: none; font-size: 0.875rem; font-weight: 600;">View All</a>
            </div>
            <table>
                <tbody>
                    <?php if ($recent_transactions->num_rows > 0): ?>
                        <?php while ($row = $recent_transactions->fetch_assoc()): ?>
                            <tr style="transition: var(--transition);">
                                <td style="padding: 1rem 0;">
                                    <div style="display: flex; align-items: center; gap: 16px;">
                                        <div style="background: var(--bg-body); width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                             <i data-lucide="<?php echo $row['sender_id'] == $user_id ? 'arrow-up-right' : 'arrow-down-left'; ?>" 
                                                style="width: 20px; height: 20px; color: <?php echo $row['sender_id'] == $user_id ? 'var(--danger)' : 'var(--success)'; ?>;"></i>
                                        </div>
                                        <div style="flex: 1;">
                                            <div style="font-weight: 700; font-size: 0.9375rem; color: var(--text-main);">
                                                <?php echo $row['sender_id'] == $user_id ? 'Transfer to ' . $row['receiver_name'] : 'Received from ' . $row['sender_name']; ?>
                                            </div>
                                            <div style="font-size: 0.8125rem; color: var(--text-muted);"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="text-align: right; font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 1rem; color: <?php echo $row['sender_id'] == $user_id ? 'var(--danger)' : 'var(--success)'; ?>;">
                                    <?php echo $row['sender_id'] == $user_id ? '-' : '+'; ?> <?php echo formatCurrency($row['amount']); ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" style="text-align: center; color: var(--text-muted); padding: 5rem 2rem;">
                                <div style="background: var(--bg-body); width: 64px; height: 64px; border-radius: 20px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; opacity: 0.5;">
                                    <i data-lucide="info" style="width: 32px; height: 32px;"></i>
                                </div>
                                <div style="font-weight: 600; font-size: 1rem;">No transactions yet</div>
                                <p style="font-size: 0.8125rem; opacity: 0.7; margin-top: 0.5rem;">Your financial activity will appear here.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Quick Actions -->
        <div class="card glass">
            <h3>Quick Actions</h3>
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;">
                <a href="deposit.php" class="card glass" style="text-align: center; padding: 1.5rem 1rem; text-decoration: none; transition: var(--transition);">
                    <div style="background: rgba(16, 185, 129, 0.1); color: var(--success); width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                        <i data-lucide="arrow-down-to-line" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div style="font-weight: 700; font-size: 0.65rem; color: var(--text-main); text-transform: uppercase; letter-spacing: 0.05em;">Deposit</div>
                </a>
                <a href="withdraw.php" class="card glass" style="text-align: center; padding: 1.5rem 1rem; text-decoration: none; transition: var(--transition);">
                    <div style="background: rgba(239, 68, 68, 0.1); color: var(--danger); width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                        <i data-lucide="arrow-up-from-line" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div style="font-weight: 700; font-size: 0.65rem; color: var(--text-main); text-transform: uppercase; letter-spacing: 0.05em;">Withdraw</div>
                </a>
                <a href="transfer.php" class="card glass" style="text-align: center; padding: 1.5rem 1rem; text-decoration: none; transition: var(--transition);">
                    <div style="background: rgba(99, 102, 241, 0.1); color: var(--primary); width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                        <i data-lucide="send" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div style="font-weight: 700; font-size: 0.65rem; color: var(--text-main); text-transform: uppercase; letter-spacing: 0.05em;">Transfer</div>
                </a>
                <a href="bills.php" class="card glass" style="text-align: center; padding: 1.5rem 1rem; text-decoration: none; transition: var(--transition);">
                    <div style="background: rgba(245, 158, 11, 0.1); color: var(--warning); width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                        <i data-lucide="receipt" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div style="font-weight: 700; font-size: 0.65rem; color: var(--text-main); text-transform: uppercase; letter-spacing: 0.05em;">Pay Bills</div>
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
