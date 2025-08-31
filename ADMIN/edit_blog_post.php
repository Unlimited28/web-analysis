<?php
session_start();
require_once '../includes/database.php';
require_once '../includes/file_upload.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'super_admin') {
    header('Location: ../public/login.php');
    exit;
}

$db = get_db_connection();
$uploadErrors = [];
$post = null;

// Get post data
if (isset($_GET['id'])) {
    $stmt = $db->prepare('SELECT * FROM blogs WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    $post = $stmt->fetch();
    
    if (!$post) {
        header('Location: blog-management.php?error=not_found');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $post) {
    $title = $_POST['post_title'];
    $content = $_POST['post_content'];
    $status = isset($_POST['publish']) ? 'published' : 'draft';
    $featured_image = $post['featured_image']; // Keep existing image by default

    // Basic slug generation
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    // Handle featured image upload
    if (isset($_FILES['feature_image']) && $_FILES['feature_image']['error'] === UPLOAD_ERR_OK) {
        $uploadHandler = new FileUploadHandler('../assets/');
        $uploadResult = $uploadHandler->uploadFile($_FILES['feature_image'], 'images/blog');
        
        if ($uploadResult['success']) {
            // Delete old image if exists
            if ($post['featured_image'] && file_exists('../' . $post['featured_image'])) {
                $uploadHandler->deleteFile('../' . $post['featured_image']);
            }
            $featured_image = $uploadResult['relative_path'];
        } else {
            $uploadErrors = $uploadResult['errors'];
        }
    }

    if (empty($uploadErrors)) {
        $stmt = $db->prepare('UPDATE blogs SET title = ?, slug = ?, content = ?, status = ?, featured_image = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$title, $slug, $content, $status, $featured_image, $post['id']]);

        header('Location: blog-management.php?success=updated');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog Post - Super Admin</title>

    <!-- Google Fonts & Remix Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

    <!-- Theme & Dashboard CSS -->
    <link rel="stylesheet" href="../assets/css/theme.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    
    <!-- Rich Text Editor -->
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-container"><img src="../assets/images/logo.png" alt="Logo" class="logo-img"></div>
                <div class="title">Super Admin</div>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>

                <div class="nav-title">User Management</div>
                <a href="user-management.php"><i class="ri-team-line"></i> Manage Users</a>
                <a href="finance_dashboard.php"><i class="ri-bank-card-line"></i> Finance Dashboard</a>
                <a href="voucher-management.php"><i class="ri-coupon-3-line"></i> Voucher Management</a>
                <a href="camp_files.php"><i class="ri-file-excel-2-line"></i> Camp Files</a>

                <div class="nav-title">Content</div>
                <a href="exam-management.php"><i class="ri-file-list-3-line"></i> Exam Management</a>
                <a href="blog-management.php" class="active"><i class="ri-article-line"></i> Blog Management</a>
                <a href="gallery-management.php"><i class="ri-gallery-line"></i> Gallery Management</a>

                <div class="nav-title">Marketing</div>
                <a href="ads-management.php"><i class="ri-advertisement-line"></i> Ads Management</a>

                <div class="nav-title">System</div>
                <a href="notification-management.php"><i class="ri-notification-3-line"></i> Notifications</a>
                <a href="system_settings.php"><i class="ri-settings-3-line"></i> System Settings</a>
            </nav>
            <div class="sidebar-footer">
                <a href="logout.php"><i class="ri-logout-box-r-line"></i> Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="main-header">
                <div class="header-left">
                    <h1 class="page-title">Edit Blog Post</h1>
                </div>
                <div class="header-right">
                    <div class="user-profile">
                        <img src="../assets/images/pro.jpg" alt="User Avatar">
                    </div>
                </div>
            </header>

            <!-- Content Wrapper -->
            <div class="content-wrapper">
                <!-- Error Messages -->
                <?php if (!empty($uploadErrors)): ?>
                <div class="alert alert-danger" style="margin-bottom: 24px; padding: 12px; background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; border-radius: 4px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        <?php foreach ($uploadErrors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
                
                <?php if ($post): ?>
                <div class="dash-card">
                    <div class="dash-card-header">
                        <h3>Edit Post: <?php echo htmlspecialchars($post['title']); ?></h3>
                        <a href="blog-management.php" class="btn btn-secondary">Back to Blog Management</a>
                    </div>
                    <div class="dash-card-content">
                        <form class="dash-form" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="post_title">Post Title</label>
                                <input type="text" id="post_title" name="post_title" class="form-control" value="<?php echo htmlspecialchars($post['title']); ?>" required maxlength="255">
                            </div>
                            <div class="form-group">
                                <label for="post_content">Content</label>
                                <textarea id="post_content" name="post_content" class="form-control" rows="15" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label for="feature_image">Feature Image</label>
                                <?php if ($post['featured_image']): ?>
                                <div style="margin-bottom: 8px;">
                                    <img src="../<?php echo htmlspecialchars($post['featured_image']); ?>" alt="Current featured image" style="max-width: 200px; height: auto; border-radius: 4px;">
                                    <p style="font-size: 12px; color: #666; margin: 4px 0;">Current image (upload new to replace)</p>
                                </div>
                                <?php endif; ?>
                                <input type="file" id="feature_image" name="feature_image" class="form-control" accept="image/*">
                                <small style="color: #666; font-size: 12px; margin-top: 4px; display: block;">
                                    Supported formats: JPEG, PNG, GIF, WebP. Maximum size: 2MB.
                                </small>
                            </div>
                            <div style="display: flex; gap: 16px;">
                                <button type="submit" name="draft" class="btn btn-secondary">Save as Draft</button>
                                <button type="submit" name="publish" class="btn btn-primary">Update & Publish</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php else: ?>
                <div class="dash-card">
                    <div class="dash-card-content">
                        <p>Post not found.</p>
                        <a href="blog-management.php" class="btn btn-primary">Back to Blog Management</a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
    <script>
        // Initialize TinyMCE Rich Text Editor
        tinymce.init({
            selector: '#post_content',
            height: 400,
            menubar: false,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | ' +
                'bold italic backcolor | alignleft aligncenter ' +
                'alignright alignjustify | bullist numlist outdent indent | ' +
                'removeformat | help',
            content_style: 'body { font-family: Inter, sans-serif; font-size: 14px; }',
            branding: false
        });
    </script>
</body>
</html>