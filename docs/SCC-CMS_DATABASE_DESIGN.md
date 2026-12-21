# SCC-CMS Database Design

**Status:** Logical database design baseline — not yet an executable production migration  
**Target engine:** MySQL 8.x / InnoDB / utf8mb4 (confirm the actual RDS engine/version before migration)  
**Database:** Existing `college_project_2`

## 1. Design principles

- Keep one authoritative MySQL database initially; separate modules by schema ownership in code, not by creating unrelated databases.
- Preserve current tables during transition: `admin`, `department`, `student_admission`, `student_detail`, `student_login`, and `staff_account`.
- Do not drop, rename, truncate, or bulk-rewrite existing records until a tested migration and rollback plan is approved.
- Use InnoDB, foreign keys, explicit indexes, transactions and `utf8mb4`.
- Use `BIGINT UNSIGNED AUTO_INCREMENT` for most new surrogate primary keys; use existing natural identifiers where continuity matters.
- Use `DECIMAL(12,2)` for monetary values, never FLOAT/DOUBLE. Store ISO currency code (initially INR) with financial records.
- Store timestamps in UTC where practical and render in the college's configured timezone.
- Use `DATE` for calendar dates, `DATETIME`/UTC timestamps for events, and explicit academic period IDs rather than deriving academic year from the current date.
- Prefer status columns with controlled values and audit history for workflows. Avoid deleting financial, attendance, payroll, exam and circulation history.
- Store files outside public web root; keep metadata and private storage keys in the database, not public file URLs.

## 2. Existing schema compatibility

The current AWS schema described during project setup is older than the current repository schema:

| Existing table | Current AWS shape | Repository expectation / transition |
|---|---|---|
| `admin` | `admin_username`, `admin_password` | Code/schema expects `admin_password_hash`, `is_active` |
| `student_login` | `student_id`, `username`, `dob`, `student_password`, `is_active` | Code/schema expects `student_password_hash`; setup-token flow |
| `student_detail` | Existing student profile fields | Mostly compatible; inspect nullability and constraints |
| `student_admission` | Existing application fields | Mostly compatible; inspect status values and constraints |
| `department` | `department_id`, `department_name` | Existing department lookup |
| `staff_account` | Existence not yet confirmed | Current PHP code can create/use this table |

The repository migration `database/migrations/2026_12_19_secure_credentials.php` intentionally removes legacy plaintext credential columns and disables existing accounts for secure re-setup. It must be reviewed and tested against a restored copy before use. The repository bootstrap script can create/reset an admin account using a password hash. Do not run either against production until the outstanding account counts and credential state are known.

## 3. Domain map

```mermaid
erDiagram
  USER ||--o{ USER_ROLE : has
  ROLE ||--o{ USER_ROLE : assigned
  USER ||--o| STUDENT_DETAIL : account_for
  USER ||--o| EMPLOYEE : account_for
  DEPARTMENT ||--o{ PROGRAM : owns
  PROGRAM ||--o{ COURSE : contains
  COURSE ||--o{ SUBJECT : includes
  ACADEMIC_YEAR ||--o{ SEMESTER : contains
  STUDENT_DETAIL ||--o{ STUDENT_ENROLMENT : enrols
  CLASS_SECTION ||--o{ STUDENT_ENROLMENT : groups
  SUBJECT ||--o{ CLASS_SUBJECT : scheduled
  CLASS_SECTION ||--o{ CLASS_SUBJECT : offers
  CLASS_SUBJECT ||--o{ ATTENDANCE_SESSION : has
  ATTENDANCE_SESSION ||--o{ STUDENT_ATTENDANCE : records
  STUDENT_DETAIL ||--o{ STUDENT_ATTENDANCE : attends
  EMPLOYEE ||--o{ EMPLOYEE_LEAVE : requests
  EMPLOYEE ||--o{ PAYSLIP : receives
  PAYROLL_RUN ||--o{ PAYSLIP : produces
  STUDENT_DETAIL ||--o{ STUDENT_FEE_ACCOUNT : owns
  STUDENT_FEE_ACCOUNT ||--o{ FEE_INVOICE : billed
  FEE_INVOICE ||--o{ PAYMENT_ALLOCATION : settled_by
  PAYMENT ||--o{ PAYMENT_ALLOCATION : allocates
  BOOK ||--o{ BOOK_COPY : has
  BOOK_COPY ||--o{ LIBRARY_LOAN : loaned
  STUDENT_DETAIL ||--o{ LIBRARY_LOAN : borrows
  HOSTEL_ROOM ||--o{ HOSTEL_BED : contains
  HOSTEL_BED ||--o{ HOSTEL_ALLOCATION : assigned
  STUDENT_DETAIL ||--o{ HOSTEL_ALLOCATION : resides
  EVENT ||--o{ EVENT_REGISTRATION : receives
  STUDENT_DETAIL ||--o{ EVENT_REGISTRATION : registers
```

