<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../config/db.php";
include 'includes/navbar.php';
include 'includes/sidebar.php';


$page = 'category';

// Handle Add Category
if (isset($_POST['add_category'])) {
    $name = $conn->real_escape_string($_POST['category_name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $status = isset($_POST['status']) ? 1 : 0;

    // Image upload
    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = __DIR__ . "/../assets/images/categories/";
        if (!is_dir($targetDir))
            mkdir($targetDir, 0777, true);
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $imageName);
    }

    $sql = "INSERT INTO categories (category_name, description, status, images) 
            VALUES ('$name', '$desc', '$status', '$imageName')";
    $conn->query($sql);
    header("Location: categories.php");
    exit();
}

// Handle Edit Category
if (isset($_POST['edit_category'])) {
    $id = intval($_POST['category_id']);
    $name = $conn->real_escape_string($_POST['category_name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $status = isset($_POST['status']) ? 1 : 0;

    // Image update
    $imageSQL = "";
    if (!empty($_FILES['image']['name'])) {
        $targetDir = __DIR__ . "/../assets/images/categories/";
        if (!is_dir($targetDir))
            mkdir($targetDir, 0777, true);
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $imageName);
        $imageSQL = ", images='$imageName'";
    }

    $sql = "UPDATE categories 
            SET category_name='$name', description='$desc', status='$status' $imageSQL
            WHERE category_id=$id";
    $conn->query($sql);
    header("Location: categories.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM categories WHERE category_id=$id");
    header("Location: categories.php");
    exit();
}

// Fetch categories
$result = $conn->query("SELECT * FROM categories ORDER BY category_id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories</title>
</head>

<body>

    <!-- Mobile Toggle Button -->
    <div class="sidebar-toggle" id="sidebarToggle">
        <i class='bx bx-menu'></i>
    </div>

    <!-- Overlay for mobile when sidebar is open -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="d-flex">
        <!-- Sidebar -->

        <!-- Main Content -->
        <main class="main-content">
            <div class="d-flex justify-content-between mb-3">
                <h3>Categories</h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Add
                    Category</button>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <table id="categoryTable" class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['category_id'] ?></td>
                                    <td><?php if ($row['images']): ?>
                                            <img src="<?= UPLOADS_URL . 'categories/' . $row['images'] ?>" width="50" class="me-2 rounded">
                                        <?php endif; ?>
                                        <?= htmlspecialchars($row['category_name']) ?>
                                </td>
                                    <td><?= htmlspecialchars($row['description']) ?></td>
                                    <td>
                                        <?= $row['status'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal"
                                            data-bs-target="#editModal<?= $row['category_id'] ?>"><i class="fa fa-edit"></i></button>
                                        <a href="?delete=<?= $row['category_id'] ?>" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirmDelete(event)"><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <?php
    // After the table, loop again for modals
    $result->data_seek(0);
    while ($row = $result->fetch_assoc()):
    ?>
    <!-- Edit Modal -->
    <div class="modal fade" id="editModal<?= $row['category_id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <form method="post" enctype="multipart/form-data" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="category_id" value="<?= $row['category_id'] ?>">
                    <div class="mb-3">
                        <label>Category Name</label>
                        <input type="text" name="category_name"
                            value="<?= htmlspecialchars($row['category_name']) ?>"
                            class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description"
                            class="form-control"><?= htmlspecialchars($row['description']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control">
                        <?php if ($row['images']): ?>
                            <div class="mt-2">
                                <p class="mb-1">Current Image:</p>
                                <img src="<?= UPLOADS_URL . 'categories/' . $row['images'] ?>"
                                    width="50" class="me-2 rounded" alt="Current Image">
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="status"
                            id="editStatus<?= $row['category_id'] ?>" <?= $row['status'] ? 'checked' : '' ?>>
                        <label class="form-check-label"
                            for="editStatus<?= $row['category_id'] ?>">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit_category" class="btn btn-primary">Save
                        Changes</button>
                </div>
            </form>
        </div>
    </div>
    <?php endwhile; ?>

    <!-- Add Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="post" enctype="multipart/form-data" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Category Name</label>
                        <input type="text" name="category_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control"></textarea>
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
                    <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $('#categoryTable').DataTable();
        });

        function confirmDelete(e) {
            e.preventDefault();
            const url = e.currentTarget.getAttribute('href');
            Swal.fire({
                title: 'Are you sure?',
                text: "This category will be deleted permanently.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#E17055',
                cancelButtonColor: '#2F3542',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
            return false;
        }
    </script>
</body>

</html>