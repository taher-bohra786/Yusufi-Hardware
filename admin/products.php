<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../config/db.php";

// ====== CONSTANTS ======
define('ADMIN_BASE_URL', '/your-admin-path/'); // Change as needed
define('UPLOADS_PATH', __DIR__ . "/../assets/images/products/");
if (!defined('UPLOADS_URL')) {
    define('UPLOADS_URL', '../uploads/');
}

// ====== CSRF Helpers ======
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// ====== Alert Messages ======
$alert = "";
if (isset($_SESSION['alert'])) {
    $alert = $_SESSION['alert'];
    unset($_SESSION['alert']);
}

// ====== Handle Add Product ======
if (isset($_POST['add_product'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $_SESSION['alert'] = ['type'=>'danger', 'msg'=>'Invalid CSRF token!'];
        header("Location: products.php");
        exit();
    }
    $catId = intval($_POST['category_id']);
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = floatval($_POST['price']);
    $status = isset($_POST['status']) ? 1 : 0;
    $is_latest = 1;
    $is_best_selling = 0;
    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $imageInfo = getimagesize($_FILES['image']['tmp_name']);
        $allowedTypes = ['image/png','image/jpeg','image/jpg','image/gif'];
        if ($imageInfo && in_array($imageInfo['mime'], $allowedTypes)) {
            if (!is_dir(UPLOADS_PATH)) mkdir(UPLOADS_PATH, 0777, true);
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], UPLOADS_PATH . $imageName);
        }
    }
    $stmt = $conn->prepare("INSERT INTO products (category_id, name, description, price, images, status, is_latest, is_best_selling) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdsiii", $catId, $name, $desc, $price, $imageName, $status, $is_latest, $is_best_selling);
    $success = $stmt->execute();
    $_SESSION['alert'] = ['type'=>$success ? 'success' : 'danger', 'msg'=>$success ? 'Product added.' : 'Add failed.'];
    header("Location: products.php");
    exit();
}

// ====== Handle Edit Product ======
if (isset($_POST['edit_product'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $_SESSION['alert'] = ['type'=>'danger', 'msg'=>'Invalid CSRF token!'];
        header("Location: products.php");
        exit();
    }
    $id = intval($_POST['product_id']);
    $catId = intval($_POST['category_id']);
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = floatval($_POST['price']);
    $type = $_POST['product_type'];
    $status = isset($_POST['status']) ? 1 : 0;
    $is_latest = $type === "latest" ? 1 : 0;
    $is_best_selling = $type === "best" ? 1 : 0;

    // Fetch old image
    $imgRes = $conn->query("SELECT images FROM products WHERE product_id=$id");
    $oldImg = ($imgRes && ($r=$imgRes->fetch_assoc())) ? $r['images'] : '';

    $imageName = $oldImg;
    if (!empty($_FILES['image']['name'])) {
        $imageInfo = getimagesize($_FILES['image']['tmp_name']);
        $allowedTypes = ['image/png','image/jpeg','image/jpg','image/gif'];
        if ($imageInfo && in_array($imageInfo['mime'], $allowedTypes)) {
            if (!is_dir(UPLOADS_PATH)) mkdir(UPLOADS_PATH, 0777, true);
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], UPLOADS_PATH . $imageName);
            if ($oldImg && file_exists(UPLOADS_PATH . $oldImg)) unlink(UPLOADS_PATH . $oldImg);
        }
    }
    $stmt = $conn->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, status=?, is_latest=?, is_best_selling=?, images=? WHERE product_id=?");
    $stmt->bind_param("issdiiisi", $catId, $name, $desc, $price, $status, $is_latest, $is_best_selling, $imageName, $id);
    $success = $stmt->execute();
    $_SESSION['alert'] = ["type"=>$success ? "success":"danger", "msg"=>$success ? "Product updated.":"Update failed."];
    header("Location: products.php");
    exit();
}

