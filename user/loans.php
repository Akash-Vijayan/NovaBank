<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
checkUserLogin();

$user = getUserById($_SESSION['user_id'], $conn);

if (isset($_POST['apply_loan'])) {
    $amount = (float)$_POST['amount'];
    $purpose = sanitize($_POST['purpose'], $conn);
    
    if ($amount <= 0) {
        $_SESSION['msg'] = "Invalid amount!";
        $_SESSION['msg_type'] = "danger";
    } else {
        $stmt = $conn->prepare("INSERT INTO loans (user_id, amount, purpose, status) VALUES (?, ?, ?, 'pending')");
        $stmt->bind_param("ids", $user['id'], $amount, $purpose);
        
        if ($stmt->execute()) {
            $_SESSION['msg'] = "Loan application submitted! Awaiting admin approval.";
            $_SESSION['msg_type'] = "success";
        } else {
            $_SESSION['msg'] = "Submission failed!";
            $_SESSION['msg_type'] = "danger";
        }
    }
}

// Fetch user's loans
$loans = $conn->query("SELECT * FROM loans WHERE user_id = " . $user['id'] . " ORDER BY created_at DESC");

require_once '../includes/header.php';
?>

<div class="animate-fade" style="max-width: 800px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div style="background: rgba(99, 102, 241, 0.1); color: var(--primary); width: 80px; height: 80px; border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
            <i data-lucide="landmark" style="width: 40px; height: 40px;"></i>
        </div>
        <h1>Loan Center</h1>
        <p class="text-muted" style="max-width: 500px; margin: 0 auto;">Grow your possibilities with our low-interest, transparent credit facilities.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">
        <!-- Application Form -->
        <div class="card glass">
            <h3 style="margin-bottom: 1.5rem;">Apply for Credit</h3>
            <form method="POST">
                <div class="form-group form-floating">
                    <input type="number" name="amount" id="amount" step="100" class="form-control" placeholder=" " required>
                    <label for="amount">Requested Amount ($)</label>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 5px;">Min: $500, Max: $50,000</p>
                </div>

                <div class="form-group form-floating">
                    <select name="purpose" id="purpose" class="form-control" style="padding-top: 1.25rem;">
                        <option value="Personal">Personal Loan</option>
                        <option value="Business">Business Expansion</option>
                        <option value="Education">Education / Tuition</option>
                        <option value="Home">Home Improvement</option>
                    </select>
                    <label for="purpose">Loan Purpose</label>
                </div>

                <div class="form-group" style="background: var(--bg-body); padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem;">
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 5px;">Estimated Rate</div>
                    <div style="font-weight: 700; color: var(--success);">7.9% Fixed p.a.</div>
                </div>

                <button type="submit" name="apply_loan" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <i data-lucide="chevron-right" style="width: 18px; height: 18px;"></i> Submit Application
                </button>
            </form>
        </div>

        <!-- Active Requests -->
        <div class="card glass">
            <h3 style="margin-bottom: 1.5rem;">Application Status</h3>
            <?php if ($loans->num_rows > 0): ?>
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <?php while ($row = $loans->fetch_assoc()): ?>
                        <div style="position: relative; padding-left: 20px; border-left: 2px solid <?php 
                            echo $row['status'] == 'approved' ? 'var(--success)' : ($row['status'] == 'rejected' ? 'var(--danger)' : 'var(--border)'); 
                        ?>;">
                            <div style="font-weight: 700; font-size: 1rem; color: var(--text-main);">
                                <?php echo formatCurrency($row['amount']); ?> Loan
                            </div>
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin: 4px 0;">
                                Created on <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                            </div>
                            <span style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: <?php 
                                echo $row['status'] == 'approved' ? 'var(--success)' : ($row['status'] == 'rejected' ? 'var(--danger)' : 'var(--warning)'); 
                            ?>;">
                                ● <?php echo $row['status']; ?>
                            </span>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem 1rem; border: 2px dashed var(--border); border-radius: 20px;">
                    <div style="background: var(--bg-body); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                        <i data-lucide="clipboard-list" style="width: 24px; height: 24px; color: var(--text-muted); opacity: 0.5;"></i>
                    </div>
                    <h4 style="color: var(--text-main); margin-bottom: 0.5rem;">No active requests</h4>
                    <p style="font-size: 0.8125rem; color: var(--text-muted);">Apply for a loan on the left to start building your credit profile.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
