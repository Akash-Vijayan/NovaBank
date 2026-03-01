<?php
require_once '../includes/header.php';
require_once '../includes/auth.php';
checkAdminLogin();

// Fetch Stats
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_transactions = $conn->query("SELECT COUNT(*) as count FROM transactions")->fetch_assoc()['count'];
$pending_loans = $conn->query("SELECT COUNT(*) as count FROM loans WHERE status = 'pending'")->fetch_assoc()['count'];
$total_deposits = $conn->query("SELECT SUM(balance) as total FROM users")->fetch_assoc()['total'];
?>

<div class="animate-fade">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3.5rem;">
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <div style="background: var(--primary); color: white; width: 64px; height: 64px; border-radius: 18px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="shield-check" style="width: 32px; height: 32px;"></i>
            </div>
            <div>
                <h1>Admin Control Center</h1>
                <p class="text-muted">Executive overview of global system operations.</p>
            </div>
        </div>
        <div style="display: flex; gap: 12px;">
             <a href="view_users.php" class="btn btn-primary">
                <i data-lucide="users" style="width: 18px; height: 18px;"></i> Manage Users
             </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="card-grid">
        <div class="card glass animate-fade">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 1rem;">
                <div style="background: rgba(99, 102, 241, 0.1); color: var(--primary); padding: 10px; border-radius: 12px;">
                    <i data-lucide="users" style="width: 24px; height: 24px;"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">ACTIVE USERS</div>
                    <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $total_users; ?></div>
                </div>
            </div>
            <div style="font-size: 0.75rem; color: var(--success); font-weight: 600;">+3 new this week</div>
        </div>

        <div class="card glass animate-fade" style="animation-delay: 0.1s;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 1rem;">
                <div style="background: rgba(34, 197, 94, 0.1); color: var(--success); padding: 10px; border-radius: 12px;">
                    <i data-lucide="wallet" style="width: 24px; height: 24px;"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">TOTAL DEPOSITS</div>
                    <div style="font-size: 1.5rem; font-weight: 700;"><?php echo formatCurrency($total_deposits); ?></div>
                </div>
            </div>
            <div style="font-size: 0.75rem; color: var(--text-muted);">Liquidity: 100%</div>
        </div>

        <div class="card glass animate-fade" style="animation-delay: 0.2s;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 1rem;">
                <div style="background: rgba(245, 158, 11, 0.1); color: var(--warning); padding: 10px; border-radius: 12px;">
                    <i data-lucide="landmark" style="width: 24px; height: 24px;"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">LOAN APPLICATIONS</div>
                    <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $pending_loans; ?></div>
                </div>
            </div>
            <div style="font-size: 0.75rem; color: var(--warning); font-weight: 600;">Requires attention</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
        <!-- System Activity Log (Simplified) -->
        <div class="card glass">
            <h3>Quick Management</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-top: 2rem;">
                <a href="view_users.php" class="btn btn-outline" style="flex-direction: column; padding: 2rem 1rem; height: auto; gap: 12px;">
                     <div style="background: rgba(88, 80, 236, 0.08); padding: 10px; border-radius: 12px;">
                        <i data-lucide="user-cog" style="width: 24px; height: 24px; color: var(--primary);"></i>
                     </div>
                     <span style="font-weight: 700; font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.05em;">User Directory</span>
                </a>
                <a href="view_loans.php" class="btn btn-outline" style="flex-direction: column; padding: 2rem 1rem; height: auto; gap: 12px;">
                     <div style="background: rgba(88, 80, 236, 0.08); padding: 10px; border-radius: 12px;">
                        <i data-lucide="file-check" style="width: 24px; height: 24px; color: var(--primary);"></i>
                     </div>
                     <span style="font-weight: 700; font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.05em;">Loan Requests</span>
                </a>
                <a href="view_transactions.php" class="btn btn-outline" style="flex-direction: column; padding: 2rem 1rem; height: auto; gap: 12px;">
                     <div style="background: rgba(88, 80, 236, 0.08); padding: 10px; border-radius: 12px;">
                        <i data-lucide="activity" style="width: 24px; height: 24px; color: var(--primary);"></i>
                     </div>
                     <span style="font-weight: 700; font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.05em;">Global Logs</span>
                </a>
                <div class="btn btn-outline" style="flex-direction: column; padding: 2rem 1rem; height: auto; gap: 12px; opacity: 0.5; cursor: not-allowed;">
                     <div style="background: rgba(107, 114, 128, 0.1); padding: 10px; border-radius: 12px;">
                        <i data-lucide="settings" style="width: 24px; height: 24px;"></i>
                     </div>
                     <span style="font-weight: 700; font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.05em;">System Setup</span>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="card glass">
            <h3>System Status</h3>
            <div style="margin-top: 1.5rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span class="text-muted">Server Status</span>
                    <span style="color: var(--success); font-weight: 700;">ONLINE</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span class="text-muted">Database Engine</span>
                    <span>MySQL 8.0</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span class="text-muted">PHP Version</span>
                    <span>v8.1.0</span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
