<?php
session_start();
require_once '../includes/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'super_admin') {
    header('Location: ../public/login.php');
    exit;
}

$db = get_db_connection();

// Handle moderation actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $content_id = $_POST['content_id'] ?? '';
    $content_type = $_POST['content_type'] ?? '';
    
    if ($action && $content_id && $content_type) {
        switch ($action) {
            case 'approve':
                if ($content_type === 'blog') {
                    $stmt = $db->prepare('UPDATE blogs SET status = "published", moderation_status = "approved", moderated_by = ?, moderated_at = NOW() WHERE id = ?');
                    $stmt->execute([$_SESSION['user_id'], $content_id]);
                } elseif ($content_type === 'gallery') {
                    $stmt = $db->prepare('UPDATE gallery SET moderation_status = "approved", moderated_by = ?, moderated_at = NOW() WHERE id = ?');
                    $stmt->execute([$_SESSION['user_id'], $content_id]);
                }
                break;
                
            case 'reject':
                $reason = $_POST['reason'] ?? 'Content does not meet community guidelines';
                if ($content_type === 'blog') {
                    $stmt = $db->prepare('UPDATE blogs SET status = "draft", moderation_status = "rejected", moderation_reason = ?, moderated_by = ?, moderated_at = NOW() WHERE id = ?');
                    $stmt->execute([$reason, $_SESSION['user_id'], $content_id]);
                } elseif ($content_type === 'gallery') {
                    $stmt = $db->prepare('UPDATE gallery SET moderation_status = "rejected", moderation_reason = ?, moderated_by = ?, moderated_at = NOW() WHERE id = ?');
                    $stmt->execute([$reason, $_SESSION['user_id'], $content_id]);
                }
                break;
                
            case 'flag':
                $reason = $_POST['reason'] ?? 'Flagged for review';
                if ($content_type === 'blog') {
                    $stmt = $db->prepare('UPDATE blogs SET moderation_status = "flagged", moderation_reason = ?, moderated_by = ?, moderated_at = NOW() WHERE id = ?');
                    $stmt->execute([$reason, $_SESSION['user_id'], $content_id]);
                } elseif ($content_type === 'gallery') {
                    $stmt = $db->prepare('UPDATE gallery SET moderation_status = "flagged", moderation_reason = ?, moderated_by = ?, moderated_at = NOW() WHERE id = ?');
                    $stmt->execute([$reason, $_SESSION['user_id'], $content_id]);
                }
                break;
        }
    }
    
    header('Location: content-moderation.php?success=1');
    exit;
}

