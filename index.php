<?php
require_once __DIR__ . '/includes/layout.php';

$items = load_syllabuses();
$q = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');

$filtered = array_values(array_filter($items, function ($item) use ($q, $status) {
    $matchesQ = $q === ''
        || stripos($item['subject_code'] ?? '', $q) !== false
        || stripos($item['subject_name'] ?? '', $q) !== false
        || stripos($item['lecturer'] ?? '', $q) !== false
        || stripos($item['department'] ?? '', $q) !== false;

    $matchesStatus = $status === '' || ($item['status'] ?? '') === $status;

    return $matchesQ && $matchesStatus;
}));

$counts = count_by_status($items);

render_header('Dashboard');
?>

<?php if (isset($_GET['message'])): ?>
    <div class="alert"><?php echo e($_GET['message']); ?></div>
<?php endif; ?>

<section class="hero">
    <div class="card">
        <h2>Simple SMD Dashboard</h2>
        <p>This demo focuses on the core flow: manage syllabus records, review status, and publish final versions.</p>
        <ul class="list">
            <li>Role switching for Lecturer, HoD, AA, Principal, Admin, and Student</li>
            <li>Syllabus create, edit, view, delete</li>
            <li>Workflow status from Draft to Published</li>
            <li>Search and filter support</li>
        </ul>
    </div>
    <div class="card">
        <h3>Current Access</h3>
        <p><strong><?php echo e(current_role_label()); ?></strong></p>
        <p class="muted">Use the switch role page to test each workflow step quickly.</p>
        <a class="btn" href="login.php">Switch Demo Role</a>
    </div>
</section>

<section class="grid">
    <div class="card"><h3>Total</h3><p><?php echo count($items); ?> syllabuses</p></div>
    <div class="card"><h3>Draft</h3><p><?php echo $counts['Draft'] ?? 0; ?></p></div>
    <div class="card"><h3>In Review</h3><p><?php echo $counts['Pending Review'] ?? 0; ?></p></div>
    <div class="card"><h3>Published</h3><p><?php echo $counts['Published'] ?? 0; ?></p></div>
</section>

<section class="card" style="margin-top: 20px;">
    <div class="section-title">
        <h2>Syllabus List</h2>
        <?php if (can_manage_content(current_role())): ?>
            <a class="btn success" href="edit.php">Create New</a>
        <?php endif; ?>
    </div>

    <form class="toolbar" method="get">
        <input type="text" name="q" placeholder="Search by code, subject, lecturer..." value="<?php echo e($q); ?>">
        <select name="status">
            <option value="">All statuses</option>
            <?php foreach (WORKFLOW_STATUSES as $workflowStatus): ?>
                <option value="<?php echo e($workflowStatus); ?>" <?php echo $status === $workflowStatus ? 'selected' : ''; ?>>
                    <?php echo e($workflowStatus); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Subject</th>
                    <th>Lecturer</th>
                    <th>Year</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$filtered): ?>
                    <tr>
                        <td colspan="6">No syllabus found.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($filtered as $item): ?>
                    <tr>
                        <td><?php echo e($item['subject_code']); ?></td>
                        <td>
                            <strong><?php echo e($item['subject_name']); ?></strong><br>
                            <span class="muted"><?php echo e($item['department']); ?></span>
                        </td>
                        <td><?php echo e($item['lecturer']); ?></td>
                        <td><?php echo e($item['year']); ?></td>
                        <td><span class="badge"><?php echo e($item['status']); ?></span></td>
                        <td class="actions">
                            <a class="btn secondary" href="syllabus.php?id=<?php echo urlencode($item['id']); ?>">View</a>
                            <?php if (can_manage_content(current_role())): ?>
                                <a class="btn" href="edit.php?id=<?php echo urlencode($item['id']); ?>">Edit</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php render_footer(); ?>
