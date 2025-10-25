<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../config/db.php";

$page = 'admins';

include 'includes/navbar.php';
include 'includes/sidebar.php';

// Fetch all admins
$admins = $conn->query("
    SELECT admin_id, admin_name, email, image, created_at
    FROM admins 
    ORDER BY admin_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Admins</title>
</head>

<body>
    <!-- Mobile Toggle Button -->
    <div class="sidebar-toggle" id="sidebarToggle">
        <i class='bx bx-menu'></i>
    </div>

    <!-- Overlay for mobile when sidebar is open -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="d-flex">
        <!-- Main Content -->
        <main class="main-content p-3 w-100">
            <div class="d-flex justify-content-between mb-3">
                <h3>Admin Users</h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                    <i class="fa fa-plus"></i> Add New Admin
                </button>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <table id="adminsTable" class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Admin ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <!-- <th>Created At</th> -->
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($admin = $admins->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $admin['admin_id'] ?></td>
                                    <td>
                                        <img src="../assets/images/admin/<?= htmlspecialchars($admin['image'] ?: 'default-user.png') ?>"
                                            alt="Admin" width="40" height="40" class="rounded-circle border">
                                        <?= htmlspecialchars($admin['admin_name']) ?>
                                    </td>
                                    <td><?= htmlspecialchars($admin['email']) ?></td>
                                    <!-- <td><?= htmlspecialchars($admin['created_at'] ?? '—') ?></td> -->
                                    <td>
                                        <!-- Edit Button -->
                                        <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal"
                                            data-bs-target="#editAdmin<?= $admin['admin_id'] ?>">
                                            <i class="fa fa-edit"></i>
                                        </button>

                                        <!-- Delete Button -->
                                        <?php if ($admin['admin_id'] != $_SESSION['admin_id']): ?>
                                            <form method="POST" action="delete_admin.php" style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this admin?');">
                                                <input type="hidden" name="admin_id" value="<?= $admin['admin_id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-secondary" disabled title="Cannot delete your own account">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Admin Modal -->
    <div class="modal fade" id="addAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="add_admin.php" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Admin</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="admin_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Profile Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_admin" class="btn btn-primary">Add Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php
    // Reset pointer for modals
    $admins->data_seek(0);
    while ($admin = $admins->fetch_assoc()):
        ?>
        <!-- Edit Admin Modal -->
        <div class="modal fade" id="editAdmin<?= $admin['admin_id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="edit_admin.php" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Admin</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="admin_id" value="<?= $admin['admin_id'] ?>">

                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="admin_name" value="<?= htmlspecialchars($admin['admin_name']) ?>"
                                    class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>"
                                    class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password (leave blank to keep current)</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Profile Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <?php if (!empty($admin['image'])): ?>
                                    <div class="mt-2">
                                        <small>Current Image:</small><br>
                                        <img src="../assets/images/admin/<?= htmlspecialchars($admin['image']) ?>" 
                                             alt="Current" width="60" height="60" class="rounded border mt-1">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="update_admin" class="btn btn-success">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endwhile; ?>

    <script>
        $(document).ready(function () {
            $('#adminsTable').DataTable();
        });
    </script>
</body>

</html>