// Get content for moderation - handle missing columns gracefully
try {
    $pendingBlogs = $db->query("
        SELECT b.*, u.full_name as author_name, 
               COALESCE(m.full_name, 'System') as moderator_name,
               COALESCE(b.moderation_status, 'pending') as moderation_status
        FROM blogs b 
        LEFT JOIN users u ON b.author_id = u.id 
        LEFT JOIN users m ON b.moderated_by = m.id
        WHERE COALESCE(b.moderation_status, 'pending') IN ('pending', 'flagged')
        ORDER BY b.created_at DESC
    ")->fetchAll();
} catch (Exception $e) {
    $pendingBlogs = [];
}

try {
    $pendingGallery = $db->query("
        SELECT g.*, u.full_name as author_name,
               COALESCE(m.full_name, 'System') as moderator_name,
               COALESCE(g.moderation_status, 'pending') as moderation_status
        FROM gallery g 
        LEFT JOIN users u ON g.uploaded_by = u.id 
        LEFT JOIN users m ON g.moderated_by = m.id
        WHERE COALESCE(g.moderation_status, 'pending') IN ('pending', 'flagged')
        ORDER BY g.created_at DESC
    ")->fetchAll();
} catch (Exception $e) {
    $pendingGallery = [];
}

// Get recent moderation activity
try {
    $recentActivity = $db->query("
        SELECT 'blog' as type, b.title as content_title, 
               COALESCE(b.moderation_status, 'pending') as moderation_status, 
               COALESCE(b.moderation_reason, '') as moderation_reason,
               COALESCE(b.moderated_at, b.created_at) as moderated_at, 
               COALESCE(m.full_name, 'System') as moderator_name
        FROM blogs b 
        LEFT JOIN users m ON b.moderated_by = m.id
        WHERE b.moderated_at IS NOT NULL OR b.moderation_status IS NOT NULL
        ORDER BY COALESCE(b.moderated_at, b.created_at) DESC LIMIT 10
    ")->fetchAll();
} catch (Exception $e) {
    $recentActivity = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Moderation - Super Admin</title>

    <!-- Google Fonts & Remix Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

    <!-- Theme & Dashboard CSS -->
    <link rel="stylesheet" href="../assets/css/theme.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    
    <style>
        .moderation-item {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 16px;
            background: white;
        }
        .moderation-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-flagged { background: #f8d7da; color: #721c24; }
        .status-approved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        .content-preview {
            max-height: 100px;
            overflow: hidden;
            margin: 8px 0;
            color: #666;
            font-size: 14px;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            max-width: 500px;
        }
    </style>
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
                <a href="blog-management.php"><i class="ri-article-line"></i> Blog Management</a>
                <a href="gallery-management.php"><i class="ri-gallery-line"></i> Gallery Management</a>
                <a href="content-moderation.php" class="active"><i class="ri-shield-check-line"></i> Content Moderation</a>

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
                    <h1 class="page-title">Content Moderation</h1>
                </div>
                <div class="header-right">
                    <div class="user-profile">
                        <img src="../assets/images/pro.jpg" alt="User Avatar">
                    </div>
                </div>
            </header>

            <!-- Content Wrapper -->
            <div class="content-wrapper">
                <!-- Success Message -->
                <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success" style="margin-bottom: 24px; padding: 12px; background: #d4edda; border: 1px solid #c3e6cb; color: #155724; border-radius: 4px;">
                    Moderation action completed successfully!
                </div>
                <?php endif; ?>

                <!-- Database Schema Notice -->
                <div class="dash-card" style="margin-bottom: 24px; background: #fff3cd; border-color: #ffeaa7;">
                    <div class="dash-card-content">
                        <h4 style="color: #856404; margin: 0 0 8px 0;"><i class="ri-information-line"></i> Database Setup Required</h4>
                        <p style="margin: 0; color: #856404;">To enable full moderation features, please run the database migration file: <code>database/add_moderation_columns.sql</code></p>
                    </div>
                </div>

                <!-- Pending Blog Posts -->
                <div class="dash-card" style="margin-bottom: 24px;">
                    <div class="dash-card-header">
                        <h3>Pending Blog Posts (<?php echo count($pendingBlogs); ?>)</h3>
                    </div>
                    <div class="dash-card-content">
                        <?php if (empty($pendingBlogs)): ?>
                            <p style="color: #666; text-align: center; padding: 20px;">No blog posts pending moderation.</p>
                        <?php else: ?>
                            <?php foreach ($pendingBlogs as $blog): ?>
                            <div class="moderation-item">
                                <div style="display: flex; justify-content: space-between; align-items: start;">
                                    <div style="flex: 1;">
                                        <h4 style="margin: 0 0 8px 0;"><?php echo htmlspecialchars($blog['title']); ?></h4>
                                        <p style="margin: 0; font-size: 14px; color: #666;">
                                            By: <?php echo htmlspecialchars($blog['author_name'] ?? 'Unknown'); ?> | 
                                            Created: <?php echo date('M j, Y', strtotime($blog['created_at'])); ?>
                                        </p>
                                        <div class="content-preview">
                                            <?php echo htmlspecialchars(substr(strip_tags($blog['content']), 0, 200)) . '...'; ?>
                                        </div>
                                    </div>
                                    <span class="status-badge status-<?php echo $blog['moderation_status']; ?>">
                                        <?php echo ucfirst($blog['moderation_status']); ?>
                                    </span>
                                </div>
                                <div class="moderation-actions">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="content_id" value="<?php echo $blog['id']; ?>">
                                        <input type="hidden" name="content_type" value="blog">
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" class="btn btn-sm" style="background: #28a745; color: white;">
                                            <i class="ri-check-line"></i> Approve
                                        </button>
                                    </form>
                                    <button onclick="showRejectModal('blog', <?php echo $blog['id']; ?>)" class="btn btn-sm" style="background: #dc3545; color: white;">
                                        <i class="ri-close-line"></i> Reject
                                    </button>
                                    <button onclick="showFlagModal('blog', <?php echo $blog['id']; ?>)" class="btn btn-secondary btn-sm">
                                        <i class="ri-flag-line"></i> Flag
                                    </button>
                                    <a href="edit_blog_post.php?id=<?php echo $blog['id']; ?>" class="btn btn-secondary btn-sm">
                                        <i class="ri-edit-line"></i> Edit
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Pending Gallery Items -->
                <div class="dash-card" style="margin-bottom: 24px;">
                    <div class="dash-card-header">
                        <h3>Pending Gallery Items (<?php echo count($pendingGallery); ?>)</h3>
                    </div>
                    <div class="dash-card-content">
                        <?php if (empty($pendingGallery)): ?>
                            <p style="color: #666; text-align: center; padding: 20px;">No gallery items pending moderation.</p>
                        <?php else: ?>
                            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px;">
                                <?php foreach ($pendingGallery as $item): ?>
                                <div class="moderation-item">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                                        <div>
                                            <h4 style="margin: 0 0 4px 0;"><?php echo htmlspecialchars($item['title'] ?: 'Untitled'); ?></h4>
                                            <p style="margin: 0; font-size: 12px; color: #666;">
                                                By: <?php echo htmlspecialchars($item['author_name'] ?? 'Unknown'); ?>
                                            </p>
                                        </div>
                                        <span class="status-badge status-<?php echo $item['moderation_status']; ?>">
                                            <?php echo ucfirst($item['moderation_status']); ?>
                                        </span>
                                    </div>
                                    <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" alt="Gallery item" style="width: 100%; height: 150px; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
                                    <div class="moderation-actions">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="content_id" value="<?php echo $item['id']; ?>">
                                            <input type="hidden" name="content_type" value="gallery">
                                            <input type="hidden" name="action" value="approve">
                                            <button type="submit" class="btn btn-sm" style="background: #28a745; color: white;">
                                                <i class="ri-check-line"></i> Approve
                                            </button>
                                        </form>
                                        <button onclick="showRejectModal('gallery', <?php echo $item['id']; ?>)" class="btn btn-sm" style="background: #dc3545; color: white;">
                                            <i class="ri-close-line"></i> Reject
                                        </button>
                                        <button onclick="showFlagModal('gallery', <?php echo $item['id']; ?>)" class="btn btn-secondary btn-sm">
                                            <i class="ri-flag-line"></i> Flag
                                        </button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Moderation Activity -->
                <div class="dash-card">
                    <div class="dash-card-header">
                        <h3>Recent Moderation Activity</h3>
                    </div>
                    <div class="dash-card-content">
                        <?php if (empty($recentActivity)): ?>
                            <p style="color: #666; text-align: center; padding: 20px;">No recent moderation activity.</p>
                        <?php else: ?>
                        <table class="dash-table">
                            <thead>
                                <tr>
                                    <th>Content</th>
                                    <th>Type</th>
                                    <th>Action</th>
                                    <th>Moderator</th>
                                    <th>Date</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentActivity as $activity): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($activity['content_title']); ?></td>
                                    <td><?php echo ucfirst($activity['type']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $activity['moderation_status']; ?>">
                                            <?php echo ucfirst($activity['moderation_status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($activity['moderator_name']); ?></td>
                                    <td><?php echo date('M j, Y H:i', strtotime($activity['moderated_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($activity['moderation_reason'] ?: '-'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="modal">
        <div class="modal-content">
            <h3>Reject Content</h3>
            <form id="rejectForm" method="POST">
                <input type="hidden" name="content_id" id="rejectContentId">
                <input type="hidden" name="content_type" id="rejectContentType">
                <input type="hidden" name="action" value="reject">
                <div class="form-group" style="margin-bottom: 16px;">
                    <label for="rejectReason">Reason for rejection:</label>
                    <textarea name="reason" id="rejectReason" class="form-control" rows="3" placeholder="Explain why this content is being rejected..." required></textarea>
                </div>
                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                    <button type="button" onclick="closeModal('rejectModal')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn" style="background: #dc3545; color: white;">Reject Content</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Flag Modal -->
    <div id="flagModal" class="modal">
        <div class="modal-content">
            <h3>Flag Content</h3>
            <form id="flagForm" method="POST">
                <input type="hidden" name="content_id" id="flagContentId">
                <input type="hidden" name="content_type" id="flagContentType">
                <input type="hidden" name="action" value="flag">
                <div class="form-group" style="margin-bottom: 16px;">
                    <label for="flagReason">Reason for flagging:</label>
                    <textarea name="reason" id="flagReason" class="form-control" rows="3" placeholder="Why is this content being flagged for review?" required></textarea>
                </div>
                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                    <button type="button" onclick="closeModal('flagModal')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn" style="background: #ffc107; color: #212529;">Flag Content</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showRejectModal(contentType, contentId) {
            document.getElementById('rejectContentId').value = contentId;
            document.getElementById('rejectContentType').value = contentType;
            document.getElementById('rejectModal').style.display = 'block';
        }

        function showFlagModal(contentType, contentId) {
            document.getElementById('flagContentId').value = contentId;
            document.getElementById('flagContentType').value = contentType;
            document.getElementById('flagModal').style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>