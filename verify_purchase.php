<?php
session_start();
include 'db.php';

// 1. Check if the reference and product_id are provided
if (!isset($_GET['reference']) || !isset($_GET['product_id'])) {
    die("Missing transaction information.");
}

$reference = $_GET['reference'];
$product_id = $_GET['product_id'];

// 2. Verify the transaction with Paystack API
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.paystack.co/transaction/verify/" . rawurlencode($reference),
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "GET",
  CURLOPT_HTTPHEADER => array(
    "Authorization: Bearer sk_test_89d6f8ac08ae3449f099c2b1f68d7f90f4eb39e1", // Replace with your Secret Key
    "Cache-Control: no-cache",
  ),
));

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
    die("cURL Error #:" . $err);
}

$tranx = json_decode($response);

// 3. If Paystack confirms the payment is successful
if ($tranx->status && $tranx->data->status === 'success') {
    
    // Check if the product still has stock before finalizing
    $stmt = $conn->prepare("SELECT stock, product_name FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product && $product['stock'] > 0) {
        // 4. Update the database: Reduce stock by 1
        $update = $conn->prepare("UPDATE products SET stock = stock - 1 WHERE id = ?");
        $update->bind_param("i", $product_id);
        
        if ($update->execute()) {
            // Optional: Insert into an 'orders' table here to keep a record
            header("Location: buyers_page.php?status=success");
            exit();
        }
    } else {
        header("Location: buyers_page.php?status=outofstock");
        exit();
    }
} else {
    // Payment failed or was tampered with
    header("Location: buyers_page.php?status=failed");
    exit();
}
?>