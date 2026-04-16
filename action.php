<?php
require_once __DIR__ . '/includes/bootstrap.php';

$id = $_GET['id'] ?? '';
$action = $_GET['action'] ?? '';

if ($id === '' || $action === '') {
    header('Location: index.php?message=' . urlencode('Missing workflow action.'));
    exit;
}

$updated = apply_workflow_action(current_role(), $action, $id);
$message = $updated ? 'Workflow updated successfully.' : 'You do not have permission for this action.';

header('Location: syllabus.php?id=' . urlencode($id) . '&message=' . urlencode($message));
exit;
