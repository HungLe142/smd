<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !can_manage_content(current_role())) {
    header('Location: index.php?message=' . urlencode('Invalid request.'));
    exit;
}

$existingId = trim($_POST['id'] ?? '');
$subjectCode = strtoupper(trim($_POST['subject_code'] ?? ''));
$subjectName = trim($_POST['subject_name'] ?? '');

if ($subjectCode === '' || $subjectName === '') {
    header('Location: index.php?message=' . urlencode('Subject code and subject name are required.'));
    exit;
}

$id = $existingId !== '' ? $existingId : preg_replace('/[^A-Z0-9]/', '', $subjectCode);

if ($id === '') {
    $id = 'SUB' . time();
}

$original = $existingId ? find_syllabus($existingId) : null;

$payload = [
    'id' => $id,
    'subject_code' => $subjectCode,
    'subject_name' => $subjectName,
    'lecturer' => trim($_POST['lecturer'] ?? ''),
    'department' => trim($_POST['department'] ?? ''),
    'year' => trim($_POST['year'] ?? date('Y')),
    'status' => $original['status'] ?? 'Draft',
    'clo' => trim($_POST['clo'] ?? ''),
    'plo' => trim($_POST['plo'] ?? ''),
    'prerequisites' => trim($_POST['prerequisites'] ?? ''),
    'assessment' => trim($_POST['assessment'] ?? ''),
    'materials' => trim($_POST['materials'] ?? ''),
    'summary' => trim($_POST['summary'] ?? ''),
    'created_at' => $original['created_at'] ?? date('Y-m-d H:i:s'),
];

upsert_syllabus($payload);

header('Location: syllabus.php?id=' . urlencode($id) . '&message=' . urlencode('Syllabus saved successfully.'));
exit;
