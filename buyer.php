<?php 
session_start(); 
include 'db.php'; 
include 'header.php'; 

// Sanitize search input to prevent SQL Injection
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Using Prepared Statements for security
$search_term = "%$search%";
$sql = "SELECT p.*, u.name as f_name 
        FROM products p 
        JOIN users u ON p.farmer_id = u.id 
        WHERE p.product_name LIKE ? AND p.stock > 0";
        
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $search_term);
$stmt->execute();
$res = $stmt->get_result();
?>

<div class="container py-5">
    <?php if (isset($_GET['status'])): ?>
        <div class="row mb-3">
            <div class="col-md-8 mx-auto">
                <?php if ($_GET['status'] == 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> Your payment was confirmed and stock has been updated.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif ($_GET['status'] == 'failed'): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Payment Failed!</strong> We couldn't verify your transaction.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="row mb-5">
        <div class="col-md-6 mx-auto">
            <form class="d-flex" method="GET">
                <input class="form-control me-2 rounded-pill shadow-sm" type="search" name="search" placeholder="Search fresh crops (e.g. Garri, Yam)..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-success rounded-pill px-4 shadow-sm" type="submit">Search</button>
            </form>
        </div>
    </div>

    <div class="row">
        <?php if ($res->num_rows > 0): ?>
            <?php while($p = $res->fetch_assoc()): ?>
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-1"><?= htmlspecialchars($p['product_name']) ?></h5>
                        <p class="text-muted small mb-3">By: <?= htmlspecialchars($p['f_name']) ?></p>
                        
                        <div class="mb-2">
                            <h4 class="text-success mb-0">
                                &#8358;<?= number_format($p['price'], 2) ?> 
                                <small class="text-muted fw-normal" style="font-size: 0.8rem;">/ <?= htmlspecialchars($p['unit'] ?? 'unit') ?></small>
                            </h4>
                        </div>

                        <p class="small text-secondary mb-4">
                            <i class="bi bi-box-seam"></i> Available: 
                            <strong><?= $p['stock'] ?> <?= htmlspecialchars($p['unit'] ?? 'units') ?></strong>
                        </p>

                        <div class="mt-auto">
                            <button 
                                type="button" 
                                class="btn btn-outline-success btn-sm w-100 rounded-pill"
                                onclick="payWithPaystack('<?= $_SESSION['user_email'] ?? 'customer@example.com' ?>', <?= $p['price'] * 100 ?>, '<?= $p['id'] ?>')">
                                Buy Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No produce found matching your search.</p>
                <a href="index.php" class="btn btn-sm btn-link">Clear search</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://js.paystack.co/v1/inline.js"></script>

<script>
function payWithPaystack(email, amount, productId) {
    let handler = PaystackPop.setup({
        // Replace with your Public Key from Paystack Dashboard
        key: 'pk_test_e4812e331c055ce22f8f5edadf9b7ec85e388020', 
        email: email,
        amount: amount,
        currency: "NGN",
        ref: 'AGRO_' + Math.floor((Math.random() * 1000000000) + 1),
        metadata: {
            custom_fields: [
                {
                    display_name: "Product ID",
                    variable_name: "product_id",
                    value: productId
                }
            ]
        },
        callback: function(response) {
            // On success, redirect to verification script
            window.location.href = "verify_purchase.php?reference=" + response.reference + "&product_id=" + productId;
        },
        onClose: function() {
            console.log('Window closed.');
        }
    });
    handler.openIframe();
}
</script>

<?php include 'footer.php'; ?>