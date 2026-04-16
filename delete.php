<?php
require_once __DIR__ . '/includes/bootstrap.php';

$id = $_GET['id'] ?? '';
$item = $id ? find_syllabus($id) : null;

if (!$item) {
    header('Location: index.php?message=' . urlencode('Syllabus not found.'));
    exit;
}

if (!can_manage_content(current_role())) {
    header('Location: index.php?message=' . urlencode('You do not have permission to delete this record.'));
    exit;
}

if (current_role() === 'lecturer' && ($item['status'] ?? '') === 'Published') {
    header('Location: syllabus.php?id=' . urlencode($id) . '&message=' . urlencode('Published syllabus cannot be deleted by Lecturer.'));
    exit;
}

delete_syllabus_by_id($id);
header('Location: index.php?message=' . urlencode('Syllabus deleted successfully.'));
exit;
