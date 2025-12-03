<?php
require_once '../config/db.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize input
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $price = isset($_POST['price']) ? $_POST['price'] : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';

    // Validation
    $errors = array();

    // Validate ID
    if ($id <= 0) {
        $errors[] = 'ID sản phẩm không hợp lệ';
    }

    // Validate name
    if (empty($name)) {
        $errors[] = 'Tên sản phẩm không được để trống';
    }

    // Validate price
    if (empty($price)) {
        $errors[] = 'Giá không được để trống';
    } elseif (!is_numeric($price) || $price <= 0) {
        $errors[] = 'Giá phải là số và lớn hơn 0';
    }

    // If there are errors, redirect back with error message
    if (!empty($errors)) {
        $error_message = implode(', ', $errors);
        header('Location: edit.php?id=' . $id . '&error=' . urlencode($error_message));
        exit;
    }

    // Check if product exists
    $check_query = "SELECT id FROM products WHERE id = $id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (!$check_result || mysqli_num_rows($check_result) == 0) {
        header('Location: index.php?error=notfound');
        exit;
    }

    // Escape data for SQL
    $name = mysqli_real_escape_string($conn, $name);
    $price = (float)$price;
    $description = mysqli_real_escape_string($conn, $description);

    // Update database
    $query = "UPDATE products SET name = '$name', price = $price, description = '$description' WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        // Success - redirect to index with success message
        header('Location: index.php?success=updated');
        exit;
    } else {
        // Database error
        header('Location: edit.php?id=' . $id . '&error=' . urlencode('Lỗi khi cập nhật sản phẩm: ' . mysqli_error($conn)));
        exit;
    }
} else {
    // If not POST, redirect to index
    header('Location: index.php');
    exit;
}

mysqli_close($conn);
?>

