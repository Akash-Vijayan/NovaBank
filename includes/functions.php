<?php
// Core helper functions

/**
 * Generate a random 10-digit account number
 */
function generateAccountNumber($conn) {
    $unique = false;
    $account_number = "";
    while (!$unique) {
        $account_number = "10" . str_pad(rand(0, 99999999), 8, "0", STR_PAD_LEFT);
        $check = $conn->query("SELECT id FROM users WHERE account_number = '$account_number'");
        if ($check->num_rows == 0) {
            $unique = true;
        }
    }
    return $account_number;
}

/**
 * Sanitize user input
 */
function sanitize($data, $conn) {
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($data))));
}

function addNotification($user_id, $title, $message, $type = 'info') {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $title, $message, $type);
    return $stmt->execute();
}

function mysqli_real_escape_with_entities($conn, $data) {
    return mysqli_real_escape_string($conn, htmlspecialchars($data));
}

/**
 * Format currency using global config
 */
function formatCurrency($amount) {
    global $appConfig;
    $symbol = isset($appConfig['currency']) ? $appConfig['currency'] : '$';
    return $symbol . number_format($amount, 2);
}

/**
 * Render a premium glass card (DRY Principle)
 */
function renderGlassCard($title, $content, $style = "") {
    echo "<div class='card glass' style='$style'>";
    if ($title) echo "<h3 style='margin-bottom: 1.5rem;'>$title</h3>";
    echo $content;
    echo "</div>";
}

/**
 * Redirect with message
 */
function redirect($url, $message = "", $type = "success") {
    if ($message) {
        $_SESSION['msg'] = $message;
        $_SESSION['msg_type'] = $type;
    }
    header("Location: $url");
    exit();
}

/**
 * Get user details by ID
 */
function getUserById($id, $conn) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

/**
 * Get user details by account number
 */
function getUserByAccountNumber($acc_num, $conn) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE account_number = ?");
    $stmt->bind_param("s", $acc_num);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
?>