The diagram is a conceptual overview; detailed table definitions below are authoritative for the logical design.

## 4. Identity and access control

### `user`
- `user_id` PK
- `username` unique, normalized
- `email` nullable; unique when present after duplicate cleanup
- `phone` nullable
- `password_hash` nullable only during invitation/setup
- `account_status` (invited, active, locked, disabled)
- `email_verified_at`, `phone_verified_at`, `last_login_at`
- `created_at`, `updated_at`

### `role`
- `role_id` PK
- `role_code` unique (super_admin, admin, HR, finance, librarian, hostel_warden, transport_manager, HOD, lecturer, staff, student)
- `role_name`, `description`, `is_system_role`

### `permission`
- `permission_id` PK
- `permission_code` unique (for example `attendance.mark`, `payroll.approve`)
- `module_code`, `description`

### `user_role`
- Composite PK (`user_id`, `role_id`)
- FK to `user` and `role`
- Optional `department_id`, `valid_from`, `valid_until`, `assigned_by_user_id`

### `role_permission`
- Composite PK (`role_id`, `permission_id`); both FKs

### `user_session` / `refresh_token`
- Store token hashes only, user FK, device label, issued/expiry/revoked timestamps, last-used timestamp.
- Never store raw refresh tokens. Use token rotation and reuse detection.

### `audit_log`
- `audit_id` PK, actor user FK nullable for system events, action, module, entity type/id, timestamp, request/correlation ID, safe metadata JSON.
- Do not store passwords, access tokens, full payment credentials or unnecessary personal data.

**Identity linking:** add nullable `user_id` to existing `student_detail` and new `employee`. A user can have multiple roles. Admin accounts can exist without a student/employee profile. Keep legacy login tables until migrated accounts are verified.

## 5. Student and admissions

Retain existing `student_admission`, `student_detail`, `student_login` during migration.

### New/extended tables
- `student_document`: document ID, student FK or application FK, document type, private storage key, original filename, MIME type, size, verification status, uploaded by, timestamps.
- `student_guardian`: guardian ID, student FK, name, relationship, phone, email, address, emergency-contact flag.
- `student_address`: address ID, student FK, address type, address fields, valid dates.
- `student_enrolment`: enrolment ID, student FK, class-section FK, academic-year FK, semester FK, roll number, status, start/end dates; unique student + academic period.
- `student_status_history`: student FK, previous/new status, reason, changed by, timestamp.
- `admission_review`: application FK, reviewer user FK, decision, comments, timestamp.
- `student_setup_invitation`: use existing setup-token table if suitable; token hashes only, expiry and used timestamp.

Do not use date of birth as a permanent password. Admission approval and student account creation must run as one transaction with a unique student ID allocation.

## 6. Academic structure

- `academic_year`: ID, code/name, start_date, end_date, status; unique code.
- `semester`: ID, academic_year FK, semester number/name, start/end dates, status; unique academic_year + semester number.
- `program`: ID, department FK, code, name, award/level, duration, active flag.
- `course`: ID, program FK, code, name, description, credits, active flag.
- `subject`: ID, course FK (or curriculum mapping), code, name, credits, subject type, active flag.
- `curriculum_subject`: program/course/semester/subject mapping, effective academic year, elective flag.
- `class_section`: ID, program FK, academic_year FK, semester FK, section name, class adviser employee FK, capacity.
- `class_subject`: ID, class_section FK, subject FK, lecturer employee FK, timetable grouping; unique class_section + subject + lecturer as appropriate.
- `timetable_slot`: ID, class_subject FK, weekday, start/end time, room FK, effective dates.
- `classroom`: ID, building/room code, capacity, room type, active flag.
- `student_enrolment`: connects each student to a class/semester/year; avoid a single mutable `class_no` as the complete academic history.

