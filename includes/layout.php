<?php
require_once __DIR__ . '/bootstrap.php';

function render_header(string $title): void
{
    $role = current_role();
    $label = current_role_label();
    $user = $_SESSION['user_name'] ?? 'Demo User';

    echo '<!DOCTYPE html>';
    echo '<html lang="en">';
    echo '<head>';
    echo '    <meta charset="UTF-8">';
    echo '    <meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '    <title>' . e($title) . '</title>';
    echo '    <link rel="stylesheet" href="assets/style.css">';
    echo '</head>';
    echo '<body>';
    echo '    <header class="topbar">';
    echo '        <div>';
    echo '            <h1>SMD Simple Demo</h1>';
    echo '            <p>Syllabus Management and Digitalization System</p>';
    echo '        </div>';
    echo '        <div class="topbar-right">';
    echo '            <span class="badge">' . e($label) . '</span>';
    echo '            <span class="muted">' . e($user) . '</span>';
    echo '        </div>';
    echo '    </header>';
    echo '    <nav class="nav">';
    echo '        <a href="index.php"' . ($title === 'Dashboard' ? ' class="active"' : '') . '>Dashboard</a>';
    echo '        <a href="login.php"' . ($title === 'Login' ? ' class="active"' : '') . '>Switch Role</a>';

    if (can_manage_content($role)) {
        echo '        <a href="edit.php">New Syllabus</a>';
    }

    echo '        <a href="logout.php">Logout</a>';
    echo '    </nav>';
    echo '    <main class="container">';
}

function render_footer(): void
{
    echo '    </main>';
    echo '</body>';
    echo '</html>';
}
