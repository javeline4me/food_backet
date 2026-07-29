<?php 
session_start(); 
include 'header.php'; 

// Basic security: if someone tries to access this without a success status, send them home
if (!isset($_GET['status']) || $_GET['status'] !== 'success') {
    header("Location: index.php");
    exit();
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="mb-4">
                <div class="display-1 text-success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>

            <h1 class="fw-bold">Payment Successful!</h1>
            <p class="lead text-muted">Thank you for supporting local farmers. Your order has been placed successfully.</p>
            
            <hr class="my-4">

            <div class="card border-0 shadow-sm bg-light mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3 text-start">Order Details</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status</span>
                        <span class="badge bg-success">Paid</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Transaction Ref</span>
                        <small class="text-muted"><?= htmlspecialchars($_GET['reference'] ?? 'N/A') ?></small>
                    </div>
                    <div class="d-flex justify-content-between mt-3 fw-bold border-top pt-2">
                        <span>Total Paid</span>
                        <span class="text-success">&#8358; Confirmed</span>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                <a href="index.php" class="btn btn-success btn-lg px-4 rounded-pill">Continue Shopping</a>
                <button onclick="window.print()" class="btn btn-outline-secondary btn-lg px-4 rounded-pill">
                    <i class="bi bi-printer"></i> Print Receipt
                </button>
            </div>
            
            <p class="mt-4 small text-muted">
                A notification has been sent to the farmer. You will be contacted shortly for delivery.
            </p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>