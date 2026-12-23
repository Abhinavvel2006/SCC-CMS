<?php

require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/template.php';
require_once __DIR__ . '/lib/college_content.php';
require_once __DIR__ . '/lib/public_site_content.php';

start_app_session();

$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$appBase = rtrim($scriptDirectory, '/');
define('APP_BASE', $appBase === '/' ? '' : $appBase);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = rtrim($path, '/') ?: '/';
if (APP_BASE !== '' && str_starts_with($path, APP_BASE . '/')) {
    $path = substr($path, strlen(APP_BASE)) ?: '/';
} elseif (APP_BASE !== '' && $path === APP_BASE) {
    $path = '/';
}

function app_flash(): array
{
    return flashes();
}

function send_chat_reply(string $reply): void
{
    header('Content-Type: application/json');
    echo json_encode(['reply' => $reply]);
    exit;
}

function ensure_college_updates_table(): void
{
    db()->exec(
        "CREATE TABLE IF NOT EXISTS college_updates (
            update_id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(180) NOT NULL,
            category VARCHAR(60) NOT NULL DEFAULT 'News',
            details TEXT,
            link_url VARCHAR(255),
            published_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )"
    );
}

function ensure_staff_accounts_table(): void
{
    db()->exec(
        "CREATE TABLE IF NOT EXISTS staff_account (
            staff_id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            staff_name VARCHAR(150),
            is_active TINYINT(1) NOT NULL DEFAULT 1
        )"
    );
}

function ensure_principal_information_table(): void
{
    db()->exec(
        "CREATE TABLE IF NOT EXISTS principal_information (
            principal_id INT AUTO_INCREMENT PRIMARY KEY,
            principal_name VARCHAR(150) NOT NULL,
            designation VARCHAR(150) NOT NULL,
            profile TEXT,
            information TEXT,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )"
    );
}

function ensure_student_setup_tokens_table(): void
{
    db()->exec(
        "CREATE TABLE IF NOT EXISTS student_setup_token (
            token_id BIGINT AUTO_INCREMENT PRIMARY KEY,
            student_id VARCHAR(20) NOT NULL,
            token_hash CHAR(64) NOT NULL UNIQUE,
            expires_at DATETIME NOT NULL,
            used_at DATETIME NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_student_setup_token_student (student_id),
            CONSTRAINT fk_student_setup_token_student
                FOREIGN KEY (student_id) REFERENCES student_login(student_id)
                ON DELETE CASCADE
        ) ENGINE=InnoDB"
    );
}

function issue_student_setup_link(PDO $pdo, string $studentId): string
{
    $token = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);
    $invalidate = $pdo->prepare(
        'UPDATE student_setup_token SET used_at = CURRENT_TIMESTAMP WHERE student_id = ? AND used_at IS NULL'
    );
    $invalidate->execute([$studentId]);

    $insert = $pdo->prepare(
        'INSERT INTO student_setup_token (student_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 24 HOUR))'
    );
    $insert->execute([$studentId, $tokenHash]);

    return template_route('student_setup_page', ['token' => $token]);
}

function valid_admission_input(array $input, PDO $pdo): ?array
{
    $studentName = trim((string) ($input['student_name'] ?? ''));
    $dob = trim((string) ($input['dob'] ?? ''));
    $gender = trim((string) ($input['gender'] ?? ''));
    $email = trim((string) ($input['email'] ?? ''));
    $phone = trim((string) ($input['phone'] ?? ''));
    $address = trim((string) ($input['address'] ?? ''));
    $departmentId = filter_var($input['department_id'] ?? null, FILTER_VALIDATE_INT);

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dob);
    $validDate = $date !== false && $date->format('Y-m-d') === $dob;
    $validGender = in_array($gender, ['Male', 'Female', 'Other', 'Prefer not to say'], true);
    $validPhone = preg_match('/^\+?[0-9().\s-]{7,20}$/', $phone) === 1;

    if (
        strlen($studentName) < 2 || strlen($studentName) > 100
        || !$validDate || $date > new DateTimeImmutable('today')
        || !$validGender
        || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100
        || !$validPhone
        || strlen($address) > 1000
        || $departmentId === false
    ) {
        return null;
    }

    $department = $pdo->prepare('SELECT department_id FROM department WHERE department_id = ?');
    $department->execute([$departmentId]);
    if (!$department->fetch()) {
        return null;
    }

    return [
        $studentName,
        $dob,
        $gender,
        $departmentId,
        $email,
        $phone,
        $address,
    ];
}

function valid_notice_link(string $url): bool
{
    if ($url === '') {
        return true;
    }
    if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
        return !preg_match('/[\r\n]/', $url);
    }
    $parts = parse_url($url);
    if (!is_array($parts) || !in_array(strtolower((string) ($parts['scheme'] ?? '')), ['http', 'https'], true) || empty($parts['host']) || preg_match('/[\r\n]/', $url)) {
        return false;
    }
    $host = strtolower((string) $parts['host']);
    return $host !== 'scott.ac.in' && !str_ends_with($host, '.scott.ac.in');
}

function localize_scott_link(string $url): string
{
    $parts = parse_url($url);
    if (!is_array($parts)) {
        return $url;
    }
    $host = strtolower((string) ($parts['host'] ?? ''));
    if ($host !== 'scott.ac.in' && !str_ends_with($host, '.scott.ac.in')) {
        return $url;
    }

    $path = rtrim(strtolower((string) ($parts['path'] ?? '/')), '/') ?: '/';
    if ($path === '/principals-desk') {
        return template_route('leadership_page', ['desk' => 'principal']);
    }
    if ($path === '/chairmans-desk') {
        return template_route('leadership_page', ['desk' => 'chairman']);
    }
    if ($path === '/bursar-desk') {
        return template_route('administration_page', ['section' => 'bursar-desk']);
    }
    if (in_array($path, ['/administration', '/governing-board'], true)) {
        return template_route('administration_page', ['section' => 'governing-body']);
    }
    if ($path === '/contact') {
        return template_route('home_section', ['section' => 'contact']);
    }

    $pages = [
        '/' => 'about',
        '/history' => 'about',
        '/about' => 'about',
        '/about-us' => 'about',
        '/admissions' => 'admissions',
        '/programmes-offered' => 'programmes',
        '/departments' => 'departments',
        '/research' => 'research',
        '/student-calendar' => 'academic-calendar',
        '/campus-life' => 'campus-life',
        '/student-corner' => 'student-corner',
        '/gallery-iqac' => 'iqac',
        '/iqac' => 'iqac',
        '/examinations' => 'examinations',
        '/alumni-reports' => 'alumni',
        '/library' => 'library',
    ];
    foreach ($pages as $sourcePath => $slug) {
        if ($path === $sourcePath || str_starts_with($path, $sourcePath . '/')) {
            return template_route('college_info_page', ['page' => $slug]);
        }
    }
    if (str_starts_with($path, '/admissions-')) {
        return template_route('college_info_page', ['page' => 'admissions']);
    }
    return template_route('college_info_page', ['page' => 'about']);
}

