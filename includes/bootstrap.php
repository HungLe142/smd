<?php
session_start();

const DATA_FILE = __DIR__ . '/../data/syllabuses.json';
const WORKFLOW_STATUSES = ['Draft', 'Pending Review', 'Pending Approval', 'Approved', 'Published'];

$ROLE_LABELS = [
    'admin' => 'System Admin',
    'lecturer' => 'Lecturer',
    'hod' => 'Head of Department',
    'aa' => 'Academic Affairs',
    'principal' => 'Principal / Rector',
    'student' => 'Student / Public User',
];

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function current_role(): string
{
    return $_SESSION['role'] ?? 'student';
}

function current_role_label(): string
{
    global $ROLE_LABELS;
    $role = current_role();
    return $ROLE_LABELS[$role] ?? 'Guest';
}

function require_demo_login(): void
{
    if (!isset($_SESSION['role'])) {
        $_SESSION['role'] = 'student';
        $_SESSION['user_name'] = 'Demo Student';
    }
}

function load_syllabuses(): array
{
    if (!file_exists(DATA_FILE)) {
        save_syllabuses(seed_syllabuses());
    }

    $json = file_get_contents(DATA_FILE);
    $items = json_decode($json ?: '[]', true);

    return is_array($items) ? $items : [];
}

function save_syllabuses(array $items): void
{
    file_put_contents(DATA_FILE, json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function seed_syllabuses(): array
{
    return [
        [
            'id' => 'SMD101',
            'subject_code' => 'SMD101',
            'subject_name' => 'Introduction to Digital Syllabus Management',
            'lecturer' => 'Dr. Minh Nguyen',
            'department' => 'Information Systems',
            'year' => '2025',
            'status' => 'Published',
            'clo' => 'Understand syllabus structure; use the platform; track version history.',
            'plo' => 'PLO1, PLO3',
            'prerequisites' => 'None',
            'assessment' => 'Quiz 20%, Assignment 30%, Final Exam 50%',
            'materials' => 'Lecture slides, policy handbook, LMS links',
            'summary' => 'Foundational course introducing digital syllabus management and academic workflows.',
            'created_at' => '2026-04-16 09:00:00',
        ],
        [
            'id' => 'SWE201',
            'subject_code' => 'SWE201',
            'subject_name' => 'Software Requirements Engineering',
            'lecturer' => 'Ms. Lan Pham',
            'department' => 'Software Engineering',
            'year' => '2026',
            'status' => 'Pending Review',
            'clo' => 'Write use cases; define functional and non-functional requirements.',
            'plo' => 'PLO2, PLO4',
            'prerequisites' => 'Programming Fundamentals',
            'assessment' => 'Project 40%, Midterm 20%, Final 40%',
            'materials' => 'SRS templates, UML handbook',
            'summary' => 'Covers requirement elicitation, analysis, specification, and validation.',
            'created_at' => '2026-04-16 09:30:00',
        ],
        [
            'id' => 'AI305',
            'subject_code' => 'AI305',
            'subject_name' => 'Applied AI for Education',
            'lecturer' => 'Mr. Quang Le',
            'department' => 'Computer Science',
            'year' => '2026',
            'status' => 'Draft',
            'clo' => 'Apply NLP tools; compare syllabus versions; generate summaries.',
            'plo' => 'PLO3, PLO5',
            'prerequisites' => 'Machine Learning Basics',
            'assessment' => 'Lab 30%, Project 30%, Final 40%',
            'materials' => 'Research papers, Python notebooks',
            'summary' => 'Explores AI-assisted analysis, similarity detection, and educational automation.',
            'created_at' => '2026-04-16 10:00:00',
        ],
    ];
}

function find_syllabus(string $id): ?array
{
    foreach (load_syllabuses() as $item) {
        if (($item['id'] ?? '') === $id) {
            return $item;
        }
    }

    return null;
}

function upsert_syllabus(array $payload): void
{
    $items = load_syllabuses();
    $updated = false;

    foreach ($items as &$item) {
        if (($item['id'] ?? '') === $payload['id']) {
            $item = array_merge($item, $payload);
            $updated = true;
            break;
        }
    }

    if (!$updated) {
        $items[] = $payload;
    }

    save_syllabuses($items);
}

function delete_syllabus_by_id(string $id): void
{
    $items = array_values(array_filter(load_syllabuses(), fn ($item) => ($item['id'] ?? '') !== $id));
    save_syllabuses($items);
}

function count_by_status(array $items): array
{
    $counts = array_fill_keys(WORKFLOW_STATUSES, 0);

    foreach ($items as $item) {
        $status = $item['status'] ?? 'Draft';
        if (!isset($counts[$status])) {
            $counts[$status] = 0;
        }
        $counts[$status]++;
    }

    return $counts;
}

function allowed_actions(string $role, string $status): array
{
    $map = [
        'lecturer' => [
            'Draft' => ['submit_review' => 'Submit for Review'],
        ],
        'hod' => [
            'Pending Review' => [
                'approve_level1' => 'Approve to AA',
                'reject_to_lecturer' => 'Reject to Lecturer',
            ],
        ],
        'aa' => [
            'Pending Approval' => [
                'approve_level2' => 'Approve to Principal',
                'reject_to_hod' => 'Return to HoD',
            ],
        ],
        'principal' => [
            'Approved' => ['publish' => 'Publish'],
        ],
        'admin' => [
            'Approved' => ['publish' => 'Publish'],
            'Published' => ['archive' => 'Unpublish'],
        ],
    ];

    return $map[$role][$status] ?? [];
}

function apply_workflow_action(string $role, string $action, string $id): bool
{
    $items = load_syllabuses();
    $changed = false;

    $transitions = [
        'lecturer' => ['submit_review' => 'Pending Review'],
        'hod' => [
            'approve_level1' => 'Pending Approval',
            'reject_to_lecturer' => 'Draft',
        ],
        'aa' => [
            'approve_level2' => 'Approved',
            'reject_to_hod' => 'Pending Review',
        ],
        'principal' => ['publish' => 'Published'],
        'admin' => [
            'publish' => 'Published',
            'archive' => 'Approved',
        ],
    ];

    if (!isset($transitions[$role][$action])) {
        return false;
    }

    foreach ($items as &$item) {
        if (($item['id'] ?? '') === $id) {
            $item['status'] = $transitions[$role][$action];
            $changed = true;
            break;
        }
    }

    if ($changed) {
        save_syllabuses($items);
    }

    return $changed;
}

function can_manage_content(string $role): bool
{
    return in_array($role, ['admin', 'lecturer'], true);
}

require_demo_login();
