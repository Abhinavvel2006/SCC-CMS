<?php

require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/template.php';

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

function brevo_send_student_mail(string $name, string $email, string $studentId, string $password): bool
{
    if (BREVO_API_KEY === '' || BREVO_SENDER_EMAIL === '') {
        return false;
    }

    $payload = [
        'sender' => ['name' => 'Student Enrollment System', 'email' => BREVO_SENDER_EMAIL],
        'to' => [['email' => $email, 'name' => $name]],
        'subject' => 'Student Enrollment Accepted',
        'textContent' => "Hi {$name},\n\nYour admission application has been accepted.\n\nYou can now log in to the Student Login Portal.\n\nStudent ID : {$studentId}\nPassword   : {$password}\n\nThank you.\n\nStudent Enrollment System",
    ];

    $curl = curl_init('https://api.brevo.com/v3/smtp/email');
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['accept: application/json', 'api-key: ' . BREVO_API_KEY, 'content-type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
    ]);
    curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    return $status === 201;
}

if ($path === '/' && $method === 'GET') {
    try {
        ensure_college_updates_table();
        $collegeUpdates = db()->query(
            'SELECT update_id, title, category, details, link_url, published_at
             FROM college_updates
             ORDER BY published_at DESC, update_id DESC
             LIMIT 8'
        )->fetchAll();
    } catch (Throwable $error) {
        error_log('College updates error: ' . $error->getMessage());
        $collegeUpdates = [];
    }
    render_template(__DIR__ . '/templates/user/index.php', [
        'flashes' => app_flash(),
        'college_updates' => $collegeUpdates,
    ]);
    exit;
}

if ($path === '/admission' && $method === 'POST') {
    try {
        $pdo = db();
        $stmt = $pdo->prepare(
            'INSERT INTO student_admission (student_name, dob, gender, department_id, email, phone, address, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            trim($_POST['student_name'] ?? ''),
            $_POST['dob'] ?? null,
            $_POST['gender'] ?? '',
            $_POST['department_id'] ?? null,
            trim($_POST['email'] ?? ''),
            trim($_POST['phone'] ?? ''),
            trim($_POST['address'] ?? ''),
            'PENDING',
        ]);
        flash('Application sent successfully.', 'success');
    } catch (Throwable $error) {
        error_log('Student admission error: ' . $error->getMessage());
        flash('MySQL Error in register(): ' . $error->getMessage(), 'danger');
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
        $reply = 'To Login, go to Student Login Section. Enter your student id or mobile number for username and dob for password.';
    } else {
        $reply = "Sorry, I didn't understand your question. You can ask about Registration, Documents, Departments or Enrollment Status.";
    }
    send_chat_reply($reply);
}

if ($path === '/student-login') {
    if ($method === 'GET') {
        render_template(__DIR__ . '/templates/user/student-login.php', ['flashes' => app_flash()]);
        exit;
    }
    try {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $stmt = db()->prepare(
            "SELECT sd.* FROM student_detail sd WHERE sd.student_id = ? AND DATE_FORMAT(sd.dob, '%Y-%m-%d') = ? AND UPPER(sd.status) = 'CONTINUE'"
        );
        $stmt->execute([$username, $password]);
        $student = $stmt->fetch();
        if (!$student) {
            flash('Student record not found.', 'danger');
            redirect('/#login');
        }
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_id'] = $student['student_id'];
        flash('Student login successful.', 'success');
        redirect('/student');
    } catch (Throwable $error) {
        error_log('Student login error: ' . $error->getMessage());
        flash('Student login could not be completed.', 'danger');
        redirect('/#login');
    }
}

if ($path === '/student' && $method === 'GET') {
    if (!student_logged_in()) {
        redirect('/#login');
    }
    try {
        $stmt = db()->prepare(
            "SELECT sd.* FROM student_detail sd WHERE sd.student_id = ? AND UPPER(sd.status) = 'CONTINUE'"
        );
        $stmt->execute([$_SESSION['student_id']]);
        $student = $stmt->fetch();
        if (!$student) {
            unset($_SESSION['student_logged_in'], $_SESSION['student_id']);
            flash('Student record not found', 'danger');
            redirect('/#login');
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
        redirect('/#login');
    }
    exit;
}

if ($path === '/student-logout') {
    unset($_SESSION['student_logged_in'], $_SESSION['student_id']);
    redirect('/#login');
}

if ($path === '/admin-login') {
    if ($method === 'POST') {
        try {
            $stmt = db()->prepare(
                'SELECT * FROM admin WHERE admin_username = ? AND admin_password = ?'
            );
            $stmt->execute([
                trim($_POST['admin_username'] ?? ''),
                $_POST['admin_password'] ?? '',
            ]);
            $admin = $stmt->fetch();
            if ($admin) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['admin_username'];
                flash('Admin login Successful', 'success');
                redirect('/admin');
            }
            flash('Invalid admin username or password', 'danger');
            redirect('/admin-login');
        } catch (Throwable $error) {
            error_log('Admin login error: ' . $error->getMessage());
            flash('Database error occurred', 'danger');
            redirect('/admin-login');
        }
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
                $_SESSION['staff_logged_in'] = true;
                $_SESSION['staff_name'] = $staff['staff_name'] ?: $username;
                flash('Staff login successful.', 'success');
                redirect('/staff');
            }
            flash('Invalid staff username or password.', 'danger');
        } catch (Throwable $error) {
            error_log('Staff login error: ' . $error->getMessage());
            flash('Staff login could not be completed.', 'danger');
        }
    }
    redirect('/#login');
}