if ($path === '/api/home-summary' && $method === 'GET') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, max-age=0');

    try {
        $collegeUpdates = db()->query(
            'SELECT update_id, title, category, details, link_url, published_at
             FROM college_updates
             ORDER BY published_at DESC, update_id DESC
             LIMIT 8'
        )->fetchAll();
        foreach ($collegeUpdates as &$update) {
            $update['link_url'] = localize_scott_link((string) ($update['link_url'] ?? ''));
        }
        unset($update);
        $departments = db()->query('SELECT department_id, department_name FROM department ORDER BY department_name')->fetchAll();
        echo json_encode([
            'updates' => $collegeUpdates,
            'departments' => $departments,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    } catch (Throwable $error) {
        http_response_code(503);
        error_log('Homepage summary error: ' . $error->getMessage());
        echo json_encode(['updates' => [], 'departments' => []]);
    }
    exit;
}

if ($path === '/' && $method === 'GET') {
    render_template(__DIR__ . '/templates/user/index.php', [
        'flashes' => app_flash(),
        'college_updates' => [],
        'departments' => [],
        'featured_alumni' => featured_alumni_profiles(),
        'campus_gallery_images' => campus_gallery_images(),
        'seo' => seo_context(
            'Scott Christian College (Autonomous) | Nagercoil',
            'Explore programmes, departments, admissions, campus life and college services at Scott Christian College (Autonomous), Nagercoil.'
        ),
    ]);
    exit;
}

if ($path === '/admission' && $method === 'POST') {
    require_csrf_token();
    if (APP_ENV === 'production') {
        http_response_code(404);
        exit;
    }

    try {
        $pdo = db();
        $validated = valid_admission_input($_POST, $pdo);
        if ($validated === null) {
            flash('Check the application fields and try again.', 'danger');
            redirect('/#admissions');
        }
        $stmt = $pdo->prepare(
            'INSERT INTO student_admission (student_name, dob, gender, department_id, email, phone, address, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([...$validated, 'PENDING']);
        flash('Local test application saved.', 'success');
    } catch (Throwable $error) {
        error_log('Student admission error: ' . $error->getMessage());
        flash('The application could not be saved. Please try again.', 'danger');
    }
    redirect('/#admissions');
}

if ($path === '/chat' && $method === 'POST') {
    $data = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($data)) {
        $data = $_POST;
    }
    if (!is_array($data) || empty($data['message'])) {
        $data['message'] = $_REQUEST['message'] ?? '';
    }
    $message = strtolower(trim((string) ($data['message'] ?? '')));

    if (str_contains($message, 'registration') || str_contains($message, 'register')) {
        $reply = 'To register, go to the Student Registration page and enter your personal, academic and contact details.';
    } elseif (str_contains($message, 'document')) {
        $reply = 'Required documents may include your HSC certificate, ID proof, passport-size photograph and transfer certificate.';
    } elseif (str_contains($message, 'department')) {
        $reply = 'Please check the Departments section to view the available courses and departments.';
    } elseif (str_contains($message, 'status') || str_contains($message, 'enrollment')) {
        $reply = 'You can check your enrollment status using your Student ID in the Enrollment Status section.';
    } elseif (str_contains($message, 'help')) {
        $reply = 'I can help you with Registration, Required Documents, Departments and Enrollment Status.';
    } elseif (preg_match('/\b(hello|hi|hey)\b/', $message)) {
        $reply = "Hello! Welcome to the Enrollment Assistant. How can I help you?";
    } elseif (str_contains($message, 'login')) {
        $reply = 'Use the Student Login link to sign in with your student ID and password.';
    } else {
        $reply = "Sorry, I didn't understand your question. You can ask about Registration, Documents, Departments or Enrollment Status.";
    }
    send_chat_reply($reply);
}

if ($path === '/student-login') {
    if ($method === 'GET') {
        if (student_logged_in()) {
            redirect('/student');
        }
        render_template(__DIR__ . '/templates/user/student-login.php', ['flashes' => app_flash()]);
        exit;
    }
    if ($method !== 'POST') {
        http_response_code(405);
        header('Allow: GET, POST');
        exit;
    }

    require_csrf_token();
    try {
        $username = trim($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $stmt = db()->prepare(
            "SELECT sd.student_id, sl.student_password_hash
             FROM student_login sl
             JOIN student_detail sd ON sd.student_id = sl.student_id
             WHERE sl.username = ? AND sl.is_active = 1 AND UPPER(sd.status) = 'CONTINUE'"
        );
        $stmt->execute([$username]);
        $student = $stmt->fetch();
        if (!$student || !password_verify($password, $student['student_password_hash'])) {
            flash('Student ID or password is incorrect.', 'danger');
            redirect('/student-login');
        }

        rotate_session_id();
        clear_other_role_sessions('student');
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_id'] = $student['student_id'];
        redirect(auth_redirect_target('student', '/student'));
    } catch (Throwable $error) {
        error_log('Student login error: ' . $error->getMessage());
        flash('Student login could not be completed.', 'danger');
        redirect('/student-login');
    }
}

if ($path === '/student' && $method === 'GET') {
    require_student();
    try {
        $stmt = db()->prepare(
            "SELECT sd.* FROM student_detail sd WHERE sd.student_id = ? AND UPPER(sd.status) = 'CONTINUE'"
        );
        $stmt->execute([$_SESSION['student_id']]);
        $student = $stmt->fetch();
        if (!$student) {
            unset($_SESSION['student_logged_in'], $_SESSION['student_id']);
            flash('The student record is no longer active.', 'danger');
            redirect('/student-login');
        }
        $student['dob_display'] = $student['dob'] ? date('d M Y', strtotime($student['dob'])) : '-';
        $student['joined_at_display'] = $student['joined_at'] ? date('d M Y', strtotime($student['joined_at'])) : '-';
        render_template(__DIR__ . '/templates/user/student.php', [
            'student' => $student,
            'flashes' => app_flash(),
        ]);
    } catch (Throwable $error) {
        error_log('Student profile error: ' . $error->getMessage());
        flash('Could not load the student profile.', 'danger');
        redirect('/student-login');
    }
    exit;
}

if ($path === '/student-logout' && $method === 'POST') {
    require_csrf_token();
    unset($_SESSION['student_logged_in'], $_SESSION['student_id']);
    unset($_SESSION['auth_return_to']['student']);
    rotate_session_id();
    flash('You have signed out.', 'info');
    redirect('/student-login');
}

if ($path === '/admin-login') {
    if ($method === 'POST') {
        require_csrf_token();
    try {
        $username = trim($_POST['admin_username'] ?? '');
        $password = (string) ($_POST['admin_password'] ?? '');

        $stmt = db()->prepare(
            'SELECT admin_username, admin_password
            FROM admin
            WHERE admin_username = ?'
        );

    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    $authenticated = false;

    if ($admin) {
        $storedPassword = (string) $admin['admin_password'];

        // Support existing hashed passwords.
        if (password_verify($password, $storedPassword)) {
            $authenticated = true;
        }
        // Support legacy plaintext passwords and upgrade them.
        elseif (hash_equals($storedPassword, $password)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);

            $update = db()->prepare(
                'UPDATE admin
                 SET admin_password = ?
                 WHERE admin_username = ?'
            );

            $update->execute([$newHash, $username]);
            $authenticated = true;
        }
    }

    if ($authenticated) {
        rotate_session_id();
        clear_other_role_sessions('admin');

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin['admin_username'];

        redirect(auth_redirect_target('admin', '/admin'));
    }

        flash('Administrator username or password is incorrect.', 'danger');
        redirect('/admin-login');

    } catch (Throwable $error) {
        error_log('Admin login error: ' . $error->getMessage());

        flash('Administrator sign-in could not be completed. Please try again.', '  danger');
        redirect('/admin-login');
    }

    }
    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET, POST');
        exit;
    }
    if (admin_logged_in()) {
        redirect('/admin');
    }
    render_template(__DIR__ . '/templates/Admin/admin-login.php', ['flashes' => app_flash()]);
    exit;
}

