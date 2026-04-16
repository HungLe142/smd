<?php
require_once __DIR__ . '/includes/layout.php';

if (!can_manage_content(current_role())) {
    header('Location: index.php?message=' . urlencode('Only Admin or Lecturer can edit syllabus data.'));
    exit;
}

$id = $_GET['id'] ?? '';
$item = $id ? find_syllabus($id) : null;

if ($id && !$item) {
    header('Location: index.php?message=' . urlencode('Syllabus not found.'));
    exit;
}

$item = $item ?: [
    'id' => '',
    'subject_code' => '',
    'subject_name' => '',
    'lecturer' => '',
    'department' => '',
    'year' => date('Y'),
    'status' => 'Draft',
    'clo' => '',
    'plo' => '',
    'prerequisites' => '',
    'assessment' => '',
    'materials' => '',
    'summary' => '',
];

render_header('Edit Syllabus');
?>

<section class="card">
    <h2><?php echo $id ? 'Edit Syllabus' : 'Create New Syllabus'; ?></h2>
    <p class="muted">Keep it simple: enter the key syllabus information and save.</p>

    <form method="post" action="save.php" class="form-grid">
        <input type="hidden" name="id" value="<?php echo e($item['id']); ?>">
        <input type="hidden" name="status" value="<?php echo e($item['status']); ?>">

        <div class="detail-grid">
            <label>
                Subject Code
                <input type="text" name="subject_code" required value="<?php echo e($item['subject_code']); ?>">
            </label>
            <label>
                Subject Name
                <input type="text" name="subject_name" required value="<?php echo e($item['subject_name']); ?>">
            </label>
            <label>
                Lecturer
                <input type="text" name="lecturer" required value="<?php echo e($item['lecturer']); ?>">
            </label>
            <label>
                Department
                <input type="text" name="department" required value="<?php echo e($item['department']); ?>">
            </label>
            <label>
                Academic Year
                <input type="text" name="year" required value="<?php echo e($item['year']); ?>">
            </label>
            <label>
                Current Status
                <input type="text" value="<?php echo e($item['status']); ?>" disabled>
            </label>
        </div>

        <label>
            CLO
            <textarea name="clo" required><?php echo e($item['clo']); ?></textarea>
        </label>

        <label>
            PLO Mapping
            <textarea name="plo" required><?php echo e($item['plo']); ?></textarea>
        </label>

        <label>
            Prerequisites
            <textarea name="prerequisites"><?php echo e($item['prerequisites']); ?></textarea>
        </label>

        <label>
            Assessment
            <textarea name="assessment"><?php echo e($item['assessment']); ?></textarea>
        </label>

        <label>
            Learning Materials
            <textarea name="materials"><?php echo e($item['materials']); ?></textarea>
        </label>

        <label>
            Summary
            <textarea name="summary"><?php echo e($item['summary']); ?></textarea>
        </label>

        <div class="actions">
            <button type="submit">Save Syllabus</button>
            <a class="btn secondary" href="index.php">Cancel</a>
        </div>
    </form>
</section>

<?php render_footer(); ?>
