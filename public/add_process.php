<?php
require_once '../config/db.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize input
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $price = isset($_POST['price']) ? $_POST['price'] : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';

    // Validation
    $errors = array();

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
        header('Location: add.php?error=' . urlencode($error_message));
        exit;
    }

    // Escape data for SQL
    $name = mysqli_real_escape_string($conn, $name);
    $price = (float)$price;
    $description = mysqli_real_escape_string($conn, $description);

    // Insert into database
    $query = "INSERT INTO products (name, price, description) VALUES ('$name', $price, '$description')";
    
    if (mysqli_query($conn, $query)) {
        // Success - redirect to index with success message
        header('Location: index.php?success=added');
        exit;
    } else {
        // Database error
        header('Location: add.php?error=' . urlencode('Lỗi khi thêm sản phẩm: ' . mysqli_error($conn)));
        exit;
    }
} else {
    // If not POST, redirect to add.php
    header('Location: add.php');
    exit;
}

mysqli_close($conn);
?>