if ($path === '/staff-login') {
    if ($method === 'GET') {
        if (!empty($_SESSION['staff_logged_in'])) {
            redirect('/staff');
        }
        render_template(__DIR__ . '/templates/user/staff-login.php', ['flashes' => app_flash()]);
        exit;
    }
    if ($method === 'POST') {
        require_csrf_token();
        try {
            ensure_staff_accounts_table();
            $username = trim($_POST['staff_username'] ?? '');
            $password = (string) ($_POST['staff_password'] ?? '');
            $stmt = db()->prepare(
                'SELECT staff_name, password_hash FROM staff_account WHERE username = ? AND is_active = 1'
            );
            $stmt->execute([$username]);
            $staff = $stmt->fetch();
            if ($staff && password_verify($password, $staff['password_hash'])) {
                rotate_session_id();
                clear_other_role_sessions('staff');
                $_SESSION['staff_logged_in'] = true;
                $_SESSION['staff_name'] = $staff['staff_name'] ?: $username;
                redirect(auth_redirect_target('staff', '/staff'));
            }
            flash('Invalid staff username or password.', 'danger');
        } catch (Throwable $error) {
            error_log('Staff login error: ' . $error->getMessage());
            flash('Staff login could not be completed.', 'danger');
        }
    }
    if ($method !== 'POST') {
        http_response_code(405);
        header('Allow: GET, POST');
        exit;
    }
    redirect('/staff-login');
}

if ($path === '/staff' && $method === 'GET') {
    require_staff();
    render_template(__DIR__ . '/templates/user/staff.php', [
        'staff_name' => $_SESSION['staff_name'] ?? 'Staff',
        'flashes' => app_flash(),
    ]);
    exit;
}

if ($path === '/staff-logout' && $method === 'POST') {
    require_csrf_token();
    unset($_SESSION['staff_logged_in'], $_SESSION['staff_name']);
    unset($_SESSION['auth_return_to']['staff']);
    rotate_session_id();
    flash('You have signed out.', 'info');
    redirect('/staff-login');
}

if ($path === '/leadership' && $method === 'GET') {
    $desk = trim($_GET['desk'] ?? 'principal');
    $desks = leadership_desks();
    if (!array_key_exists($desk, $desks)) {
        $desk = 'principal';
    }
    render_template(__DIR__ . '/templates/user/leadership.php', [
        'selected_desk' => $desk,
        'desk' => $desks[$desk],
        'seo' => seo_context(
            $desks[$desk]['title'] . ' | Scott Christian College',
            $desks[$desk]['subtitle'] . '. Read the leadership message and institutional priorities of Scott Christian College (Autonomous), Nagercoil.',
            '/leadership?desk=' . rawurlencode($desk)
        ),
    ]);
    exit;
}

if ($path === '/administration' && $method === 'GET') {
    $section = trim($_GET['section'] ?? 'governing-body');
    $pages = administration_pages();
    if (!array_key_exists($section, $pages)) {
        $section = 'governing-body';
    }
    render_template(__DIR__ . '/templates/user/administration.php', [
        'selected_section' => $section,
        'page' => $pages[$section],
        'administration_pages' => $pages,
        'seo' => seo_context(
            $pages[$section]['title'] . ' | Scott Christian College',
            $pages[$section]['summary'],
            '/administration?section=' . rawurlencode($section)
        ),
    ]);
    exit;
}