if ($path === '/staff' && $method === 'GET') {
    if (empty($_SESSION['staff_logged_in'])) {
        flash('Please sign in with a staff account.', 'warning');
        redirect('/#login');
    }
    render_template(__DIR__ . '/templates/user/staff.php', [
        'staff_name' => $_SESSION['staff_name'] ?? 'Staff',
        'flashes' => app_flash(),
    ]);
    exit;
}

if ($path === '/staff-logout') {
    unset($_SESSION['staff_logged_in'], $_SESSION['staff_name']);
    redirect('/#login');
}

if ($path === '/admin' && $method === 'GET') {
    require_admin();
    $section = $_GET['section'] ?? 'application';
    if (!in_array($section, ['application', 'student_admission', 'all_student', 'college_updates'], true)) {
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
        'flashes' => app_flash(),
    ]);
    exit;
}

if ($path === '/student_admission' && $method === 'POST') {
    require_admin();
    try {
        $stmt = db()->prepare(
            'INSERT INTO student_admission (student_name, dob, gender, department_id, email, phone, address, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            trim($_POST['student_name'] ?? ''),
            $_POST['dob'] ?? null,
            $_POST['gender'] ?? '',
            $_POST['department_id'] ?? null,
            trim($_POST['email'] ?? ''),
            trim($_POST['phone'] ?? ''),
            trim($_POST['address'] ?? ''),
            'PENDING',
        ]);
        flash('Student admission successfully added', 'success');
    } catch (Throwable $error) {
        error_log('Admin student admission error: ' . $error->getMessage());
        flash('MYSQL Error occurred ' . $error->getMessage(), 'danger');
    }
    redirect('/admin?section=student_admission');
}

if (preg_match('#^/admin/applications/(\\d+)/(accept|reject)$#', $path, $matches) && $method === 'POST') {
    require_admin();
    $applicationId = (int) $matches[1];
    $newStatus = $matches[2] === 'accept' ? 'ACCEPTED' : 'REJECTED';
    $pdo = db();
    try {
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

        $pdo->exec("SELECT GET_LOCK('student_detail_id_generation', 10)");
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
            'INSERT INTO student_login (student_id, username, dob, student_password, is_active) VALUES (?, ?, ?, ?, TRUE)'
        );
        $login->execute([$studentId, $studentId, $application['dob'], $application['dob']]);
        $pdo->commit();
        $pdo->exec("SELECT RELEASE_LOCK('student_detail_id_generation')");

        $emailSent = brevo_send_student_mail($application['student_name'], $application['email'], $studentId, $application['dob']);
        if ($emailSent) {
            flash("Application accepted. Student ID: {$studentId}. Login details sent to the student's email.", 'success');
        } else {
            flash("Application accepted. Student ID: {$studentId}, but the email could not be sent.", 'warning');
        }
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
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

if (preg_match('#^/admin/students/([^/]+)/update$#', $path, $matches) && $method === 'POST') {
    require_admin();
    $studentId = urldecode($matches[1]);
    $pdo = db();
    try {
        $departmentId = $_POST['department_id'] ?? null;
        $stmt = $pdo->prepare('SELECT department_name FROM department WHERE department_id = ?');
        $stmt->execute([$departmentId]);
        $department = $stmt->fetch();
        if (!$department) {
            throw new RuntimeException('Selected department does not exist');
        }
        $update = $pdo->prepare(
            'UPDATE student_detail SET student_name = ?, dob = ?, gender = ?, class_no = ?, department_id = ?, department_name = ?, email = ?, phone = ?, address = ? WHERE student_id = ?'
        );
        $update->execute([
            trim($_POST['student_name'] ?? ''),
            $_POST['dob'] ?? null,
            $_POST['gender'] ?? '',
            trim($_POST['class_no'] ?? ''),
            $departmentId,
            $department['department_name'],
            trim($_POST['email'] ?? ''),
            trim($_POST['phone'] ?? ''),
            trim($_POST['address'] ?? ''),
            $studentId,
        ]);
        if ($update->rowCount() !== 1) {
            throw new RuntimeException('Student record was not updated');
        }
        flash('Student record updated successfully.', 'success');
    } catch (Throwable $error) {
        error_log('Student update error: ' . $error->getMessage());
        flash('Could not update the student record.', 'danger');
    }
    redirect('/admin?section=all_student');
}

if (preg_match('#^/admin/students/([^/]+)/discontinue$#', $path, $matches) && $method === 'POST') {
    require_admin();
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
    try {
        ensure_college_updates_table();
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? 'News');
        $details = trim($_POST['details'] ?? '');
        $linkUrl = trim($_POST['link_url'] ?? '');
        if ($title === '') {
            throw new RuntimeException('Update title is required');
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

if ($path === '/admin/staff-account' && $method === 'POST') {
    require_admin();
    try {
        ensure_staff_accounts_table();
        $username = trim($_POST['staff_username'] ?? '');
        $password = (string) ($_POST['staff_password'] ?? '');
        $staffName = trim($_POST['staff_name'] ?? '');
        if ($username === '' || $password === '') {
            throw new RuntimeException('Staff username and password are required');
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
    redirect('/admin?section=college_updates');
}

if ($path === '/admin_logout') {
    session_unset();
    session_destroy();
    redirect('/admin-login');
}

http_response_code(404);
echo '404 Not Found';