// ====== Handle Delete ======
if (isset($_POST['delete_product'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $_SESSION['alert'] = ['type'=>'danger', 'msg'=>'Invalid CSRF token!'];
        header("Location: products.php");
        exit();
    }
    $id = intval($_POST['delete_product']);
    $imgRes = $conn->query("SELECT images FROM products WHERE product_id=$id");
    $img = ($imgRes && ($r=$imgRes->fetch_assoc())) ? $r['images'] : '';
    if ($img && file_exists(UPLOADS_PATH . $img)) unlink(UPLOADS_PATH . $img);
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id=?");
    $stmt->bind_param("i", $id);
    $success = $stmt->execute();
    $_SESSION['alert'] = ["type"=>$success ? "success":"danger", "msg"=>$success ? "Product deleted.":"Delete failed."];
    header("Location: products.php");
    exit();
}

// ====== Fetch categories/products ======
$categories = $conn->query("SELECT * FROM categories WHERE status=1 ORDER BY category_name");
$result = $conn->query("SELECT p.*, c.category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id ORDER BY p.product_id DESC");

include 'includes/navbar.php';
include 'includes/sidebar.php';
$page = 'products';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
</head>
<body>
<!-- ALERTS -->
<?php if ($alert): ?>
<div class="alert alert-<?= htmlspecialchars($alert['type']) ?>"><?= htmlspecialchars($alert['msg']) ?></div>
<?php endif; ?>
<div class="sidebar-toggle" id="sidebarToggle"><i class='bx bx-menu'></i></div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="d-flex">
    <main class="main-content p-3 w-100">
        <div class="d-flex justify-content-between mb-3">
            <h3>Products</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Add Product</button>
        </div>
        <div class="card shadow-sm">
            <div class="card-body">
                <table id="productTable" class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['product_id'] ?></td>
                            <td>
                                <?php if ($row['images']): ?>
                                    <img src="<?= UPLOADS_URL . 'products/' . $row['images'] ?>" width="50" class="me-2 rounded" alt="<?= htmlspecialchars($row['name']) ?>" loading="lazy">
                                <?php endif; ?>
                                <?= htmlspecialchars($row['name']) ?>
                            </td>
                            <td><?= htmlspecialchars($row['category_name']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td>₹<?= number_format($row['price'],2) ?></td>
                            <td>
                                <?= $row['status'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?>
                            </td>
                            <td>
                                <?php
                                if ($row['is_latest']) echo '<span class="badge bg-info">Latest</span>';
                                elseif ($row['is_best_selling']) echo '<span class="badge bg-warning text-dark">Best Selling</span>';
                                else echo '<span class="badge bg-light text-dark">None</span>';
                                ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal"
                                    data-bs-target="#editModal<?= $row['product_id'] ?>"><i class="fa fa-edit"></i></button>
                                <form method="post" style="display:inline;" onsubmit="return confirmDelete(event);">
                                    <input type="hidden" name="delete_product" value="<?= $row['product_id'] ?>">
                                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
        // Edit modals
        $result->data_seek(0);
        while ($row = $result->fetch_assoc()):
        ?>
        <div class="modal fade" id="editModal<?= $row['product_id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <form method="post" enctype="multipart/form-data" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                        <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                        <div class="mb-3">
                            <label>Category</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Select Category --</option>
                                <?php
                                $cats = $conn->query("SELECT * FROM categories WHERE status=1");
                                while ($cat = $cats->fetch_assoc()):
                                    ?>
                                    <option value="<?= $cat['category_id'] ?>"
                                        <?= $row['category_id'] == $cat['category_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['category_name']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Product Name</label>
                            <input type="text" name="name"
                                value="<?= htmlspecialchars($row['name']) ?>" class="form-control"
                                required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description"
                                class="form-control"><?= htmlspecialchars($row['description']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Price</label>
                            <input type="number" step="0.01" name="price"
                                value="<?= $row['price'] ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Type</label>
                            <select name="product_type" class="form-select">
                                <option value="none" <?= (!$row['is_latest'] && !$row['is_best_selling']) ? 'selected' : '' ?>>None</option>
                                <option value="latest" <?= $row['is_latest'] ? 'selected' : '' ?>>Latest</option>
                                <option value="best" <?= $row['is_best_selling'] ? 'selected' : '' ?>>Best Selling</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="status"
                                id="editStatus<?= $row['product_id'] ?>" <?= $row['status'] ? 'checked' : '' ?>>
                            <label class="form-check-label"
                                for="editStatus<?= $row['product_id'] ?>">Active</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="edit_product" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
        <?php endwhile; ?>
    </main>
</div>
<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                <div class="mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        <?php $cats = $conn->query("SELECT * FROM categories WHERE status=1");
                        while ($cat = $cats->fetch_assoc()): ?>
                            <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Product Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label>Price</label>
                    <input type="number" step="0.01" name="price" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="status" id="addStatus" checked>
                    <label class="form-check-label" for="addStatus">Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
            </div>
        </form>
    </div>
</div>
<script>
function confirmDelete(e) {
    e.preventDefault();
    if (confirm('This product will be deleted permanently. Continue?')) {
        e.target.submit();
    }
    return false;
}
</script>
</body>
</html>
