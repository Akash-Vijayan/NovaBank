<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['admin_login'])) {
    $username = sanitize($_POST['username'], $conn);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['msg'] = "Admin Login Successful!";
            $_SESSION['msg_type'] = "success";
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['msg'] = "Invalid password!";
            $_SESSION['msg_type'] = "danger";
        }
    } else {
        $_SESSION['msg'] = "Admin username not found!";
        $_SESSION['msg_type'] = "danger";
    }
}

require_once '../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-container glass animate-fade">
    <h2 style="text-align: center; margin-bottom: 2rem;">Admin Access</h2>
    
    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-<?php echo $_SESSION['msg_type']; ?>">
            <?php echo $_SESSION['msg']; unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" placeholder="admin" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" name="admin_login" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Login to Panel</button>
    </form>
    
    <div style="text-align: center; margin-top: 1.5rem; font-size: 0.875rem;">
        <a href="../index.php" style="color: var(--text-muted); text-decoration: none;">Back to Home</a>
    </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
