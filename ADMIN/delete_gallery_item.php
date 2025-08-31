<?php
session_start();
require_once '../includes/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'super_admin') {
    header('Location: ../public/login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $db = get_db_connection();
    
    // Get the image path before deleting
    $stmt = $db->prepare('SELECT image_path FROM gallery WHERE id = ?');
    $stmt->execute([$id]);
    $photo = $stmt->fetch();
    
    if ($photo) {
        // Delete the file from filesystem
        if (file_exists('../' . $photo['image_path'])) {
            unlink('../' . $photo['image_path']);
        }
        
        // Delete from database
        $stmt = $db->prepare('DELETE FROM gallery WHERE id = ?');
        $stmt->execute([$id]);
    }
}

header('Location: gallery-management.php');
exit;
?>