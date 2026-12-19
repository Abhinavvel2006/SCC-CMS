<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__, 2) . '/lib/db.php';

function schema_has_table(PDO $pdo, string $table): bool
{
    $stmt = $pdo->prepare(
        'SELECT 1 FROM information_schema.tables WHERE table_schema = ? AND table_name = ?'
    );
    $stmt->execute([DB_NAME, $table]);
    return (bool) $stmt->fetchColumn();
}

function schema_has_column(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->prepare(
        'SELECT 1 FROM information_schema.columns WHERE table_schema = ? AND table_name = ? AND column_name = ?'
    );
    $stmt->execute([DB_NAME, $table, $column]);
    return (bool) $stmt->fetchColumn();
}

function schema_column_info(PDO $pdo, string $table, string $column): ?array
{
    $stmt = $pdo->prepare(
        'SELECT data_type, character_maximum_length, is_nullable
         FROM information_schema.columns
         WHERE table_schema = ? AND table_name = ? AND column_name = ?'
    );
    $stmt->execute([DB_NAME, $table, $column]);
    $info = $stmt->fetch();
    return $info ?: null;
}

function schema_foreign_keys(PDO $pdo, string $table, string $column, string $referencedTable): array
{
    $stmt = $pdo->prepare(
        'SELECT DISTINCT constraint_name
         FROM information_schema.key_column_usage
         WHERE constraint_schema = ? AND table_name = ? AND column_name = ?
           AND referenced_table_name = ? AND referenced_column_name = ?'
    );
    $stmt->execute([DB_NAME, $table, $column, $referencedTable, 'student_id']);
    return array_column($stmt->fetchAll(), 'constraint_name');
}

function quoted_identifier(string $identifier): string
{
    return '`' . str_replace('`', '``', $identifier) . '`';
}

