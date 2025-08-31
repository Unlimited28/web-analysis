<?php
session_start();
require_once '../includes/database.php';
require_once '../includes/file_upload.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'super_admin') {
    header('Location: ../public/login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $db = get_db_connection();
    
    // Get the blog post data before deleting
    $stmt = $db->prepare('SELECT featured_image FROM blogs WHERE id = ?');
    $stmt->execute([$id]);
    $post = $stmt->fetch();
    
    if ($post) {
        // Delete the featured image if exists
        if ($post['featured_image'] && file_exists('../' . $post['featured_image'])) {
            $uploadHandler = new FileUploadHandler('../assets/');
            $uploadHandler->deleteFile('../' . $post['featured_image']);
        }
        
        // Delete from database
        $stmt = $db->prepare('DELETE FROM blogs WHERE id = ?');
        $stmt->execute([$id]);
        
        header('Location: blog-management.php?success=deleted');
        exit;
    }
}

header('Location: blog-management.php?error=not_found');
exit;
?>