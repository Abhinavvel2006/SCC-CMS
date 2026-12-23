-- Clean schema for a local SCC-CMS development install.
-- The department rows used by the local admission form are in seed-development.sql.

CREATE TABLE IF NOT EXISTS admin (
    admin_username VARCHAR(100) NOT NULL PRIMARY KEY,
    admin_password_hash VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS department (
    department_id INT NOT NULL PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS student_admission (
    application_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(30) NOT NULL,
    department_id INT NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'PENDING',
    submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admission_status (status),
    INDEX idx_admission_submitted (submitted_at),
    CONSTRAINT fk_admission_department FOREIGN KEY (department_id)
        REFERENCES department (department_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS student_detail (
    student_id VARCHAR(20) NOT NULL PRIMARY KEY,
    application_id INT NULL UNIQUE,
    student_name VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(30) NOT NULL,
    department_id INT NOT NULL,
    department_name VARCHAR(100) NOT NULL,
    class_no INT NOT NULL DEFAULT 1,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'CONTINUE',
    joined_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_student_department (department_id),
    INDEX idx_student_status (status),
    CONSTRAINT fk_detail_application FOREIGN KEY (application_id)
        REFERENCES student_admission (application_id),
    CONSTRAINT fk_detail_department FOREIGN KEY (department_id)
        REFERENCES department (department_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS student_login (
    student_id VARCHAR(20) NOT NULL PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    student_password_hash VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT fk_login_student FOREIGN KEY (student_id)
        REFERENCES student_detail (student_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS student_setup_token (
    token_id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_student_setup_token_student (student_id),
    CONSTRAINT fk_student_setup_token_student FOREIGN KEY (student_id)
        REFERENCES student_login (student_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS staff_account (
    staff_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    staff_name VARCHAR(150) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS college_updates (
    update_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    category VARCHAR(60) NOT NULL DEFAULT 'News',
    details TEXT NULL,
    link_url VARCHAR(255) NULL,
    published_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_college_updates_published (published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS principal_information (
    principal_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    principal_name VARCHAR(150) NOT NULL,
    designation VARCHAR(150) NOT NULL,
    profile TEXT NULL,
    information TEXT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
