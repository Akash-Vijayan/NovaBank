<?php
require_once '../includes/header.php';
require_once '../includes/auth.php';
checkUserLogin();

$user = getUserById($_SESSION['user_id'], $conn);
?>

<div class="animate-fade" style="max-width: 800px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div style="background: rgba(99, 102, 241, 0.1); color: var(--primary); width: 80px; height: 80px; border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
            <i data-lucide="user-circle" style="width: 40px; height: 40px;"></i>
        </div>
        <h1>Account Profile</h1>
        <p class="text-muted">Manage your personal information and security settings.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2.5rem;">
        <!-- Profile Card -->
        <div class="card glass" style="text-align: center;">
            <div style="position: relative; width: 120px; height: 120px; margin: 0 auto 1.5rem;">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['name']); ?>&background=6366f1&color=fff&size=256" 
                     alt="Profile" style="width: 100%; height: 100%; border-radius: 50%; border: 4px solid var(--primary);">
                <label for="profile_upload" style="position: absolute; bottom: 0; right: 0; background: var(--primary); color: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 3px solid var(--bg-card);">
                    <i data-lucide="camera" style="width: 16px; height: 16px;"></i>
                </label>
                <input type="file" id="profile_upload" style="display: none;">
            </div>
            <h2 style="margin-bottom: 0.25rem;"><?php echo $user['name']; ?></h2>
            <p class="text-muted" style="font-size: 0.875rem; margin-bottom: 1.5rem;">Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; text-align: left; background: var(--bg-body); padding: 1.25rem; border-radius: 16px;">
                <div>
                    <div style="font-size: 0.7rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Account No</div>
                    <div style="font-weight: 600; font-size: 0.9rem;"><?php echo $user['account_number']; ?></div>
                </div>
                <div>
                    <div style="font-size: 0.7rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">A/C Type</div>
                    <div style="font-weight: 600; font-size: 0.9rem;">Premium Account</div>
                </div>
            </div>
        </div>

        <!-- Settings / Info -->
        <div class="card glass">
            <h3 style="margin-bottom: 1.5rem;">Personal Details</h3>
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="background: var(--bg-body); padding: 10px; border-radius: 12px; color: var(--primary);">
                        <i data-lucide="mail" style="width: 20px; height: 20px;"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Email Address</div>
                        <div style="font-weight: 600;"><?php echo $user['email']; ?></div>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="background: var(--bg-body); padding: 10px; border-radius: 12px; color: var(--primary);">
                        <i data-lucide="shield" style="width: 20px; height: 20px;"></i>
                    </div>
                    <div style="flex: 1;">
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Transaction PIN</div>
                        <div style="font-weight: 600;">•••• (Set)</div>
                    </div>
                    <a href="change_pin.php" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.75rem;">Modify</a>
                </div>

                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="background: var(--bg-body); padding: 10px; border-radius: 12px; color: var(--primary);">
                        <i data-lucide="bell-ring" style="width: 20px; height: 20px;"></i>
                    </div>
                    <div style="flex: 1;">
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Notifications</div>
                        <div style="font-weight: 600;">Email & SMS Enabled</div>
                    </div>
                    <div class="switch" style="transform: scale(0.7);">
                        <input type="checkbox" checked disabled>
                        <span class="slider"></span>
                    </div>
                </div>
            </div>

            <div style="margin-top: 2rem; border-top: 1px solid var(--border); padding-top: 1.5rem;">
                <a href="logout.php" class="btn btn-outline" style="width: 100%; justify-content: center; color: var(--danger); border-color: var(--danger);">
                    <i data-lucide="log-out" style="width: 18px; height: 18px;"></i> Sign Out of Session
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
