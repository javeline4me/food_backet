<?php 
session_start(); 
include 'db.php'; 
include 'header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'farmer') {
    header("Location: login.php");
    exit();
}

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p_name = $_POST['p_name'];
    $price  = $_POST['price']; 
    $stock  = $_POST['stock']; 
    $unit   = $_POST['unit']; 
    $f_id   = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO products (farmer_id, product_name, price, stock, unit) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isdis", $f_id, $p_name, $price, $stock, $unit);
    
    if ($stmt->execute()) {
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit();
    }
}

$stmt = $conn->prepare("SELECT product_name, price, stock, unit FROM products WHERE farmer_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$my_products = $stmt->get_result();
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow p-4 mb-4 border-0">
                <h4 class="fw-bold mb-3 text-success">Add New Produce</h4>
                <form method="POST">
                    <div class="mb-2">
                        <label class="small fw-bold text-muted">Crop Name</label>
                        <input type="text" name="p_name" class="form-control" placeholder="e.g. Yellow Garri" required>
                    </div>
                    
                    <div class="mb-2">
                        <label class="small fw-bold text-muted">Price (&#8358;)</label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="small fw-bold text-muted">Quantity</label>
                            <input type="number" name="stock" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="small fw-bold text-muted">Unit</label>
                            <select name="unit" class="form-select" required>
                                <option value="kg">kg</option>
                                <option value="Mudu">Mudu</option>
                                <option value="Paint Bucket">Paint Bucket</option>
                                <option value="Cups">Cups</option>
                                <option value="Bags">Bags</option>
                                <option value="Crates">Crates</option>
                                <option value="Tubers">Tubers (e.g. Yam)</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2">Post Product</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <h4 class="fw-bold mb-3">My Listings</h4>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success py-2 small">Product added successfully!</div>
            <?php endif; ?>
            
            <div class="table-responsive bg-white shadow-sm rounded p-3">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Stock / Unit</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $my_products->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($row['product_name']) ?></td>
                            <td class="text-success fw-bold">&#8358;<?= number_format($row['price'], 2) ?></td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <?= $row['stock'] ?> <?= htmlspecialchars($row['unit']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-danger">Remove</button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>