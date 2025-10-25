<?php
session_start();
include __DIR__ . "/../config/db.php";

// ✅ Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Update profile
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $image = $user['image']; // Default to current image

    // Handle image upload
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = __DIR__ . "/../assets/images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $imageName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = $imageName;
        }
    }

    // Handle photo deletion
    if (isset($_POST['delete_photo'])) {
        if ($user['image'] && $user['image'] !== 'default.png') {
            $img_path = __DIR__ . "/../assets/images/" . $user['image'];
            if (file_exists($img_path)) {
                unlink($img_path);
            }
        }
        $image = 'default.png'; // Set to default image
    }

    // Update user data (only image since other fields are not editable)
    $update = "UPDATE users SET image=? WHERE user_id=?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("si", $image, $user_id);

    if ($stmt->execute()) {
        header("Location: edit_profile.php?success=1");
        exit;
    } else {
        $error = "Error updating profile: " . $conn->error;
    }
}
?>
<?php include 'includes/navbar.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .profile-card {
            border-radius: 15px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .profile-header {
            background: linear-gradient(135deg, var(--primary) 0%, #1E5A8D 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .profile-picture {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid rgba(255, 255, 255, 0.3);
            margin: 0 auto 15px;
        }

        .profile-body {
            padding: 2rem;
        }

        /* Buttons (specific to profile page) */
        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
        }
        .btn-outline-primary:hover {
            background-color: var(--primary);
            color: white;
        }

        .btn-accent {
            background-color: var(--cta);
            border-color: var(--cta);
            color: white;
        }
        .btn-accent:hover {
            background-color: #d85c3f;
            border-color: #d85c3f;
            color: white;
        }

        /* Back button link */
        .back-btn {
            color: black;
            margin-bottom: 20px;
        }
        .back-btn:hover {
            color: #ccc;
        }

        /* File Upload */
        .file-upload {
            position: relative;
            display: inline-block;
            cursor: pointer;
            overflow: hidden;
        }
        .file-upload-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        /* Profile Info */
        .profile-info-item {
            border-bottom: 1px solid #dee2e6;
            padding: 12px 0;
        }
        .profile-info-item:last-child {
            border-bottom: none;
        }

        /* Address fields in horizontal layout */
        .address-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 1rem;
        }
        .address-field {
            flex: 1;
            min-width: 150px;
        }

        /* Non-editable fields styling */
        .form-control:disabled {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            color: #6c757d;
            cursor: not-allowed;
        }

        .form-control:read-only {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            color: #6c757d;
            cursor: not-allowed;
        }

        .form-label {
            color: #495057;
            font-weight: 600;
            margin-bottom: 8px;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="javascript:history.back()" class="back-btn d-inline-flex align-items-center">
            <i class="fas fa-arrow-left me-2"></i> Back
        </a>

        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="profile-card">
                    <div class="profile-header">
                        <form method="post" enctype="multipart/form-data" id="profileForm">
                            <div class="position-relative d-inline-block">
                                <img src="../assets/images/<?php echo $user['image'] ?: 'default.png'; ?>"
                                    class="profile-picture" alt="Profile Picture" id="profile-preview">

                                <label
                                    class="file-upload position-absolute bottom-0 end-0 bg-primary rounded-circle p-2">
                                    <i class="fas fa-camera text-white"></i>
                                    <input type="file" id="fileUpload" name="image" accept="image/*"
                                        class="file-upload-input">
                                </label>
                            </div>

                            <h4 class="mt-3 mb-1"><?php echo htmlspecialchars($user['name']); ?></h4>
                            <p class="mb-0"><?php echo htmlspecialchars($user['email']); ?></p>

                            <?php if ($user['image'] && $user['image'] !== 'default.png'): ?>
                                <div class="mt-2">
                                    <button type="submit" name="delete_photo" class="btn btn-sm btn-outline-light">
                                        <i class="fas fa-trash-alt me-1"></i> Remove Photo
                                    </button>
                                </div>
                            <?php endif; ?>
                    </div>

                    <div class="profile-body">
                        <?php if (isset($_GET['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                Profile updated successfully!
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Full Name</label>
                            <input type="text" class="form-control form-control-lg" id="name" name="name"
                                value="<?php echo htmlspecialchars($user['name']); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email Address</label>
                            <input type="email" class="form-control form-control-lg" id="email"
                                value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-bold">Phone Number</label>
                            <input type="tel" class="form-control form-control-lg" id="phone" name="phone"
                                value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" readonly>
                        </div>

                        <!-- Address Fields in Horizontal Layout -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Address</label>
                            <div class="address-row">
                                <div class="address-field">
                                    <label for="address" class="form-label">Street Address</label>
                                    <input type="text" class="form-control" id="address" name="address"
                                        value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" readonly>
                                </div>
                            </div>
                            <div class="address-row">
                                <div class="address-field">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" class="form-control" id="city" name="city"
                                        value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>" readonly>
                                </div>
                                <div class="address-field">
                                    <label for="state" class="form-label">State</label>
                                    <input type="text" class="form-control" id="state" name="state"
                                        value="<?php echo htmlspecialchars($user['state'] ?? ''); ?>" readonly>
                                </div>
                                <div class="address-field">
                                    <label for="pincode" class="form-label">Pincode</label>
                                    <input type="text" class="form-control" id="pincode" name="pincode"
                                        value="<?php echo htmlspecialchars($user['pincode'] ?? ''); ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-accent btn-lg">
                                <i class="fas fa-save me-2"></i> Save Changes
                            </button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap & jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script>
        $(document).ready(function () {
            // Preview image before upload
            $("#fileUpload").change(function () {
                readURL(this);
            });

            function readURL(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function (e) {
                        $('#profile-preview').attr('src', e.target.result);
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            }

            // Show confirmation before removing photo
            $('button[name="delete_photo"]').click(function (e) {
                if (!confirm('Are you sure you want to remove your profile photo?')) {
                    e.preventDefault();
                }
            });

            // Prevent any interaction with readonly fields
            $('input[readonly]').on('click focus', function(e) {
                e.preventDefault();
                $(this).blur();
            });

            // Style the readonly fields to look more disabled
            $('input[readonly]').css({
                'cursor': 'not-allowed',
                'user-select': 'none'
            });
        });
    </script>
</body>

</html>