if ($path === '/read-more' && $method === 'GET') {
    $topic = trim($_GET['topic'] ?? 'college');
    $topicPages = [
        'research' => 'research',
        'calendar' => 'academic-calendar',
        'examinations' => 'examinations',
        'about' => 'about',
        'college' => 'about',
    ];
    redirect(template_route('college_info_page', ['page' => $topicPages[$topic] ?? 'about']));
}

if (preg_match('#^/college/([a-z0-9-]+)$#', $path, $match) && $method === 'GET') {
    $pages = college_info_pages();
    $slug = $match[1];
    if (!array_key_exists($slug, $pages)) {
        http_response_code(404);
        render_template(__DIR__ . '/templates/user/not-found.php', [
            'seo' => seo_context('Page Not Found | Scott Christian College', 'The requested page could not be found on the Scott Christian College website.', '/404', false),
        ]);
        exit;
    }
    if ($slug === 'about') {
        redirect(template_route('home_section', ['section' => 'about']));
    }

    $page = $pages[$slug];
    if (!empty($page['action_page'])) {
        $page['action_url'] = template_route('college_info_page', ['page' => $page['action_page']]);
    } elseif (!empty($page['action_route'])) {
        $page['action_url'] = template_route($page['action_route']);
    } elseif (!empty($page['action_section'])) {
        $page['action_url'] = template_route('home_section', ['section' => $page['action_section']]);
    }
    if (!empty($page['secondary_page'])) {
        $page['secondary_url'] = template_route('college_info_page', ['page' => $page['secondary_page']]);
    }
    render_template(__DIR__ . '/templates/user/college-info.php', [
        'page' => $page,
        'flashes' => app_flash(),
        'seo' => seo_context(
            $page['title'] . ' | Scott Christian College',
            $page['intro'] ?? ($page['summary'] ?? $page['title'] . ' at Scott Christian College (Autonomous), Nagercoil.')
        ),
    ]);
    exit;
}

if ($path === '/account/setup') {
    header('Cache-Control: no-store, private');
    header('Referrer-Policy: no-referrer');
    $token = trim((string) ($_GET['token'] ?? $_POST['token'] ?? ''));
    if ($method === 'GET') {
        $validSetup = false;
        if (preg_match('/^[a-f0-9]{64}$/', $token)) {
            try {
                ensure_student_setup_tokens_table();
                $stmt = db()->prepare(
                    'SELECT token_id FROM student_setup_token WHERE token_hash = ? AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP'
                );
                $stmt->execute([hash('sha256', $token)]);
                $validSetup = (bool) $stmt->fetch();
            } catch (Throwable $error) {
                error_log('Student setup link lookup error: ' . $error->getMessage());
            }
        }
        render_template(__DIR__ . '/templates/user/account-setup.php', [
            'token' => $validSetup ? $token : '',
            'setup_valid' => $validSetup,
            'flashes' => app_flash(),
        ]);
        exit;
    }

    if ($method !== 'POST') {
        http_response_code(405);
        header('Allow: GET, POST');
        exit;
    }
    require_csrf_token();

    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');
    if (!preg_match('/^[a-f0-9]{64}$/', $token) || strlen($password) < 12 || $password !== $passwordConfirm) {
        flash('Use a valid setup link and enter matching passwords with at least 12 characters.', 'danger');
        redirect('/account/setup?token=' . rawurlencode($token));
    }

    try {
        ensure_student_setup_tokens_table();
        $pdo = db();
        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            'SELECT token_id, student_id FROM student_setup_token WHERE token_hash = ? AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP FOR UPDATE'
        );
        $stmt->execute([hash('sha256', $token)]);
        $setup = $stmt->fetch();
        if (!$setup) {
            $pdo->rollBack();
            flash('This setup link is invalid, expired, or already used.', 'danger');
            redirect('/student-login');
        }

        $updateLogin = $pdo->prepare(
            'UPDATE student_login SET student_password_hash = ?, is_active = 1 WHERE student_id = ?'
        );
        $updateLogin->execute([password_hash($password, PASSWORD_DEFAULT), $setup['student_id']]);
        if ($updateLogin->rowCount() !== 1) {
            throw new RuntimeException('Student login row could not be updated');
        }
        $consume = $pdo->prepare('UPDATE student_setup_token SET used_at = CURRENT_TIMESTAMP WHERE token_id = ? AND used_at IS NULL');
        $consume->execute([$setup['token_id']]);
        if ($consume->rowCount() !== 1) {
            throw new RuntimeException('Student setup token could not be consumed');
        }
        $pdo->commit();
        flash('Password set. You can now sign in to the student portal.', 'success');
    } catch (Throwable $error) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Student credential setup error: ' . $error->getMessage());
        flash('The password could not be set. Request a new setup link from the college office.', 'danger');
    }
    redirect('/student-login');
}

