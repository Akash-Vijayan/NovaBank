<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';

// Portal Detection Logic
$current_script = $_SERVER['PHP_SELF'];
$is_admin_portal = strpos($current_script, '/Banking/admin/') !== false;
$is_user_portal = strpos($current_script, '/Banking/user/') !== false;
$is_auth_page = (
    strpos($current_script, 'login.php') !== false || 
    strpos($current_script, 'register.php') !== false || 
    strpos($current_script, 'index.php') !== false ||
    strpos($current_script, 'verify_otp.php') !== false
);

// Determine which side of the UI to show
$show_sidebar = (isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])) && !$is_auth_page;
$portal_label = $is_admin_portal ? 'ADMIN PANEL' : $appConfig['app_name'];
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo $appConfig['theme_default'] ?? 'light'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($is_admin_portal ? 'Admin | ' : '') . $appConfig['app_name']; ?></title>
    <meta name="description" content="<?php echo $appConfig['meta_description']; ?>">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/Banking/assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        // Immediate theme application to prevent FOUC
        (function() {
            const savedTheme = localStorage.getItem('theme') || '<?php echo $appConfig['theme_default'] ?? 'light'; ?>';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
</head>
<body>
    <!-- Global Mesh Gradient Backdrop -->
    <div class="mesh-gradient">
        <div class="mesh-ball" style="width: 600px; height: 600px; background: rgba(88, 80, 236, 0.4); top: -200px; left: -200px;"></div>
        <div class="mesh-ball" style="width: 500px; height: 500px; background: rgba(129, 140, 248, 0.3); bottom: -100px; right: -100px; animation-delay: -5s;"></div>
        <div class="mesh-ball" style="width: 400px; height: 400px; background: rgba(99, 102, 241, 0.2); top: 30%; left: 60%; animation-delay: -10s;"></div>
    </div>

    <?php if ($show_sidebar): ?>
    <div class="layout">
        <!-- Sidebar -->
        <aside class="sidebar glass" id="sidebar">
            <div class="logo" style="display: flex; align-items: center; gap: 12px; margin-bottom: 3.5rem; padding-left: 0.5rem;">
            <div style="background: linear-gradient(135deg, var(--primary), #818cf8); width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 16px var(--primary-glow);">
                <i data-lucide="shield" style="color: white; width: 24px; height: 24px;"></i>
            </div>
            <span class="logo-text" style="font-family: 'Outfit', sans-serif; font-size: 1.5rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.04em;">Neo<span style="color: var(--primary);">Bank</span></span>
        </div>

            <nav style="display: flex; flex-direction: column; gap: 0.75rem; margin-top: 1.5rem;">
                <?php if ($is_admin_portal): ?>
                    <a href="/Banking/admin/dashboard.php" class="btn btn-outline" title="Dashboard">
                        <i data-lucide="layout-dashboard" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                    <a href="/Banking/admin/view_users.php" class="btn btn-outline" title="Users">
                        <i data-lucide="users" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">User Directory</span>
                    </a>
                    <a href="/Banking/admin/view_transactions.php" class="btn btn-outline" title="Logs">
                        <i data-lucide="activity" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">Transactions</span>
                    </a>
                    <a href="/Banking/admin/view_loans.php" class="btn btn-outline" title="Loans">
                        <i data-lucide="landmark" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">Loan Requests</span>
                    </a>
                    <a href="/Banking/admin/logout.php" class="btn btn-outline" style="margin-top: auto; color: var(--danger);" title="Logout">
                        <i data-lucide="log-out" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">Logout</span>
                    </a>
                <?php else: ?>
                    <a href="/Banking/user/dashboard.php" class="btn btn-outline" title="Dashboard">
                        <i data-lucide="layout-dashboard" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                    <a href="/Banking/user/deposit.php" class="btn btn-outline" title="Deposit">
                        <i data-lucide="arrow-down-to-line" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">Deposit</span>
                    </a>
                    <a href="/Banking/user/withdraw.php" class="btn btn-outline" title="Withdraw">
                        <i data-lucide="arrow-up-from-line" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">Withdraw</span>
                    </a>
                    <a href="/Banking/user/transfer.php" class="btn btn-outline" title="Transfer">
                        <i data-lucide="send" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">Transfer</span>
                    </a>
                    <a href="/Banking/user/transactions.php" class="btn btn-outline" title="History">
                        <i data-lucide="history" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">History</span>
                    </a>
                    <a href="/Banking/user/bills.php" class="btn btn-outline" title="Bills">
                        <i data-lucide="receipt" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">Bills</span>
                    </a>
                    <a href="/Banking/user/loans.php" class="btn btn-outline" title="Loans">
                        <i data-lucide="landmark" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">Loans</span>
                    </a>
                    <a href="/Banking/user/profile.php" class="btn btn-outline" title="Profile">
                        <i data-lucide="user" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">Profile</span>
                    </a>
                    <a href="/Banking/user/logout.php" class="btn btn-outline" style="margin-top: auto; color: var(--danger);" title="Logout">
                        <i data-lucide="log-out" style="width: 20px; height: 20px;"></i>
                        <span class="nav-text">Logout</span>
                    </a>
                <?php endif; ?>
            </nav>
        </aside>

        <main class="main-content">
            <!-- Top Navigation -->
            <header class="top-nav">
                <button id="sidebar-toggle" class="btn btn-outline btn-icon" title="Toggle Sidebar">
                    <i data-lucide="menu" style="width: 20px; height: 20px;"></i>
                </button>
                
                <div style="flex: 1;"></div>

                <button id="theme-toggle-btn" class="theme-toggle no-spin" title="Toggle Theme">
                    <i data-lucide="sun" class="sun-icon"></i>
                    <i data-lucide="moon" class="moon-icon"></i>
                </button>

                <?php
                $notifications = [];
                $unread_count = 0;
                if (isset($_SESSION['user_id'])) {
                    $u_id = $_SESSION['user_id'];
                    $notif_res = $conn->query("SELECT * FROM notifications WHERE user_id = $u_id ORDER BY created_at DESC LIMIT 5");
                    while($n = $notif_res->fetch_assoc()) $notifications[] = $n;
                    
                    $count_res = $conn->query("SELECT COUNT(*) as count FROM notifications WHERE user_id = $u_id AND is_read = 0");
                    $unread_count = $count_res->fetch_assoc()['count'];
                }
                ?>
                <div class="notif-badge" title="Notifications">
                    <i data-lucide="bell" style="width: 22px; height: 22px;"></i>
                    <?php if ($unread_count > 0): ?>
                        <span class="badge"><?php echo $unread_count; ?></span>
                    <?php endif; ?>
                    
                    <div class="notif-dropdown">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding: 0 0.5rem;">
                            <h3 style="margin: 0; font-size: 1.125rem;">Notifications</h3>
                            <?php if ($unread_count > 0): ?>
                                <button onclick="markAllRead()" class="btn-text" style="background: none; border: none; font-size: 0.75rem; color: var(--primary); font-weight: 700; cursor: pointer; padding: 4px 8px; border-radius: 8px; transition: var(--transition);">Mark all as read</button>
                            <?php endif; ?>
                        </div>
                        
                        <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                            <?php if (empty($notifications)): ?>
                                <div style="text-align: center; padding: 2rem 1rem; opacity: 0.5;">
                                    <i data-lucide="bell-off" style="width: 32px; height: 32px; margin-bottom: 0.5rem;"></i>
                                    <p style="font-size: 0.8125rem;">No notifications yet</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($notifications as $notif): 
                                    $icon = 'info';
                                    $color = 'var(--primary)';
                                    if ($notif['type'] == 'success') { $icon = 'check-circle'; $color = 'var(--electric-success)'; }
                                    elseif ($notif['type'] == 'warning') { $icon = 'alert-triangle'; $color = 'var(--electric-warning)'; }
                                    elseif ($notif['type'] == 'danger') { $icon = 'x-circle'; $color = 'var(--electric-danger)'; }
                                ?>
                                    <div class="notif-item <?php echo $notif['is_read'] ? 'read' : 'unread'; ?>">
                                        <div class="notif-icon" style="color: <?php echo $color; ?>;">
                                            <i data-lucide="<?php echo $icon; ?>" style="width: 20px; height: 20px;"></i>
                                        </div>
                                        <div>
                                            <div style="font-size: 0.875rem; font-weight: 800; color: var(--text-main); margin-bottom: 2px;"><?php echo $notif['title']; ?></div>
                                            <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 500; line-height: 1.4;"><?php echo $notif['message']; ?></div>
                                            <div style="font-size: 0.65rem; color: var(--text-muted); margin-top: 6px; opacity: 0.6;">
                                                <?php 
                                                $time = strtotime($notif['created_at']);
                                                $diff = time() - $time;
                                                if ($diff < 60) echo "Just now";
                                                elseif ($diff < 3600) echo floor($diff/60) . " mins ago";
                                                elseif ($diff < 86400) echo floor($diff/3600) . " hours ago";
                                                else echo date('M d', $time);
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <a href="<?php echo $is_admin_portal ? '#' : 'transactions.php'; ?>" style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 1.5rem; padding: 1rem; background: var(--bg-body); border-radius: 16px; font-size: 0.8125rem; color: var(--text-main); text-decoration: none; font-weight: 700; transition: var(--transition); border: 1px solid var(--border);">
                            View All Activity <i data-lucide="chevron-right" style="width: 16px; height: 16px;"></i>
                        </a>
                    </div>
                </div>
            </header>

            <script>
            function markAllRead() {
                fetch('mark_read.php', {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        location.reload();
                    }
                });
            }
            </script>

            <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert alert-<?php echo $_SESSION['msg_type']; ?> animate-fade" style="margin-bottom: 2rem;">
                    <?php echo $_SESSION['msg']; unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
                </div>
            <?php endif; ?>
    <?php else: ?>
        <div class="container animate-fade">
            <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert alert-<?php echo $_SESSION['msg_type']; ?>" style="margin-top: 2rem;">
                    <?php echo $_SESSION['msg']; unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
