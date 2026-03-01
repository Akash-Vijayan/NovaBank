<?php
require_once '../includes/header.php';
require_once '../includes/auth.php';
checkLogin();
?>

<div class="animate-fade" style="max-width: 800px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div style="background: rgba(99, 102, 241, 0.1); color: var(--primary); width: 80px; height: 80px; border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
            <i data-lucide="calculator" style="width: 40px; height: 40px;"></i>
        </div>
        <h1>EMI Calculator</h1>
        <p class="text-muted">Plan your future loans with precision and ease.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">
        <!-- Calculator Inputs -->
        <div class="card glass">
            <h3 style="margin-bottom: 1.5rem;">Loan Details</h3>
            
            <div class="form-group form-floating">
                <input type="number" id="loanAmount" class="form-control" placeholder=" " value="10000">
                <label for="loanAmount">Loan Amount ($)</label>
            </div>

            <div class="form-group form-floating">
                <input type="number" id="interestRate" class="form-control" placeholder=" " value="8.5" step="0.1">
                <label for="interestRate">Interest Rate (% p.a)</label>
            </div>

            <div class="form-group form-floating">
                <input type="number" id="loanTenure" class="form-control" placeholder=" " value="12">
                <label for="loanTenure">Tenure (Months)</label>
            </div>

            <button id="calculateEMI" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                <i data-lucide="calculator" style="width: 18px; height: 18px;"></i> Calculate Now
            </button>
        </div>

        <!-- Result Display -->
        <div class="card glass" style="background: var(--primary); color: white; display: flex; flex-direction: column; justify-content: center; text-align: center;">
            <div style="opacity: 0.9; font-size: 0.875rem; text-transform: uppercase; font-weight: 600; letter-spacing: 1px;">Monthly EMI</div>
            <div id="emiResult" style="font-size: 3rem; font-weight: 800; margin: 1rem 0;">$0.00</div>
            
            <div style="border-top: 1px solid rgba(255,255,255,0.2); padding-top: 1.5rem; margin-top: 1rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <div style="font-size: 0.75rem; opacity: 0.8;">Total Interest</div>
                    <div id="totalInterest" style="font-weight: 700;">$0.00</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; opacity: 0.8;">Total Payment</div>
                    <div id="totalPayment" style="font-weight: 700;">$0.00</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Amortization Chart / Summary -->
    <div class="card glass" style="margin-top: 2rem;">
        <h3>Why Choose Our Loans?</h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 1.5rem;">
            <div style="display: flex; gap: 12px;">
                <i data-lucide="zap" style="color: var(--warning);"></i>
                <p style="font-size: 0.875rem;">Instant approval within 24 hours for verified customers.</p>
            </div>
            <div style="display: flex; gap: 12px;">
                <i data-lucide="percent" style="color: var(--success);"></i>
                <p style="font-size: 0.875rem;">Lowest interest rates starting from 7.5% per annum.</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const calcBtn = document.getElementById('calculateEMI');
    
    const calculate = () => {
        const P = parseFloat(document.getElementById('loanAmount').value);
        const R = parseFloat(document.getElementById('interestRate').value) / 12 / 100;
        const N = parseFloat(document.getElementById('loanTenure').value);

        if (P && R && N) {
            const emi = (P * R * Math.pow(1 + R, N)) / (Math.pow(1 + R, N) - 1);
            const totalPay = emi * N;
            const totalInt = totalPay - P;

            document.getElementById('emiResult').innerText = '$' + emi.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
            document.getElementById('totalInterest').innerText = '$' + totalInt.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
            document.getElementById('totalPayment').innerText = '$' + totalPay.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
    };

    calcBtn.addEventListener('click', calculate);
    calculate(); // Initial calculation
});
</script>

<?php require_once '../includes/footer.php'; ?>