if ($path === '/admin' && $method === 'GET') {
    require_admin();
    $section = $_GET['section'] ?? 'application';
    if (!in_array($section, [
        'application',
        'student_admission',
        'all_student',
        'college_updates',
        'principal_information',
        'staff_management',
        'department_management',
        'academic_management',
        'reports',
        'fees_management',
        'settings',
    ], true)) {
        $section = 'application';
    }

    $pdo = db();
    $totalApplicant = (int) $pdo->query('SELECT COUNT(*) AS total FROM student_admission')->fetch()['total'];
    $pendingApplicant = (int) $pdo->query("SELECT COUNT(*) AS total FROM student_admission WHERE status = 'PENDING'")->fetch()['total'];
    $acceptedApplicant = (int) $pdo->query("SELECT COUNT(*) AS total FROM student_admission WHERE status = 'ACCEPTED'")->fetch()['total'];
    $rejectedApplicant = (int) $pdo->query("SELECT COUNT(*) AS total FROM student_admission WHERE status = 'REJECTED'")->fetch()['total'];

    $search = trim($_GET['search'] ?? '');
    $department = trim($_GET['department'] ?? '');
    $status = trim($_GET['status'] ?? '');
    $selectedDate = trim($_GET['date'] ?? '');
    $applicationSql = 'SELECT sa.application_id, sa.student_name, sa.email, d.department_name, sa.status FROM student_admission sa JOIN department d ON sa.department_id = d.department_id WHERE 1=1';
    $applicationParams = [];
    if ($search !== '') {
        $applicationSql .= ' AND (CAST(sa.application_id AS CHAR) LIKE ? OR sa.student_name LIKE ? OR sa.email LIKE ?)';
        $like = '%' . $search . '%';
        array_push($applicationParams, $like, $like, $like);
    }
    if ($department !== '') {
        $applicationSql .= ' AND sa.department_id = ?';
        $applicationParams[] = $department;
    }
    if ($status !== '') {
        $applicationSql .= ' AND sa.status = ?';
        $applicationParams[] = $status;
    }
    if ($selectedDate !== '') {
        $applicationSql .= ' AND DATE(sa.submitted_at) = ?';
        $applicationParams[] = $selectedDate;
    }
    $applicationSql .= ' ORDER BY sa.application_id DESC';
    $stmt = $pdo->prepare($applicationSql);
    $stmt->execute($applicationParams);
    $applications = $stmt->fetchAll();

    $departments = $pdo->query('SELECT * FROM department ORDER BY department_name')->fetchAll();

    $studentSearch = trim($_GET['student_search'] ?? '');
    $studentDepartment = trim($_GET['student_department'] ?? '');
    $studentStatus = strtoupper(trim($_GET['student_status'] ?? ''));
    $studentJoinedDate = trim($_GET['student_joined_date'] ?? '');
    $studentSql = "SELECT sd.student_id, sd.application_id AS app_id, sd.student_name, sd.dob, sd.class_no, sd.email, sd.phone, sd.address, sd.department_id, sd.department_name, CASE WHEN UPPER(sd.status) IN ('NEW', 'ACCEPTED') THEN 'CONTINUE' ELSE UPPER(sd.status) END AS status, DATE_FORMAT(sd.joined_at, '%d-%m-%Y') AS joined_at FROM student_detail sd WHERE 1=1";
    $studentParams = [];
    if ($studentSearch !== '') {
        $studentSql .= ' AND (sd.student_id LIKE ? OR CAST(sd.application_id AS CHAR) LIKE ? OR sd.student_name LIKE ?)';
        $like = '%' . $studentSearch . '%';
        array_push($studentParams, $like, $like, $like);
    }
    if ($studentDepartment !== '') {
        $studentSql .= ' AND sd.department_id = ?';
        $studentParams[] = $studentDepartment;
    }
    if ($studentStatus !== '') {
        $studentSql .= " AND CASE WHEN UPPER(sd.status) IN ('NEW', 'ACCEPTED') THEN 'CONTINUE' ELSE UPPER(sd.status) END = ?";
        $studentParams[] = $studentStatus;
    }
    if ($studentJoinedDate !== '') {
        $studentSql .= ' AND DATE(sd.joined_at) = ?';
        $studentParams[] = $studentJoinedDate;
    }
    $studentSql .= ' ORDER BY sd.joined_at DESC, sd.student_id DESC';
    $stmt = $pdo->prepare($studentSql);
    $stmt->execute($studentParams);
    $studentRecords = $stmt->fetchAll();
    $studentDepartments = $pdo->query('SELECT DISTINCT department_id, department_name FROM student_detail WHERE department_name IS NOT NULL ORDER BY department_name')->fetchAll();

    ensure_college_updates_table();
    $collegeUpdates = $pdo->query(
        'SELECT update_id, title, category, details, link_url, published_at
         FROM college_updates
         ORDER BY published_at DESC, update_id DESC'
    )->fetchAll();
    foreach ($collegeUpdates as &$update) {
        $update['link_url'] = localize_scott_link((string) ($update['link_url'] ?? ''));
    }
    unset($update);

    ensure_staff_accounts_table();
    $staffAccounts = $pdo->query(
        'SELECT staff_id, username, staff_name, is_active
         FROM staff_account
         ORDER BY is_active DESC, staff_name, username'
    )->fetchAll();

    ensure_principal_information_table();
    $principalInformation = $pdo->query(
        'SELECT principal_name, designation, profile, information
         FROM principal_information
         ORDER BY principal_id DESC
         LIMIT 1'
    )->fetch();
    if (!$principalInformation) {
        $principalInformation = [
            'principal_name' => 'Dr. J. G. Duresh',
            'designation' => 'Principal-in-Charge',
            'profile' => 'Academic leader committed to quality education, research and holistic student development.',
            'information' => 'Update the principal profile and public information from this page.',
        ];
    }

    $departmentStats = $pdo->query(
        "SELECT d.department_id, d.department_name,
                COUNT(sd.student_id) AS student_count
         FROM department d
         LEFT JOIN student_detail sd ON sd.department_id = d.department_id
         GROUP BY d.department_id, d.department_name
         ORDER BY d.department_name"
    )->fetchAll();
    $totalStudentCount = (int) $pdo->query('SELECT COUNT(*) AS total FROM student_detail')->fetch()['total'];
    $totalDepartmentCount = (int) $pdo->query('SELECT COUNT(*) AS total FROM department')->fetch()['total'];
    $totalUpdateCount = count($collegeUpdates);

    render_template(__DIR__ . '/templates/Admin/admin.php', [
        'section' => $section,
        'total_applicant' => $totalApplicant,
        'total_pending' => $pendingApplicant,
        'total_accepted' => $acceptedApplicant,
        'total_rejected' => $rejectedApplicant,
        'applications' => $applications,
        'departments' => $departments,
        'search' => $search,
        'selected_department' => $department,
        'selected_status' => $status,
        'selected_date' => $selectedDate,
        'student_records' => $studentRecords,
        'student_departments' => $studentDepartments,
        'student_search' => $studentSearch,
        'selected_student_department' => $studentDepartment,
        'selected_student_status' => $studentStatus,
        'selected_student_joined_date' => $studentJoinedDate,
        'college_updates' => $collegeUpdates,
        'staff_accounts' => $staffAccounts,
        'principal_information' => $principalInformation,
        'department_stats' => $departmentStats,
        'total_student' => $totalStudentCount,
        'total_department' => $totalDepartmentCount,
        'total_update' => $totalUpdateCount,
        'admin_username' => $_SESSION['admin_username'] ?? '',
        'flashes' => app_flash(),
    ]);
    exit;
}

