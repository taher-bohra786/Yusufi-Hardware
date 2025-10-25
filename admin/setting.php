<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../config/db.php";

$page = 'settings';

include 'includes/navbar.php';
include 'includes/sidebar.php';

// ✅ Fetch existing settings (assuming one row)
$settings = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = $_POST['site_name'] ?? '';
    $site_description = $_POST['site_description'] ?? '';
    $site_keywords = $_POST['site_keywords'] ?? '';
    $site_url = $_POST['site_url'] ?? '';
    $paypal_id = $_POST['paypal_id'] ?? '';
    $currency_mode = $_POST['currency_mode'] ?? '';
    $tax_name = $_POST['tax_name'] ?? '';
    $tax_percentage = $_POST['tax_percentage'] ?? 0;

    $site_logo = $settings['site_logo'] ?? '';
    $site_favicon = $settings['site_favicon'] ?? '';

    // ✅ Handle image uploads
    $uploadDir = "../assets/images/";

    if (!empty($_FILES['site_logo']['name'])) {
        $logoName = time() . "_" . basename($_FILES["site_logo"]["name"]);
        move_uploaded_file($_FILES["site_logo"]["tmp_name"], $uploadDir . $logoName);
        $site_logo = $logoName;
    }

    if (!empty($_FILES['site_favicon']['name'])) {
        $faviconName = time() . "_" . basename($_FILES["site_favicon"]["name"]);
        move_uploaded_file($_FILES["site_favicon"]["tmp_name"], $uploadDir . $faviconName);
        $site_favicon = $faviconName;
    }

    // ✅ Insert or Update logic
    if ($settings) {
        $stmt = $conn->prepare("UPDATE settings SET site_name=?, site_logo=?, site_favicon=?, site_description=?, site_keywords=?, site_url=?, paypal_id=?, currency_mode=?, tax_name=?, tax_percentage=?, updated_at=NOW() WHERE id=?");
        $stmt->bind_param("ssssssssssi", $site_name, $site_logo, $site_favicon, $site_description, $site_keywords, $site_url, $paypal_id, $currency_mode, $tax_name, $tax_percentage, $settings['id']);
    } else {
        $stmt = $conn->prepare("INSERT INTO settings (site_name, site_logo, site_favicon, site_description, site_keywords, site_url, paypal_id, currency_mode, tax_name, tax_percentage) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssssss", $site_name, $site_logo, $site_favicon, $site_description, $site_keywords, $site_url, $paypal_id, $currency_mode, $tax_name, $tax_percentage);
    }

    if ($stmt->execute()) {
        echo "<script>
                alert('Settings updated successfully!');
                window.location.href='settings.php';
              </script>";
        exit;
    } else {
        echo "<script>alert('Error saving settings. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings</title>
    <style>
        .settings-section {
            border-bottom: 1px solid #e0e0e0;
            padding: 1.5rem 0;
        }
        .settings-section:last-child {
            border-bottom: none;
        }
        .section-title {
            font-weight: 600;
            margin-bottom: 1rem;
            color: #333;
            font-size: 1.1rem;
        }
        .image-preview {
            margin-top: 0.5rem;
            display: inline-block;
        }
    </style>
</head>

<body>
    <!-- Sidebar Toggle (Mobile) -->
    <div class="sidebar-toggle" id="sidebarToggle">
        <i class='bx bx-menu'></i>
    </div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="d-flex">
        <main class="main-content p-3 w-100">
            <div class="d-flex justify-content-between mb-4">
                <h3>Website Settings</h3>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <!-- Basic Information -->
                        <div class="settings-section">
                            <div class="section-title">Basic Information</div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Site Name</label>
                                        <input type="text" name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Branding -->
                        <div class="settings-section">
                            <div class="section-title">Branding</div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Site Logo</label>
                                        <input type="file" name="site_logo" class="form-control">
                                        <?php if (!empty($settings['site_logo'])): ?>
                                            <div class="image-preview">
                                                <img src="../assets/images/<?= htmlspecialchars($settings['site_logo']) ?>" alt="Logo" height="60" class="border rounded p-1 mt-2">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Site Favicon</label>
                                        <input type="file" name="site_favicon" class="form-control">
                                        <?php if (!empty($settings['site_favicon'])): ?>
                                            <div class="image-preview">
                                                <img src="../assets/images/<?= htmlspecialchars($settings['site_favicon']) ?>" alt="Favicon" height="40" class="border rounded p-1 mt-2">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SEO Settings -->
                        <div class="settings-section">
                            <div class="section-title">SEO Settings</div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Site Description</label>
                                        <textarea name="site_description" class="form-control" rows="3"><?= htmlspecialchars($settings['site_description'] ?? '') ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Site Keywords</label>
                                        <input type="text" name="site_keywords" value="<?= htmlspecialchars($settings['site_keywords'] ?? '') ?>" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Site URL</label>
                                        <input type="url" name="site_url" value="<?= htmlspecialchars($settings['site_url'] ?? '') ?>" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Settings -->
                        <div class="settings-section">
                            <div class="section-title">Payment Settings</div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">PayPal ID</label>
                                        <input type="text" name="paypal_id" value="<?= htmlspecialchars($settings['paypal_id'] ?? '') ?>" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Currency Mode</label>
                                        <input type="text" name="currency_mode" value="<?= htmlspecialchars($settings['currency_mode'] ?? '') ?>" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Tax Name</label>
                                        <input type="text" name="tax_name" value="<?= htmlspecialchars($settings['tax_name'] ?? '') ?>" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Tax Percentage (%)</label>
                                        <input type="number" step="0.01" name="tax_percentage" value="<?= htmlspecialchars($settings['tax_percentage'] ?? 0) ?>" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary">Save Settings</button>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>
</body>
</html>