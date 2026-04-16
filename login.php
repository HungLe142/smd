<?php
require_once __DIR__ . '/includes/layout.php';

global $ROLE_LABELS;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? 'student';

    if (isset($ROLE_LABELS[$role])) {
        $_SESSION['role'] = $role;
        $_SESSION['user_name'] = $ROLE_LABELS[$role] . ' Demo';
        header('Location: index.php?message=' . urlencode('Role updated successfully.'));
        exit;
    }
}

render_header('Login');
?>

<section class="card" style="max-width: 560px; margin: 0 auto;">
    <h2>Switch Demo Role</h2>
    <p class="muted">This is a simple prototype login. Choose a role to test the workflow.</p>

    <form method="post" class="form-grid">
        <label>
            Role
            <select name="role">
                <?php foreach ($ROLE_LABELS as $key => $label): ?>
                    <option value="<?php echo e($key); ?>" <?php echo current_role() === $key ? 'selected' : ''; ?>>
                        <?php echo e($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <button type="submit">Use This Role</button>
    </form>
</section>

<?php render_footer(); ?>