if ($path === '/student_admission' && $method === 'POST') {
    require_admin();
    require_csrf_token();
    if (APP_ENV === 'production') {
        http_response_code(404);
        exit;
    }
    try {
        $pdo = db();
        $validated = valid_admission_input($_POST, $pdo);
        if ($validated === null) {
            throw new InvalidArgumentException('Admission form data failed validation');
        }
        $stmt = $pdo->prepare(
            'INSERT INTO student_admission (student_name, dob, gender, department_id, email, phone, address, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([...$validated, 'PENDING']);
        flash('Local test application added.', 'success');
    } catch (Throwable $error) {
        error_log('Admin student admission error: ' . $error->getMessage());
        flash('The application could not be added. Check the fields and try again.', 'danger');
    }
    redirect('/admin?section=student_admission');
}

if (preg_match('#^/admin/applications/(\\d+)/(accept|reject)$#', $path, $matches) && $method === 'POST') {
    require_admin();
    require_csrf_token();
    if (APP_ENV === 'production') {
        http_response_code(404);
        exit;
    }
    $applicationId = (int) $matches[1];
    $newStatus = $matches[2] === 'accept' ? 'ACCEPTED' : 'REJECTED';
    $pdo = db();
    $ownsStudentIdLock = false;
    try {
        ensure_student_setup_tokens_table();
        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            "SELECT sa.application_id, sa.student_name, sa.dob, sa.gender, sa.department_id, sa.email, sa.phone, sa.address, d.department_name FROM student_admission sa JOIN department d ON d.department_id = sa.department_id WHERE sa.application_id = ? AND sa.status = 'PENDING' FOR UPDATE"
        );
        $stmt->execute([$applicationId]);
        $application = $stmt->fetch();
        if (!$application) {
            $pdo->rollBack();
            flash('This application is no longer pending and cannot be updated.', 'warning');
            redirect('/admin?section=application');
        }

        if ($newStatus === 'REJECTED') {
            $update = $pdo->prepare("UPDATE student_admission SET status = 'REJECTED' WHERE application_id = ? AND status = 'PENDING'");
            $update->execute([$applicationId]);
            $pdo->commit();
            flash('Application rejected.', 'success');
            redirect('/admin?section=application');
        }

        $lock = $pdo->query("SELECT GET_LOCK('student_detail_id_generation', 10)")->fetchColumn();
        if ((int) $lock !== 1) {
            throw new RuntimeException('Student ID generation lock could not be acquired');
        }
        $ownsStudentIdLock = true;
        $latest = $pdo->query("SELECT student_id FROM student_detail WHERE student_id REGEXP '^scc[0-9]+$' ORDER BY CAST(SUBSTRING(student_id, 4) AS UNSIGNED) DESC LIMIT 1")->fetch();
        $nextNumber = $latest ? ((int) substr($latest['student_id'], 3)) + 1 : 1;
        $studentId = 'scc' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

        $exists = $pdo->prepare('SELECT student_id FROM student_detail WHERE application_id = ?');
        $exists->execute([$applicationId]);
        if ($exists->fetch()) {
            throw new RuntimeException('A student record already exists for this application');
        }

        $update = $pdo->prepare("UPDATE student_admission SET status = 'ACCEPTED' WHERE application_id = ? AND status = 'PENDING'");
        $update->execute([$applicationId]);
        if ($update->rowCount() !== 1) {
            throw new RuntimeException('Application status could not be updated');
        }

        $insert = $pdo->prepare(
            "INSERT INTO student_detail (student_id, application_id, student_name, dob, gender, department_id, email, phone, address, status, joined_at, department_name, class_no) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'CONTINUE', CURRENT_TIMESTAMP, ?, 1)"
        );
        $insert->execute([
            $studentId,
            $application['application_id'],
            $application['student_name'],
            $application['dob'],
            $application['gender'],
            $application['department_id'],
            $application['email'],
            $application['phone'],
            $application['address'],
            $application['department_name'],
        ]);

        $login = $pdo->prepare(
            'INSERT INTO student_login (student_id, username, student_password_hash, is_active) VALUES (?, ?, ?, FALSE)'
        );
        $login->execute([$studentId, $studentId, password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT)]);
        $setupLink = issue_student_setup_link($pdo, $studentId);
        $pdo->commit();
        $pdo->query("SELECT RELEASE_LOCK('student_detail_id_generation')")->fetchColumn();
        $ownsStudentIdLock = false;
        flash("Application accepted. Student ID: {$studentId}.", 'success', ['setup_link' => $setupLink]);
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($ownsStudentIdLock) {
            try {
                $pdo->query("SELECT RELEASE_LOCK('student_detail_id_generation')")->fetchColumn();
            } catch (Throwable $lockError) {
                error_log('Student ID lock release error: ' . $lockError->getMessage());
            }
        }
        error_log('Application status error: ' . $error->getMessage());
        flash('Could not update the application. Please try again.', 'danger');
    }
    redirect('/admin?section=application');
}

if (preg_match('#^/admin/students/([^/]+)/edit$#', $path, $matches) && $method === 'GET') {
    require_admin();
    $studentId = urldecode($matches[1]);
    $stmt = db()->prepare(
        'SELECT sd.student_id, sd.application_id, sd.student_name, sd.dob, sd.gender, sd.class_no, sd.department_id, sd.department_name, sd.email, sd.phone, sd.address, sd.status FROM student_detail sd WHERE sd.student_id = ?'
    );
    $stmt->execute([$studentId]);
    $student = $stmt->fetch();
    if (!$student) {
        flash('Student record not found.', 'warning');
        redirect('/admin?section=all_student');
    }
    if (strtoupper((string) $student['status']) === 'DISCONTINUE') {
        flash('Discontinued student records cannot be edited.', 'warning');
        redirect('/admin?section=all_student');
    }
    render_template(__DIR__ . '/templates/Admin/admin_page.php', ['student' => $student, 'flashes' => app_flash()]);
    exit;
}