A course is a programme of study; a subject is a component taught within a course. Confirm the college's actual terminology and course structure before finalizing constraints.

## 7. Attendance

- `attendance_session`: ID, class_subject FK, session date, start/end time, session type, status, created_by employee/user FK, submitted_at; unique class_subject + date + session sequence.
- `student_attendance`: ID, session FK, student FK, attendance_status (present, absent, late, excused), marked_by, marked_at, remarks; unique session + student.
- `attendance_correction`: attendance FK, old/new status, reason, requested_by, approved_by, timestamps.
- Optional `attendance_policy`: institution/department/course thresholds and rounding rules.
- Optional `attendance_summary_cache`: rebuildable reporting cache only; source of truth remains session records.

Attendance is tied to an enrolled student and a class-subject session. Lecturers may mark only assigned sessions; corrections require permission and audit history.

## 8. Staff, HR and payroll

### Staff
- `employee`: employee ID, user FK, employee number unique, name, work email, phone, department FK, designation, employment type, joining/exit dates, employment status.
- `employee_department_history`: employee, department, designation, effective start/end dates.
- `employee_document`: employee, document type, private storage key, verification status.
- `employee_leave_type`: code, name, paid flag, annual allowance, active.
- `employee_leave_balance`: employee, leave type, period, accrued/used/adjusted days.
- `employee_leave_request`: employee, leave type, from/to dates, reason, status, approver, decision timestamps.
- `staff_attendance_session` and `staff_attendance_record`: roster/shift session and employee status, with correction audit.

### Salary and payroll
- `salary_component`: code/name, component type (earning/deduction/employer contribution), taxable/configuration metadata, active.
- `employee_salary_assignment`: employee, effective dates, pay frequency, currency, approved by.
- `employee_salary_component`: salary assignment, component, amount or configured calculation, effective dates.
- `payroll_run`: period start/end, pay date, status (draft, reviewed, approved, paid, void), created/reviewed/approved by, totals.
- `payroll_line`: payroll run, employee, gross, deductions, net, calculation snapshot JSON, status; unique run + employee.
- `payslip`: payroll line FK, private document key, generated timestamp, published timestamp.
- `payroll_payment`: payroll line FK, payment reference, amount, paid date, payment status, reconciliation details.

Payroll rules, statutory deductions, tax treatment and approval authority must be confirmed with the institution and applicable Indian requirements before implementation. Restrict access to HR/finance and the employee's own payslip.

## 9. Fees, finance and payments

- `fee_category`: code/name (tuition, exam, hostel, transport, library fine, etc.), active.
- `fee_structure`: programme/semester/academic-year/category, amount, due date/rule, effective dates.
- `student_fee_account`: student FK, academic year FK, account status; unique student + academic year.
- `fee_invoice`: account FK, invoice number unique, issue/due dates, total, balance, status.
- `fee_invoice_line`: invoice FK, category FK, description, quantity, unit amount, line total.
- `payment`: payer/account FK, unique internal reference, amount, currency, channel, gateway, gateway reference, status, initiated/confirmed timestamps.
- `payment_allocation`: payment FK, invoice-line or invoice FK, allocated amount; supports partial payments.
- `payment_webhook_event`: gateway event ID unique, verified status, safe payload reference, processed timestamp.
- `refund`: payment FK, amount, reason, status, gateway reference, approved by.
- `scholarship`: code/name, funding source, eligibility, active.
- `student_scholarship`: student FK, scholarship FK, amount/percentage, approved dates, status.
- `receipt`: payment FK, receipt number unique, private document key, generated timestamp.

Financial records are append-only where practical. Corrections should use reversals/adjustments rather than silently editing paid transactions. Verify payment gateway webhooks server-side; do not treat a redirect as payment confirmation.

## 10. Examinations and results

- `exam_type`: code/name (internal, practical, semester, supplementary), active.
- `exam`: academic year/semester FK, exam type FK, name, dates, status.
- `exam_subject`: exam FK, subject FK, max marks, pass marks, date/time, room.
- `exam_registration`: exam FK, student FK, eligibility/status; unique exam + student.
- `exam_mark`: exam_subject FK, student FK, marks, absent flag, entered_by, verified_by, version/status; unique active record per exam subject + student.
- `grade_scale`: grade code, minimum/maximum percentage, grade point, effective dates.
- `student_result`: student FK, exam FK, total, percentage, GPA/CGPA where applicable, result status, publication timestamp.
- `result_publication`: exam FK, published by, published at, revoked at/reason.
- `hall_ticket`: student/exam FK, number, private file key, generated timestamp.

