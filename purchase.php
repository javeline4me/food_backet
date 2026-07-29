<?php
session_start();
include 'db.php';

// 1. Security Check: Ensure a user is logged in and is a buyer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    die("Error: You must be logged in as a buyer to make a purchase.");
}

// 2. ID Validation: Check if the product ID exists in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['id']);

    // 3. Database Operation: Use a single query to check stock and decrement in one go
    // This prevents "race conditions" (two people buying the last item at once)
    $query = "UPDATE products SET stock = stock - 1 WHERE id = '$product_id' AND stock > 0";
    
    if ($conn->query($query)) {
        if ($conn->affected_rows > 0) {
            // Success! Redirect back to marketplace with a success flag
            header("Location: buyer.php?status=success");
            exit();
        } else {
            // Item was likely out of stock
            header("Location: buyer.php?status=outofstock");
            exit();
        }
    } else {
        // Database error
        echo "Database Error: " . $conn->error;
    }
} else {
    header("Location: buyer.php");
    exit();
}
?>