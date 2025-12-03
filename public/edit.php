<?php
require_once '../config/db.php';

// Get product ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php?error=notfound');
    exit;
}

// Get product data
$query = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    header('Location: index.php?error=notfound');
    exit;
}

$product = mysqli_fetch_assoc($result);

include '../templates/header.php';

// Display error if any
if (isset($_GET['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
    echo '<i class="bi bi-exclamation-triangle"></i> ' . htmlspecialchars($_GET['error']);
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
    echo '</div>';
}
?>

<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><i class="bi bi-pencil-fill"></i> Sửa Sản Phẩm #<?php echo $product['id']; ?></h4>
    </div>
    <div class="card-body">
        <form method="POST" action="edit_process.php" id="productForm" onsubmit="return validateForm()">
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
            
            <div class="mb-4">
                <label for="name" class="form-label fw-semibold">
                    <i class="bi bi-box-seam"></i> Tên Sản Phẩm <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-tag"></i></span>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" placeholder="Nhập tên sản phẩm..." required>
                </div>
                <div class="form-text">
                    <i class="bi bi-info-circle"></i> Tên sản phẩm không được để trống
                </div>
                <div class="invalid-feedback" id="nameError"></div>
            </div>

            <div class="mb-4">
                <label for="price" class="form-label fw-semibold">
                    <i class="bi bi-currency-dollar"></i> Giá <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-cash-coin"></i></span>
                    <input type="number" class="form-control" id="price" name="price" step="0.01" min="0.01" value="<?php echo $product['price']; ?>" placeholder="0.00" required>
                    <span class="input-group-text">VNĐ</span>
                </div>
                <div class="form-text">
                    <i class="bi bi-info-circle"></i> Giá phải là số và lớn hơn 0
                </div>
                <div class="invalid-feedback" id="priceError"></div>
            </div>

            <div class="mb-4">
                <label for="description" class="form-label fw-semibold">
                    <i class="bi bi-file-text"></i> Mô Tả
                </label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                    <textarea class="form-control" id="description" name="description" rows="5" placeholder="Nhập mô tả sản phẩm..."><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
                <div class="form-text">
                    <i class="bi bi-info-circle"></i> Mô tả chi tiết về sản phẩm (tùy chọn)
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Quay Lại
                </a>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-circle-fill"></i> Cập Nhật
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function validateForm() {
    var isValid = true;
    var name = document.getElementById('name').value.trim();
    var price = document.getElementById('price').value;
    var nameInput = document.getElementById('name');
    var priceInput = document.getElementById('price');

    // Reset previous validation
    nameInput.classList.remove('is-invalid', 'is-valid');
    priceInput.classList.remove('is-invalid', 'is-valid');
    document.getElementById('nameError').textContent = '';
    document.getElementById('priceError').textContent = '';

    // Validate name
    if (name === '') {
        nameInput.classList.add('is-invalid');
        document.getElementById('nameError').textContent = 'Tên sản phẩm không được để trống!';
        isValid = false;
    } else {
        nameInput.classList.add('is-valid');
    }

    // Validate price
    if (price === '' || parseFloat(price) <= 0 || isNaN(price)) {
        priceInput.classList.add('is-invalid');
        document.getElementById('priceError').textContent = 'Giá phải là số và lớn hơn 0!';
        isValid = false;
    } else {
        priceInput.classList.add('is-valid');
    }

    if (!isValid) {
        // Focus on first invalid field
        if (name === '') {
            nameInput.focus();
        } else {
            priceInput.focus();
        }
    }

    return isValid;
}

// Real-time validation
document.getElementById('name').addEventListener('blur', function() {
    if (this.value.trim() !== '') {
        this.classList.remove('is-invalid');
        this.classList.add('is-valid');
    }
});

document.getElementById('price').addEventListener('blur', function() {
    var price = parseFloat(this.value);
    if (!isNaN(price) && price > 0) {
        this.classList.remove('is-invalid');
        this.classList.add('is-valid');
    }
});
</script>

<?php
mysqli_close($conn);
include '../templates/footer.php';
?>

