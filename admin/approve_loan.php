<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
checkAdminLogin();

if (isset($_GET['id']) && isset($_GET['action'])) {
    $loan_id = (int)$_GET['id'];
    $action = $_GET['action'] == 'approve' ? 'approved' : 'rejected';

    $conn->begin_transaction();
    try {
        // Update loan status
        $stmt = $conn->prepare("UPDATE loans SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $action, $loan_id);
        $stmt->execute();

        if ($action == 'approved') {
            // Fetch loan details to credit user
            $loan = $conn->query("SELECT user_id, amount FROM loans WHERE id = $loan_id")->fetch_assoc();
            $user_id = $loan['user_id'];
            $amount = $loan['amount'];

            // Credit user balance
            $conn->query("UPDATE users SET balance = balance + $amount WHERE id = $user_id");

            // Insert transaction log
            $stmt2 = $conn->prepare("INSERT INTO transactions (receiver_id, amount, type, description) VALUES (?, ?, 'loan', ?)");
            $desc = "Approved Loan Credit";
            $stmt2->bind_param("ids", $user_id, $amount, $desc);
            $stmt2->execute();
        }

        $conn->commit();
        $_SESSION['msg'] = "Loan " . ucfirst($action) . " successfully!";
        $_SESSION['msg_type'] = "success";
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['msg'] = "Action failed!";
        $_SESSION['msg_type'] = "danger";
    }
}

header("Location: view_loans.php");
exit();
?>
