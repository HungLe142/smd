<?php
require_once __DIR__ . '/includes/layout.php';

$id = $_GET['id'] ?? '';
$item = find_syllabus($id);

if (!$item) {
    header('Location: index.php?message=' . urlencode('Syllabus not found.'));
    exit;
}

$actions = allowed_actions(current_role(), $item['status']);
render_header('Syllabus Detail');
?>

<section class="card">
    <div class="section-title">
        <div>
            <h2><?php echo e($item['subject_name']); ?></h2>
            <p class="muted"><?php echo e($item['subject_code']); ?> • <?php echo e($item['department']); ?> • <?php echo e($item['year']); ?></p>
        </div>
        <span class="badge"><?php echo e($item['status']); ?></span>
    </div>

    <div class="actions" style="margin-top: 16px;">
        <a class="btn secondary" href="index.php">Back</a>
        <?php if (can_manage_content(current_role())): ?>
            <a class="btn" href="edit.php?id=<?php echo urlencode($item['id']); ?>">Edit</a>
            <a class="btn danger" href="delete.php?id=<?php echo urlencode($item['id']); ?>" onclick="return confirm('Delete this syllabus?');">Delete</a>
        <?php endif; ?>

        <?php foreach ($actions as $action => $label): ?>
            <a class="btn success" href="action.php?id=<?php echo urlencode($item['id']); ?>&action=<?php echo urlencode($action); ?>">
                <?php echo e($label); ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="detail-grid" style="margin-top: 18px;">
    <div class="card">
        <h3>Lecturer</h3>
        <p><?php echo e($item['lecturer']); ?></p>
    </div>
    <div class="card">
        <h3>Prerequisites</h3>
        <p><?php echo e($item['prerequisites']); ?></p>
    </div>
    <div class="card">
        <h3>CLO</h3>
        <p><?php echo nl2br(e($item['clo'])); ?></p>
    </div>
    <div class="card">
        <h3>PLO Mapping</h3>
        <p><?php echo nl2br(e($item['plo'])); ?></p>
    </div>
    <div class="card">
        <h3>Assessment</h3>
        <p><?php echo nl2br(e($item['assessment'])); ?></p>
    </div>
    <div class="card">
        <h3>Learning Materials</h3>
        <p><?php echo nl2br(e($item['materials'])); ?></p>
    </div>
</section>

<section class="card" style="margin-top: 18px;">
    <h3>AI-Friendly Summary</h3>
    <p><?php echo nl2br(e($item['summary'])); ?></p>
</section>

<?php render_footer(); ?>