Retain mark changes and approvals. Students can view only results that have been published.

## 11. Library

- `library_member`: student or employee member reference, membership number, start/end dates, status.
- `book`: ISBN, title, edition, publisher, publication year, language, category FK.
- `book_author` and `author`: many-to-many book/author mapping.
- `book_category`: code/name.
- `book_copy`: book FK, accession number unique, location, condition, availability status.
- `library_loan`: copy FK, member FK, issue/due/return dates, issued/received by.
- `library_reservation`: book/member FK, queue position, status, expiry.
- `library_fine`: loan FK, amount, assessed/paid/waived status, reason.
- `library_policy`: member type, loan limit, loan duration, renewal limit and fine policy.

A physical copy is tracked separately from a book title so multiple copies can be issued independently.

## 12. Hostel and accommodation

- `hostel`: code/name, type, address, capacity, warden employee FK, active.
- `hostel_room`: hostel FK, room number, floor, room type, capacity.
- `hostel_bed`: room FK, bed label, active; unique room + bed label.
- `hostel_application`: student FK, academic year FK, preferences, status, reviewed by.
- `hostel_allocation`: student FK, bed FK, start/end dates, status, approved by.
- `hostel_visitor_log`: resident/student FK, visitor details, check-in/out, recorded by.
- `hostel_complaint`: student FK, category, description, status, assigned to, resolution.
- `hostel_charge`: allocation FK, fee invoice FK, period and amount.

Use transactions/locking and a constraint strategy to prevent two overlapping active allocations for the same bed.

## 13. Transport

- `vehicle`: registration number unique, type, capacity, insurance/permit expiry, status.
- `driver`: employee FK or approved external driver record, licence metadata, status.
- `transport_route`: route code/name, active.
- `route_stop`: route FK, stop name, sequence, scheduled time, location.
- `vehicle_assignment`: vehicle, route, driver, effective dates.
- `transport_allocation`: student FK, route-stop FK, academic year FK, status.
- `transport_fee`: allocation FK, fee invoice FK, period, amount.
- Optional `transport_trip` and `transport_trip_attendance` for trip-level operations.

## 14. Activities, events and communication

- `club`: name, category, faculty coordinator employee FK, active.
- `club_membership`: club FK, student FK, role, start/end dates, status.
- `event`: title, category, description, venue, start/end dates, organizer, capacity, registration dates, status.
- `event_registration`: event FK, student/user FK, registration status; unique event + participant.
- `event_attendance`: event registration FK, check-in status/time, recorded by.
- `event_result`: event FK, participant/team, award/position, result.
- `announcement`: title/body, audience rule, publisher, publish/expiry dates, status.
- `notification`: user FK, channel, title/body, read/delivered timestamps, related entity.
- `notification_delivery`: notification FK, provider, attempt status, provider reference, retry timestamps.
- `support_ticket`: requester user FK, category, subject, description, status, assigned staff, resolution.

Activities can include sports, cultural programmes, symposiums, workshops, seminars, NSS/NCC, competitions and student clubs.

## 15. Facilities, assets and documents

- `building`, `room`: campus buildings, classrooms, labs and locations.
- `asset_category`, `asset`: inventory tag, serial number, purchase/warranty metadata, location, custodian, status.
- `asset_assignment`: asset, assigned employee/department, effective dates.
- `maintenance_request`: room/asset, requester, description, priority, status, assigned technician, resolution.
- `document_file`: owner/entity reference, private storage key, file metadata, checksum, uploader, retention metadata.
- Never expose storage keys as public links. Check permissions for every file download.

## 16. Reporting and system operations

- `audit_log`: immutable event history for sensitive operations.
- `system_setting`: key/value configuration with restricted write access; do not store secrets here.
- `migration_history`: applied migration version, checksum, applied timestamp, execution metadata.
- `job_queue` (only if needed): asynchronous notification/report jobs, attempts and status.
- Reporting views/materialized summary tables may be added after workload is measured. Source transactions remain authoritative.

## 17. Key relationships and uniqueness rules