if (preg_match('#^/admin/students/([^/]+)/setup-link$#', $path, $matches) && $method === 'POST') {
    require_admin();
    require_csrf_token();
    $studentId = urldecode($matches[1]);
    try {
        ensure_student_setup_tokens_table();
        $pdo = db();
        $stmt = $pdo->prepare('SELECT student_id FROM student_login WHERE student_id = ?');
        $stmt->execute([$studentId]);
        if (!$stmt->fetch()) {
            flash('Student login was not found.', 'warning');
        } else {
            $pdo->beginTransaction();
            $setupLink = issue_student_setup_link($pdo, $studentId);
            $pdo->commit();
            flash('One-time student setup link created. It expires in 24 hours and can be used once.', 'success', ['setup_link' => $setupLink]);
        }
    } catch (Throwable $error) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Student setup-link creation error: ' . $error->getMessage());
        flash('Could not create a setup link for this student.', 'danger');
    }
    redirect('/admin?section=all_student');
}

if (preg_match('#^/admin/students/([^/]+)/update$#', $path, $matches) && $method === 'POST') {
    require_admin();
    require_csrf_token();
    $studentId = urldecode($matches[1]);
    $pdo = db();
    try {
        $studentName = trim((string) ($_POST['student_name'] ?? ''));
        $dob = trim((string) ($_POST['dob'] ?? ''));
        $gender = trim((string) ($_POST['gender'] ?? ''));
        $classNo = filter_var($_POST['class_no'] ?? null, FILTER_VALIDATE_INT);
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dob);
        if (
            strlen($studentName) < 2 || strlen($studentName) > 100
            || $date === false || $date->format('Y-m-d') !== $dob || $date > new DateTimeImmutable('today')
            || !in_array($gender, ['Male', 'Female', 'Other', 'Prefer not to say'], true)
            || $classNo === false || $classNo < 1
            || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100
            || preg_match('/^\+?[0-9().\s-]{7,20}$/', $phone) !== 1
            || strlen($address) > 1000
        ) {
            throw new InvalidArgumentException('Student form data failed validation');
        }

        $departmentId = $_POST['department_id'] ?? null;
        $stmt = $pdo->prepare('SELECT department_name FROM department WHERE department_id = ?');
        $stmt->execute([$departmentId]);
        $department = $stmt->fetch();
        if (!$department) {
            throw new RuntimeException('Selected department does not exist');
        }
        $exists = $pdo->prepare('SELECT student_id FROM student_detail WHERE student_id = ?');
        $exists->execute([$studentId]);
        if (!$exists->fetch()) {
            throw new RuntimeException('Student record was not found');
        }
        $update = $pdo->prepare(
            'UPDATE student_detail SET student_name = ?, dob = ?, gender = ?, class_no = ?, department_id = ?, department_name = ?, email = ?, phone = ?, address = ? WHERE student_id = ?'
        );
        $update->execute([
            $studentName,
            $dob,
            $gender,
            $classNo,
            $departmentId,
            $department['department_name'],
            $email,
            $phone,
            $address,
            $studentId,
        ]);
        flash('Student record updated successfully.', 'success');
    } catch (Throwable $error) {
        error_log('Student update error: ' . $error->getMessage());
        flash('Could not update the student record.', 'danger');
    }
    redirect('/admin?section=all_student');
}

if (preg_match('#^/admin/students/([^/]+)/discontinue$#', $path, $matches) && $method === 'POST') {
    require_admin();
    require_csrf_token();
    $studentId = urldecode($matches[1]);
    $pdo = db();
    try {
        $pdo->beginTransaction();
        $update = $pdo->prepare("UPDATE student_detail SET status = 'DISCONTINUE' WHERE student_id = ?");
        $update->execute([$studentId]);
        if ($update->rowCount() !== 1) {
            throw new RuntimeException('Student record was not found');
        }
        $delete = $pdo->prepare('DELETE FROM student_login WHERE student_id = ?');
        $delete->execute([$studentId]);
        $pdo->commit();
        flash('Student has been discontinued.', 'success');
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Student discontinue error: ' . $error->getMessage());
        flash('Could not discontinue the student.', 'danger');
    }
    redirect('/admin?section=all_student');
}

if ($path === '/admin/college-updates' && $method === 'POST') {
    require_admin();
    require_csrf_token();
    try {
        ensure_college_updates_table();
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? 'News');
        $details = trim($_POST['details'] ?? '');
        $linkUrl = trim($_POST['link_url'] ?? '');
        if ($title === '' || strlen($title) > 180 || strlen($category) > 60 || strlen($details) > 10000 || strlen($linkUrl) > 255 || !valid_notice_link($linkUrl)) {
            throw new InvalidArgumentException('College update form data failed validation');
        }
        $stmt = db()->prepare(
            'INSERT INTO college_updates (title, category, details, link_url, published_at)
             VALUES (?, ?, ?, ?, NOW())'
        );
        $stmt->execute([$title, $category, $details, $linkUrl]);
        flash('College update published successfully.', 'success');
    } catch (Throwable $error) {
        error_log('College update publish error: ' . $error->getMessage());
        flash('Could not publish the college update.', 'danger');
    }
    redirect('/admin?section=college_updates');
}

if (preg_match('#^/admin/college-updates/(\\d+)/delete$#', $path, $matches) && $method === 'POST') {
    require_admin();
    require_csrf_token();
    try {
        ensure_college_updates_table();
        $stmt = db()->prepare('DELETE FROM college_updates WHERE update_id = ?');
        $stmt->execute([(int) $matches[1]]);
        flash('College update removed.', 'success');
    } catch (Throwable $error) {
        error_log('College update delete error: ' . $error->getMessage());
        flash('Could not remove the college update.', 'danger');
    }
    redirect('/admin?section=college_updates');
}

