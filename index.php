<?php
require_once 'includes/header.php';

// Redirect if user already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: user/dashboard.php");
    exit();
}
?>

<!-- Landing Page Navigation -->
<nav style="display: flex; justify-content: space-between; align-items: center; padding: 2.5rem 5%; position: absolute; top: 0; left: 0; width: 100%; z-index: 100;">
    <div style="display: flex; align-items: center; gap: 12px;">
        <div style="background: linear-gradient(135deg, var(--primary), #818cf8); width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 16px var(--primary-glow);">
            <i data-lucide="shield" style="color: white; width: 24px; height: 24px;"></i>
        </div>
        <span style="font-family: 'Outfit', sans-serif; font-size: 1.5rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.04em;">Neo<span style="color: var(--primary);">Bank</span></span>
    </div>
    <div style="display: flex; gap: 2rem; align-items: center;">
        <a href="user/login.php" style="color: var(--text-main); font-weight: 700; text-decoration: none; font-size: 0.9rem;">Sign In</a>
        <a href="user/register.php" class="btn btn-primary" style="padding: 0.75rem 1.5rem;">Join the Future</a>
    </div>
</nav>

<div class="animate-fade" style="height: 100vh; overflow: hidden; display: flex; flex-direction: column; justify-content: center; padding: 0 5%; position: relative;">
    <!-- Hero Section -->
    <div style="text-align: center; margin-bottom: 3rem; margin-top: -40px;">
        <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(88, 80, 236, 0.08); padding: 8px 16px; border-radius: 100px; color: var(--primary); font-weight: 700; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1.5rem; border: 1px solid rgba(88, 80, 236, 0.1);">
            <i data-lucide="sparkles" style="width: 14px; height: 14px;"></i> The 2026 standard has arrived
        </div>
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 4.5rem; margin-bottom: 1rem; background: linear-gradient(to bottom right, var(--text-main), var(--text-muted)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; letter-spacing: -0.05em; line-height: 1.1;">
            Banking for the<br>Digital Age
        </h1>
        <p style="font-size: 1.125rem; color: var(--text-muted); max-width: 550px; margin: 0 auto 2.5rem; line-height: 1.6; font-weight: 500;">
            Experience a new standard of banking with our secure, fast, and <span style="color: var(--primary); font-weight: 700;">Neo-Premium</span> interface. Built for tomorrow.
        </p>
        
        <div style="display: flex; gap: 1rem; justify-content: center; align-items: center;">
            <a href="user/register.php" class="btn btn-primary" style="padding: 1.25rem 2.5rem; font-size: 1rem; border-radius: 18px;">
                 Get Started <i data-lucide="arrow-right" style="margin-left: 8px; width: 18px;"></i>
            </a>
            <a href="user/login.php" class="btn btn-outline" style="padding: 1.25rem 2.5rem; font-size: 1rem; border-radius: 18px;">
                Learn More
            </a>
        </div>
    </div>

    <!-- Feature Section -->
    <div id="features" class="card-grid" style="max-width: 1100px; margin: 0 auto; width: 100%;">
        <div class="card glass animate-fade" style="padding: 2rem 1.75rem; text-align: left;">
            <div style="background: rgba(88, 80, 236, 0.08); width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; border: 1px solid rgba(88, 80, 236, 0.1);">
                <i data-lucide="shield-check" style="width: 28px; height: 28px; color: var(--primary);"></i>
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem;">Vault Security</h3>
            <p style="color: var(--text-muted); font-size: 0.875rem; line-height: 1.5;">Military-grade encryption and secure identity multi-factor verification.</p>
        </div>
        
        <div class="card glass animate-fade" style="padding: 2rem 1.75rem; text-align: left; animation-delay: 0.1s;">
            <div style="background: rgba(34, 197, 94, 0.08); width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; border: 1px solid rgba(34, 197, 94, 0.1);">
                <i data-lucide="zap" style="width: 28px; height: 28px; color: var(--success);"></i>
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem;">Instant Velocity</h3>
            <p style="color: var(--text-muted); font-size: 0.875rem; line-height: 1.5;">Move your assets across borders and currencies in milliseconds.</p>
        </div>
        
        <div class="card glass animate-fade" style="padding: 2rem 1.75rem; text-align: left; animation-delay: 0.2s;">
            <div style="background: rgba(99, 102, 241, 0.08); width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; border: 1px solid rgba(99, 102, 241, 0.1);">
                <i data-lucide="pie-chart" style="width: 28px; height: 28px; color: var(--primary);"></i>
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem;">Deep Intelligence</h3>
            <p style="color: var(--text-muted); font-size: 0.875rem; line-height: 1.5;">Automated spending analysis and growth forecasting visualization.</p>
        </div>
    </div>

    <!-- Footnote - Absolute Bottom -->
    <div style="position: absolute; bottom: 30px; left: 0; width: 100%; text-align: center;">
        <p style="font-size: 0.75rem; color: var(--text-muted); font-weight: 500;">
            © <?php echo date('Y'); ?> Neo Bank. 
            <a href="admin/login.php" style="margin-left: 15px; color: var(--primary); text-decoration: none; font-weight: 700;">Admin Dashboard</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