- One user may have multiple roles; one role may be assigned to many users.
- A student profile maps to one user account; an employee profile maps to one user account (after migration).
- A student may have many enrolments across academic years/semesters.
- A class section has many enrolled students and many class-subject offerings.
- One attendance session has at most one attendance record per enrolled student.
- A fee account may have many invoices; a payment may be allocated across one or more invoice balances.
- A payroll run has at most one payroll line per employee.
- A book has many physical copies; a physical copy has at most one active loan.
- A bed has at most one overlapping active hostel allocation.
- A participant registers at most once per event.

## 18. Indexing baseline

Create indexes for:
- Every foreign key (and verify actual MySQL index coverage).
- Login lookup: normalized username/email and account status.
- Student number, employee number, admission status/submission date.
- Academic year, semester, programme, class and subject lookup paths.
- Attendance session date + class-subject; unique session + student.
- Invoice number, due date, student fee account; payment reference and gateway reference.
- Payroll period/status and employee lookup.
- Library accession number, loan due date, member.
- Hostel active allocation by bed and date range (with transaction-level locking).
- Event dates/status and registration lookups.
- Audit actor, module, entity and timestamp.

Avoid excessive indexes on frequently written tables; review with real query plans and representative data.

## 19. Data types and conventions

| Data | Recommended type |
|---|---|
| Surrogate ID | `BIGINT UNSIGNED` |
| Existing student ID | Preserve `VARCHAR(20)` until migration plan is approved |
| Codes | `VARCHAR(30-60)` with unique index |
| Password hash | `VARCHAR(255)` |
| Money | `DECIMAL(12,2)` plus `CHAR(3)` currency |
| Percentage | `DECIMAL(5,2)` |
| Attendance | Controlled `VARCHAR`/reference value |
| State/status | Controlled values validated by application; consider reference tables for configurable workflows |
| Flexible provider metadata | `JSON` only where structure genuinely varies |

Use consistent `created_at`, `updated_at`, and where relevant `created_by_user_id`, `updated_by_user_id`. Use soft deletion only for records that may be safely deactivated; never use it as a substitute for financial/audit history.

## 20. Migration and rollout strategy

### Stage 0 — inventory (read-only)
1. Confirm actual MySQL engine/version, database name, table list, columns, indexes, constraints and row counts.
2. Run the outstanding read-only checks: admin count; student active/inactive counts; admission counts by status; existence of `staff_account`.
3. Inspect duplicate usernames/emails/student IDs and null values without exposing credentials.
4. Take an RDS snapshot/export and restore a separate local/staging copy.

### Stage 1 — identity compatibility
1. Add new identity/role tables in a migration; do not drop old account tables.
2. Map each legacy account to a proposed user record using a reviewed, deterministic mapping.
3. Preserve password hashes only when they are already secure supported hashes; otherwise require a reset/setup flow. Never migrate plaintext passwords into the new password_hash field.
4. Link student and employee profiles to users; verify counts and login tests.
5. Switch login behind a feature flag; retain rollback path and legacy data read-only.

### Stage 2 — academic and operational modules
Add tables in dependency order: academic foundation; enrolments; timetable; attendance; examinations; finance; HR/payroll; library; hostel; transport; activities; notifications and reporting.

### Stage 3 — production hardening
Run migration tests on a copy, verify foreign-key integrity and rollback, check query plans, test authorization across roles, and only then schedule production rollout.

**Do not run the existing credential migration or any new migration on AWS until Stage 0 and Stage 1 have been reviewed and explicitly approved.**

## 21. Open decisions to confirm before executable SQL

1. Actual RDS MySQL version and current foreign keys/indexes.
2. College academic model: programmes, course years, semesters, sections and subject/credit structure.
3. Role names and who approves admissions, leave, payroll, marks and fee refunds.
4. Payroll components, statutory rules and pay calendar approved by the institution.
5. Fee categories, partial payments, concessions, scholarships and refund rules.
6. Library circulation limits/fines and hostel bed/visitor policies.
7. Whether transport GPS/live tracking and event check-in are in scope.
8. File storage provider and retention policy.
9. Payment gateway and approved webhook workflow.

This document is a logical design baseline. It intentionally does not contain a production-ready all-in-one SQL dump: executable migrations must be small, ordered, tested against the actual legacy schema, and reversible where possible.