if ($path === '/admin/principal-information' && $method === 'POST') {
    require_admin();
    require_csrf_token();
    try {
        ensure_principal_information_table();
        $name = trim((string) ($_POST['principal_name'] ?? ''));
        $designation = trim((string) ($_POST['designation'] ?? ''));
        $profile = trim((string) ($_POST['profile'] ?? ''));
        $information = trim((string) ($_POST['information'] ?? ''));
        if ($name === '' || strlen($name) > 150 || strlen($designation) > 150 || strlen($profile) > 10000 || strlen($information) > 10000) {
            throw new InvalidArgumentException('Principal information fields failed validation');
        }
        db()->exec('DELETE FROM principal_information');
        $stmt = db()->prepare(
            'INSERT INTO principal_information (principal_name, designation, profile, information)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$name, $designation, $profile, $information]);
        flash('Principal information updated successfully.', 'success');
    } catch (Throwable $error) {
        error_log('Principal information update error: ' . $error->getMessage());
        flash('Could not update the principal information.', 'danger');
    }
    redirect('/admin?section=principal_information');
}

if ($path === '/admin/departments' && $method === 'POST') {
    require_admin();
    require_csrf_token();
    try {
        $name = trim((string) ($_POST['department_name'] ?? ''));
        if ($name === '' || strlen($name) > 100) {
            throw new InvalidArgumentException('Department name failed validation');
        }
        $pdo = db();
        $exists = $pdo->prepare('SELECT department_id FROM department WHERE LOWER(department_name) = LOWER(?)');
        $exists->execute([$name]);
        if ($exists->fetch()) {
            throw new RuntimeException('Department already exists');
        }
        $nextId = (int) $pdo->query('SELECT COALESCE(MAX(department_id), 0) + 1 FROM department')->fetchColumn();
        $stmt = $pdo->prepare('INSERT INTO department (department_id, department_name) VALUES (?, ?)');
        $stmt->execute([$nextId, $name]);
        flash('Department added successfully.', 'success');
    } catch (Throwable $error) {
        error_log('Department create error: ' . $error->getMessage());
        flash('Could not add the department.', 'danger');
    }
    redirect('/admin?section=department_management');
}

if (preg_match('#^/admin/departments/(\\d+)/update$#', $path, $matches) && $method === 'POST') {
    require_admin();
    require_csrf_token();
    try {
        $name = trim((string) ($_POST['department_name'] ?? ''));
        if ($name === '' || strlen($name) > 100) {
            throw new InvalidArgumentException('Department name failed validation');
        }
        $stmt = db()->prepare('UPDATE department SET department_name = ? WHERE department_id = ?');
        $stmt->execute([$name, (int) $matches[1]]);
        flash('Department updated successfully.', 'success');
    } catch (Throwable $error) {
        error_log('Department update error: ' . $error->getMessage());
        flash('Could not update the department.', 'danger');
    }
    redirect('/admin?section=department_management');
}

if ($path === '/admin/staff-account' && $method === 'POST') {
    require_admin();
    require_csrf_token();
    try {
        ensure_staff_accounts_table();
        $username = trim($_POST['staff_username'] ?? '');
        $password = (string) ($_POST['staff_password'] ?? '');
        $staffName = trim($_POST['staff_name'] ?? '');
        if ($username === '' || strlen($username) > 100 || strlen($password) < 12 || strlen($staffName) > 150) {
            throw new InvalidArgumentException('Staff account fields failed validation');
        }
        $stmt = db()->prepare(
            'INSERT INTO staff_account (username, password_hash, staff_name, is_active)
             VALUES (?, ?, ?, 1)'
        );
        $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $staffName]);
        flash('Staff account created successfully.', 'success');
    } catch (Throwable $error) {
        error_log('Staff account creation error: ' . $error->getMessage());
        flash('Could not create the staff account.', 'danger');
    }
    redirect('/admin?section=staff_management');
}

if (preg_match('#^/admin/staff/(\\d+)/update$#', $path, $matches) && $method === 'POST') {
    require_admin();
    require_csrf_token();
    try {
        $name = trim((string) ($_POST['staff_name'] ?? ''));
        $username = trim((string) ($_POST['staff_username'] ?? ''));
        if ($name === '' || $username === '' || strlen($name) > 150 || strlen($username) > 100) {
            throw new InvalidArgumentException('Staff account fields failed validation');
        }
        $stmt = db()->prepare('UPDATE staff_account SET staff_name = ?, username = ? WHERE staff_id = ?');
        $stmt->execute([$name, $username, (int) $matches[1]]);
        flash('Staff account updated successfully.', 'success');
    } catch (Throwable $error) {
        error_log('Staff account update error: ' . $error->getMessage());
        flash('Could not update the staff account.', 'danger');
    }
    redirect('/admin?section=staff_management');
}

if (preg_match('#^/admin/staff/(\\d+)/reset-password$#', $path, $matches) && $method === 'POST') {
    require_admin();
    require_csrf_token();
    try {
        $password = (string) ($_POST['staff_password'] ?? '');
        if (strlen($password) < 12) {
            throw new InvalidArgumentException('Staff password failed validation');
        }
        $stmt = db()->prepare('UPDATE staff_account SET password_hash = ? WHERE staff_id = ?');
        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), (int) $matches[1]]);
        flash('Staff password reset successfully.', 'success');
    } catch (Throwable $error) {
        error_log('Staff password reset error: ' . $error->getMessage());
        flash('Could not reset the staff password.', 'danger');
    }
    redirect('/admin?section=staff_management');
}

if (preg_match('#^/admin/staff/(\\d+)/(activate|deactivate)$#', $path, $matches) && $method === 'POST') {
    require_admin();
    require_csrf_token();
    try {
        $isActive = $matches[2] === 'activate' ? 1 : 0;
        $stmt = db()->prepare('UPDATE staff_account SET is_active = ? WHERE staff_id = ?');
        $stmt->execute([$isActive, (int) $matches[1]]);
        flash($isActive ? 'Staff account activated.' : 'Staff account deactivated.', 'success');
    } catch (Throwable $error) {
        error_log('Staff account status error: ' . $error->getMessage());
        flash('Could not update the staff account status.', 'danger');
    }
    redirect('/admin?section=staff_management');
}

if (in_array($path, ['/admin-logout', '/admin_logout'], true) && $method === 'POST') {
    require_csrf_token();
    unset($_SESSION['admin_logged_in'], $_SESSION['admin_username']);
    unset($_SESSION['auth_return_to']['admin']);
    rotate_session_id();
    flash('You have signed out.', 'info');
    redirect('/admin-login');
}

if (in_array($path, ['/student-logout', '/staff-logout', '/admin-logout', '/admin_logout'], true)) {
    http_response_code(405);
    header('Allow: POST');
    exit;
}

http_response_code(404);
render_template(__DIR__ . '/templates/user/not-found.php', [
    'seo' => seo_context('Page Not Found | Scott Christian College', 'The requested page could not be found on the Scott Christian College website.', '/404', false),
]);
