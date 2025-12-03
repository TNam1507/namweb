<?php
require_once '../config/db.php';

// Get product ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php?error=notfound');
    exit;
}

// Check if product exists
$check_query = "SELECT id FROM products WHERE id = $id";
$check_result = mysqli_query($conn, $check_query);

if (!$check_result || mysqli_num_rows($check_result) == 0) {
    header('Location: index.php?error=notfound');
    exit;
}

// Delete product
$query = "DELETE FROM products WHERE id = $id";

if (mysqli_query($conn, $query)) {
    // Success - redirect to index with success message
    header('Location: index.php?success=deleted');
    exit;
} else {
    // Database error
    header('Location: index.php?error=' . urlencode('Lỗi khi xóa sản phẩm: ' . mysqli_error($conn)));
    exit;
}

mysqli_close($conn);
?>