try {
    $pdo = db();
    foreach (['admin', 'department', 'student_admission', 'student_detail', 'student_login'] as $table) {
        if (!schema_has_table($pdo, $table)) {
            throw new RuntimeException("Required table '{$table}' is missing. Import database/schema.sql first.");
        }
    }

    $adminHashMissing = !schema_has_column($pdo, 'admin', 'admin_password_hash');
    $legacyAdminPassword = schema_has_column($pdo, 'admin', 'admin_password');
    if ($adminHashMissing) {
        $pdo->exec('ALTER TABLE admin ADD COLUMN admin_password_hash VARCHAR(255) NULL');
    }
    if (!schema_has_column($pdo, 'admin', 'is_active')) {
        $pdo->exec('ALTER TABLE admin ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1');
    }
    if ($adminHashMissing || $legacyAdminPassword) {
        // Old admin passwords are intentionally invalidated. Re-enable an account with the CLI bootstrap tool.
        $pdo->exec('UPDATE admin SET admin_password_hash = NULL, is_active = 0');
    }
    if ($legacyAdminPassword) {
        $pdo->exec('ALTER TABLE admin DROP COLUMN admin_password');
    }
    $pdo->exec('ALTER TABLE admin MODIFY COLUMN admin_username VARCHAR(100) NOT NULL');

    $studentHashMissing = !schema_has_column($pdo, 'student_login', 'student_password_hash');
    $legacyStudentPassword = schema_has_column($pdo, 'student_login', 'student_password');
    if ($studentHashMissing) {
        $pdo->exec('ALTER TABLE student_login ADD COLUMN student_password_hash VARCHAR(255) NULL');
    }
    if (!schema_has_column($pdo, 'student_login', 'is_active')) {
        $pdo->exec('ALTER TABLE student_login ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 0');
    }
    if ($studentHashMissing || $legacyStudentPassword) {
        // Students must set a new password using an admin-issued, single-use setup link.
        $pdo->exec('UPDATE student_login SET student_password_hash = NULL, is_active = 0');
    }
    if ($legacyStudentPassword) {
        $pdo->exec('ALTER TABLE student_login DROP COLUMN student_password');
    }
    if (schema_has_column($pdo, 'student_login', 'dob')) {
        $pdo->exec('ALTER TABLE student_login DROP COLUMN dob');
    }

    // Bring fields used by the current admin/student pages forward from older local schemas.
    if (!schema_has_column($pdo, 'student_admission', 'submitted_at')) {
        $pdo->exec('ALTER TABLE student_admission ADD COLUMN submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP');
    }
    if (!schema_has_column($pdo, 'student_detail', 'department_name')) {
        $pdo->exec('ALTER TABLE student_detail ADD COLUMN department_name VARCHAR(100) NULL');
    }
    if (!schema_has_column($pdo, 'student_detail', 'class_no')) {
        $pdo->exec('ALTER TABLE student_detail ADD COLUMN class_no INT NOT NULL DEFAULT 1');
    }
    if (!schema_has_column($pdo, 'student_detail', 'joined_at')) {
        $pdo->exec('ALTER TABLE student_detail ADD COLUMN joined_at DATETIME NULL');
    }
    $pdo->exec(
        "UPDATE student_detail sd
         LEFT JOIN department d ON d.department_id = sd.department_id
         SET sd.department_name = COALESCE(NULLIF(sd.department_name, ''), d.department_name)
         WHERE sd.department_name IS NULL OR sd.department_name = ''"
    );
    $pdo->exec(
        'UPDATE student_detail sd
         LEFT JOIN student_admission sa ON sa.application_id = sd.application_id
         SET sd.joined_at = COALESCE(sa.submitted_at, CURRENT_TIMESTAMP)
         WHERE sd.joined_at IS NULL'
    );
    if (schema_has_column($pdo, 'student_admission', 'status')) {
        $pdo->exec('UPDATE student_admission SET status = UPPER(TRIM(status))');
    }
    if (schema_has_column($pdo, 'student_detail', 'status')) {
        $pdo->exec('UPDATE student_detail SET status = UPPER(TRIM(status))');
        $pdo->exec("UPDATE student_detail SET status = 'CONTINUE' WHERE status IN ('NEW', 'ACCEPTED')");
    }

    $detailIdInfo = schema_column_info($pdo, 'student_detail', 'student_id');
    $loginIdInfo = schema_column_info($pdo, 'student_login', 'student_id');
    $setupTokenExists = schema_has_table($pdo, 'student_setup_token');
    $setupIdInfo = $setupTokenExists ? schema_column_info($pdo, 'student_setup_token', 'student_id') : null;
    $maxStudentIdLength = (int) $pdo->query(
        'SELECT GREATEST(
            COALESCE((SELECT MAX(CHAR_LENGTH(student_id)) FROM student_detail), 0),
            COALESCE((SELECT MAX(CHAR_LENGTH(student_id)) FROM student_login), 0)'
            . ($setupTokenExists ? ', COALESCE((SELECT MAX(CHAR_LENGTH(student_id)) FROM student_setup_token), 0)' : '') .
        ')'
    )->fetchColumn();
    if ($maxStudentIdLength > 20) {
        throw new RuntimeException('A student ID exceeds 20 characters. Review the existing IDs before migrating.');
    }
    $studentIdLength = 20;
    $needsTextIds = !$detailIdInfo || !$loginIdInfo
        || strtolower((string) $detailIdInfo['data_type']) !== 'varchar'
        || strtolower((string) $loginIdInfo['data_type']) !== 'varchar'
        || (int) $detailIdInfo['character_maximum_length'] !== (int) $loginIdInfo['character_maximum_length']
        || (int) $detailIdInfo['character_maximum_length'] !== 20
        || ($setupTokenExists && (!$setupIdInfo || strtolower((string) $setupIdInfo['data_type']) !== 'varchar'
            || (int) $setupIdInfo['character_maximum_length'] !== 20));

    if ($needsTextIds) {
        foreach (schema_foreign_keys($pdo, 'student_login', 'student_id', 'student_detail') as $constraint) {
            $pdo->exec('ALTER TABLE student_login DROP FOREIGN KEY ' . quoted_identifier($constraint));
        }
        if ($setupTokenExists) {
            foreach (schema_foreign_keys($pdo, 'student_setup_token', 'student_id', 'student_login') as $constraint) {
                $pdo->exec('ALTER TABLE student_setup_token DROP FOREIGN KEY ' . quoted_identifier($constraint));
            }
        }
        $pdo->exec("ALTER TABLE student_detail MODIFY COLUMN student_id VARCHAR({$studentIdLength}) NOT NULL");
        $pdo->exec("ALTER TABLE student_login MODIFY COLUMN student_id VARCHAR({$studentIdLength}) NOT NULL");
        if ($setupTokenExists) {
            $pdo->exec("ALTER TABLE student_setup_token MODIFY COLUMN student_id VARCHAR({$studentIdLength}) NOT NULL");
        }
    }

    if (schema_foreign_keys($pdo, 'student_login', 'student_id', 'student_detail') === []) {
        $pdo->exec(
            'ALTER TABLE student_login ADD CONSTRAINT fk_login_student
             FOREIGN KEY (student_id) REFERENCES student_detail (student_id) ON DELETE CASCADE'
        );
    }
    if ($setupTokenExists && schema_foreign_keys($pdo, 'student_setup_token', 'student_id', 'student_login') === []) {
        $pdo->exec(
            'ALTER TABLE student_setup_token ADD CONSTRAINT fk_student_setup_token_student
             FOREIGN KEY (student_id) REFERENCES student_login (student_id) ON DELETE CASCADE'
        );
    }

    echo "Credential migration complete. Legacy passwords were removed.\n";
    echo "Bootstrap an admin account, then issue setup links for existing students from Admin > All Students.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'Credential migration failed: ' . $error->getMessage() . "\n");
    exit(1);
}
