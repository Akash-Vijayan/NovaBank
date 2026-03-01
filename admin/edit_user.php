<?php
require_once '../includes/header.php';
require_once '../includes/auth.php';
checkAdminLogin();

if (!isset($_GET['id'])) {
    header("Location: view_users.php");
    exit();
}

$id = (int)$_GET['id'];
$user = $conn->query("SELECT * FROM users WHERE id = $id")->fetch_assoc();

if (!$user) {
    header("Location: view_users.php");
    exit();
}

if (isset($_POST['update_user'])) {
    $balance = (float)$_POST['balance'];
    $pin = $_POST['pin'];
    
    if (!empty($pin)) {
        $hashed_pin = password_hash($pin, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET balance = ?, transaction_pin = ? WHERE id = ?");
        $stmt->bind_param("dsi", $balance, $hashed_pin, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET balance = ? WHERE id = ?");
        $stmt->bind_param("di", $balance, $id);
    }
    
    if ($stmt->execute()) {
        $_SESSION['msg'] = "User updated successfully!";
        $_SESSION['msg_type'] = "success";
        header("Location: view_users.php");
        exit();
    } else {
        $error = "Update failed!";
    }
}
?>

<div class="animate-fade" style="max-width: 600px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1>Edit User: <?php echo $user['name']; ?></h1>
            <p class="text-muted">Account: <?php echo $user['account_number']; ?></p>
        </div>
        <a href="view_users.php" class="btn btn-outline">Back</a>
    </div>

    <div class="card glass">
        <form method="POST">
            <div class="form-group form-floating">
                <input type="number" name="balance" id="balance" step="0.01" class="form-control" value="<?php echo $user['balance']; ?>" required>
                <label for="balance">Account Balance ($)</label>
            </div>

            <div class="form-group form-floating">
                <input type="text" name="pin" id="pin" class="form-control" placeholder=" " maxlength="4">
                <label for="pin">New Transaction PIN (Leave blank to keep current)</label>
            </div>

            <button type="submit" name="update_user" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                <i data-lucide="save" style="width: 18px; height: 18px;"></i> Save Changes
            </button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
