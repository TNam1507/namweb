<?php
require_once '../config/db.php';

// Get search and sort parameters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 10;

// Validate per_page
if ($per_page != 5 && $per_page != 10) {
    $per_page = 10;
}

// Calculate offset
$offset = ($page - 1) * $per_page;

// Build WHERE clause for search
$where_clause = '';
if (!empty($search)) {
    $where_clause = "WHERE name LIKE '%$search%'";
}

// Build ORDER BY clause
$order_by = '';
switch ($sort) {
    case 'price_asc':
        $order_by = 'ORDER BY price ASC';
        break;
    case 'price_desc':
        $order_by = 'ORDER BY price DESC';
        break;
    case 'newest':
        $order_by = 'ORDER BY created_at DESC';
        break;
    case 'oldest':
        $order_by = 'ORDER BY created_at ASC';
        break;
    default:
        $order_by = 'ORDER BY created_at DESC';
}

// Get total count for pagination
$count_query = "SELECT COUNT(*) as total FROM products $where_clause";
$count_result = mysqli_query($conn, $count_query);
$count_row = mysqli_fetch_assoc($count_result);
$total_products = $count_row['total'];
$total_pages = ceil($total_products / $per_page);

// Get products
$query = "SELECT * FROM products $where_clause $order_by LIMIT $per_page OFFSET $offset";
$result = mysqli_query($conn, $query);

include '../templates/header.php';

// Display success/error alerts
if (isset($_GET['success'])) {
    $message = '';
    $alert_type = 'success';
    switch ($_GET['success']) {
        case 'added':
            $message = 'Thêm sản phẩm thành công!';
            break;
        case 'updated':
            $message = 'Cập nhật sản phẩm thành công!';
            break;
        case 'deleted':
            $message = 'Xóa sản phẩm thành công!';
            break;
    }
    if ($message) {
        echo '<div class="alert alert-' . $alert_type . ' alert-dismissible fade show" role="alert">';
        echo '<i class="bi bi-check-circle"></i> ' . $message;
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
}

if (isset($_GET['error'])) {
    $error_message = '';
    switch ($_GET['error']) {
        case 'notfound':
            $error_message = 'Không tìm thấy sản phẩm!';
            break;
        case 'validation':
            $error_message = 'Dữ liệu không hợp lệ!';
            break;
    }
    if ($error_message) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
        echo '<i class="bi bi-exclamation-triangle"></i> ' . $error_message;
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
}
?>

<!-- Stats Card -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="stats-card">
            <h5><i class="bi bi-box-seam"></i> Tổng Sản Phẩm</h5>
            <h3><?php echo $total_products; ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card secondary">
            <h5><i class="bi bi-eye"></i> Đang Hiển Thị</h5>
            <h3><?php echo mysqli_num_rows($result); ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card info">
            <h5><i class="bi bi-file-earmark-text"></i> Trang Hiện Tại</h5>
            <h3><?php echo $page; ?>/<?php echo $total_pages > 0 ? $total_pages : 1; ?></h3>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><i class="bi bi-list-ul"></i> Danh Sách Sản Phẩm</h4>
    </div>
    <div class="card-body">
        <!-- Search and Filter Form -->
        <form method="GET" action="index.php" class="mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold"><i class="bi bi-search"></i> Tìm kiếm:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Nhập tên sản phẩm..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold"><i class="bi bi-sort-down"></i> Sắp xếp:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-arrow-down-up"></i></span>
                        <select name="sort" class="form-select">
                            <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Mới nhất</option>
                            <option value="oldest" <?php echo $sort == 'oldest' ? 'selected' : ''; ?>>Cũ nhất</option>
                            <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Giá tăng dần</option>
                            <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Giá giảm dần</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold"><i class="bi bi-list-ol"></i> Số lượng/trang:</label>
                    <select name="per_page" class="form-select">
                        <option value="5" <?php echo $per_page == 5 ? 'selected' : ''; ?>>5</option>
                        <option value="10" <?php echo $per_page == 10 ? 'selected' : ''; ?>>10</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Tìm kiếm
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- Products Table -->
        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="bi bi-hash"></i> ID</th>
                            <th><i class="bi bi-box-seam"></i> Tên Sản Phẩm</th>
                            <th><i class="bi bi-currency-dollar"></i> Giá</th>
                            <th><i class="bi bi-file-text"></i> Mô Tả</th>
                            <th><i class="bi bi-calendar"></i> Ngày Tạo</th>
                            <th><i class="bi bi-gear"></i> Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><span class="badge bg-secondary">#<?php echo $row['id']; ?></span></td>
                                <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                <td><strong class="text-success" style="font-size: 1.1rem;"><?php echo number_format($row['price'], 0, ',', '.') . ' đ'; ?></strong></td>
                                <td><?php echo htmlspecialchars(substr($row['description'], 0, 50)) . (strlen($row['description']) > 50 ? '...' : ''); ?></td>
                                <td><i class="bi bi-clock"></i> <?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-fill"></i> Sửa
                                        </a>
                                        <a href="delete.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">
                                            <i class="bi bi-trash-fill"></i> Xóa
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>&per_page=<?php echo $per_page; ?>">Trước</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>&per_page=<?php echo $per_page; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>&per_page=<?php echo $per_page; ?>">Sau</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>

            <div class="mt-3 d-flex justify-content-between align-items-center">
                <p class="text-muted mb-0">
                    <i class="bi bi-info-circle"></i> 
                    Hiển thị <strong><?php echo mysqli_num_rows($result); ?></strong> / <strong><?php echo $total_products; ?></strong> sản phẩm
                </p>
                <a href="add.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle-fill"></i> Thêm Sản Phẩm Mới
                </a>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center py-4">
                <i class="bi bi-info-circle-fill" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Không tìm thấy sản phẩm nào</h5>
                <p class="mb-0">Hãy thử tìm kiếm với từ khóa khác hoặc thêm sản phẩm mới.</p>
                <a href="add.php" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle-fill"></i> Thêm Sản Phẩm Mới
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
mysqli_close($conn);
include '../templates/footer.php';
?>

