# SCC-CMS System Architecture

**Status:** Architecture baseline — proposed for implementation  
**Database:** Existing MySQL database `college_project_2` on AWS RDS  
**Web:** Existing PHP application (preserve current UI)  
**Mobile:** Flutter for students and staff  
**Backend:** Modular PHP application with REST APIs  
**AI services:** Python Flask, isolated behind authenticated service APIs

## 1. Goals and boundaries

SCC-CMS is a college-wide management platform for student lifecycle, academics, staff/HR, payroll, fees, examinations, library, hostel, transport, campus activities, communication, and reporting.

The web application remains the primary administrative workspace. The Flutter application serves students and staff (including teaching staff). Both clients use the same PHP application services and database. The original Student Enrollment System repository remains unchanged.

This is a modular application, not a microservice-per-module system. Modules are separated in code and APIs while sharing one transactional database. Python Flask is reserved for AI/assistant or specialist processing; it is not a second source of truth for college records.

## 2. Logical architecture

```mermaid
flowchart TB
  subgraph Clients
    WEB[PHP Web UI]
    APP[Flutter Student and Staff App]
  end
  WEB --> API[PHP REST API and Web Application]
  APP --> API
  API --> AUTH[Identity and Access Module]
  API --> MOD[College Domain Modules]
  MOD --> DB[(MySQL AWS RDS)]
  API --> FILES[Private File Storage]
  API --> PAY[Payment Gateway Adapter]
  API --> MAIL[Email and Notification Providers]
  API --> AI[Authenticated Flask AI Service]
  AI --> DB
```

### Main layers

1. **Presentation:** existing PHP templates and JavaScript for web; Flutter screens for mobile.
2. **HTTP/API:** route definitions, request validation, authentication middleware, response formatting, rate limiting.
3. **Application services:** use cases and business workflows (admission approval, attendance submission, fee payment, payroll approval).
4. **Domain modules:** identity, students, academics, HR, attendance, exams, finance, library, hostel, transport, activities, communication, reporting.
5. **Infrastructure:** PDO repositories, MySQL transactions, file storage, email, payment gateway, logging.
6. **AI integration:** Flask service called through authenticated server-to-server requests. PHP remains responsible for user permissions and data access decisions.

## 3. Runtime and deployment boundaries

- Keep local development, staging, and production configuration separate.
- Use environment variables for secrets; never commit `.env`, database passwords, API keys, payment secrets, or private student data.
- Use HTTPS for all production web and API traffic.
- Use a least-privilege MySQL application account; use a separate migration account for schema changes.
- Keep uploads outside the public web root or in private object storage. Serve protected files through authorization-checked download endpoints or short-lived signed URLs.
- Back up RDS before migrations; test every migration on a restored local/staging copy first.
- Use database migrations with ordered version identifiers and a migration ledger table.
- Configure automated backups, point-in-time recovery where available, monitoring, and restore tests before production use.

## 4. Suggested PHP code organization

The current repository is a PHP application. Introduce modular folders incrementally without replacing the working frontend:

```text
app/
  Core/             # Router, request/response, validation, exceptions
  Middleware/       # Auth, role/permission, CSRF, rate limit
  Modules/
    Identity/
    Students/
    Admissions/
    Academics/
    Employees/
    Attendance/
    Examinations/
    Finance/
    Payroll/
    Library/
    Hostel/
    Transport/
    Activities/
    Notifications/
    Reports/
  Shared/           # DTOs, policies, pagination, audit helpers
config/
database/
  migrations/
  seeders/
public/
  api/
routes/
  web.php
  api.php
services/
  Flask/            # Python service client only; Flask app may be deployed separately
templates/          # Preserve existing templates and UI
static/
```

Each module should own its routes, validation, application services, repository interfaces/implementations, policies, and tests. Avoid SQL embedded in templates. Use PDO prepared statements and explicit transactions for multi-table workflows.

## 5. Identity, roles, and permissions

Use a unified identity model for future accounts:

- `user`: login identity, password hash, account state, contact verification and timestamps.
- `role`: named role (super_admin, admin, HR, finance, librarian, hostel_warden, transport_manager, HOD, lecturer, staff, student).
- `permission`: action-level permission.
- `user_role`: user-to-role assignment.
- `role_permission`: role-to-permission assignment.
- Optional scope assignments: department, programme, class, or campus scope.

A person may have more than one role (for example, a lecturer who is also an HOD). Do not infer authorization from a page URL or a client-provided role. Enforce permissions in PHP on every protected route and API endpoint. Flutter users are limited to student and staff/teaching-staff experiences; administrative role management remains on the web unless explicitly added later.

**Migration compatibility:** current repository code and AWS schema still contain separate legacy `admin`, `student_login`, and `staff_account` account tables/columns. Do not drop or rename them as part of the architecture rollout. First inspect row counts and credential state, back up, test a mapping migration on a copy, verify every account type, then switch login to the unified identity model. Retain legacy tables read-only for a defined rollback window.

## 6. Client capabilities

### Web

- Full administrative dashboards and configuration.
- Admissions review, student/staff records, course setup, timetable and attendance administration.
- HR, payroll, fee structures, payment reconciliation and financial reports.
- Examination setup, marks moderation and result publication.
- Library, hostel, transport, events, assets and system audit tools.

### Flutter

**Student:** profile, timetable, attendance view, course/subject information, exam schedule, results, fee balances and receipts, payment initiation, library loans, hostel/transport information, event registration, announcements, notifications, support requests.

**Staff/lecturer:** profile, timetable, assigned classes, attendance marking where authorized, class/course information, leave requests, announcements, event participation, and own payslip/leave balance where policy permits.

The mobile app must not connect directly to MySQL. It uses HTTPS JSON APIs, access tokens with refresh/revocation strategy, secure device storage, and server-side authorization. Cache only data needed for a useful mobile experience. Sensitive data and write actions require online validation. Offline attendance marking, payroll actions, and fee payment are out of scope for the first release.

## 7. API conventions

- Base path: `/api/v1`.
- JSON request/response bodies, UTF-8.
- Use HTTP status codes consistently; return stable machine-readable error codes.
- Paginate collection endpoints; support filtering and sorting through allow-listed parameters.
- Validate all input server-side; never trust client-supplied student, employee, department, fee, amount, or role identifiers without checking access.
- Use idempotency keys for payment initiation and other retry-sensitive operations.
- Version APIs; do not break mobile clients with unannounced field changes.

Example endpoint groups:

| Module | Example endpoints |
|---|---|
| Auth | `POST /auth/login`, `POST /auth/refresh`, `POST /auth/logout`, `GET /auth/me` |
| Student | `GET /students/me`, `GET /students/me/attendance` |
| Academics | `GET /me/timetable`, `GET /courses/{id}/subjects` |
| Attendance | `GET /classes/{id}/attendance-sessions`, `POST /attendance-sessions/{id}/records` |
| Exams | `GET /me/exams`, `GET /me/results` |
| Finance | `GET /me/fee-account`, `POST /payments`, `GET /payments/{id}/receipt` |
| Library | `GET /me/library-loans`, `POST /library/reservations` |
| Hostel | `GET /me/hostel-allocation`, `POST /hostel/applications` |
| Activities | `GET /events`, `POST /events/{id}/registrations` |
| Staff | `GET /staff/me`, `GET /staff/me/payslips`, `POST /leave-requests` |
| Notifications | `GET /notifications`, `PATCH /notifications/{id}/read` |

The final endpoint contract should be documented in OpenAPI after the first module's routes and response shapes are implemented.

## 8. Important workflows and transaction boundaries

- **Admission approval:** lock the application row; verify pending status; create student record and identity/setup invitation; update application status; write audit event; commit once. Avoid duplicate student IDs with a unique constraint and safe ID-generation strategy.
- **Attendance:** verify lecturer/class/subject assignment; create a session; insert or update one attendance record per student/session; record who submitted and when; prevent duplicate submissions.
- **Fee payment:** create a pending payment with a unique reference/idempotency key; call the gateway; verify signed webhook server-side; update payment and fee allocation in a transaction. Never trust the browser's success redirect as proof of payment.
- **Payroll:** create a payroll run for a defined period; calculate from approved salary components, attendance/leave and adjustments; review and approve; lock the run; create immutable payslip snapshots and payment records. Restrict salary access to authorized HR/finance and the individual employee.
- **Library circulation:** lock a book-copy row during issue; enforce availability and member limits; record issue/return and calculate fines from configured policy.
- **Hostel allocation:** use a transaction and unique/locking rules to prevent assigning the same bed to multiple active residents.
- **Results publication:** retain marks versions/audit history; require authorized review before publishing; students can see only their own released results.

## 9. Security and privacy baseline

- Passwords: PHP `password_hash()` and `password_verify()`; never store plaintext or use date of birth as a password.
- Sessions: secure, HttpOnly, SameSite cookies for web; rotate session ID after login and privilege changes; CSRF protection for cookie-authenticated state changes.
- Mobile/API: short-lived access tokens and revocable refresh tokens; store secrets in platform secure storage; TLS only.
- Authorization: deny by default, least privilege, record-level checks, department/class scoping.
- Data: parameterized SQL, output escaping, upload type/size validation, private file storage, encryption in transit and managed encryption at rest.
- Audit: record sensitive reads/changes and all financial, attendance, result, payroll, permission and account actions; do not log passwords, tokens, full payment credentials or unnecessary personal data.
- Operations: rate limit login/reset/payment endpoints; monitor failures; rotate secrets; define retention and backup policies with the college.
- Compliance: obtain institutional approval for student/employee data processing, retention, payroll rules and payment integrations before production rollout.

## 10. Delivery phases

1. Baseline and database safety: inventory existing schema/data, backup, local restored copy, migration ledger.
2. Identity and access: unified account model, roles/permissions, secure login, password setup/reset, audit log.
3. Student lifecycle: admissions, student profiles, departments/programmes, account linking.
4. Academic foundation: academic years, semesters, courses, subjects, class sections, enrolments and timetable.
5. Attendance: sessions, records, summaries and lecturer workflows.
6. Examinations: exams, marks, grades and controlled result publication.
7. Finance: fee structures, student fee accounts, invoices, payments, refunds and receipts.
8. HR/payroll: employees, contracts, salary components, leave, payroll runs and payslips.
9. Campus services: library, hostel, transport, facilities/assets.
10. Activities and communication: events, clubs, registrations, notices and notifications.
11. Flutter release: student/staff journeys using stable API contracts.
12. AI and analytics: Flask assistant and reporting after access-control and data contracts are stable.

## 11. Immediate implementation gate

Before creating or altering AWS tables:

1. Run the previously requested read-only inventory queries for admin count, student account active/inactive counts, admission statuses, and `staff_account` existence.
2. Take an RDS snapshot/export and restore a copy locally or into staging.
3. Compare actual AWS columns with the repository's current schema and credential migration.
4. Agree the identity migration and rollback plan.
5. Only then implement the first migration and authentication module.

**No production database changes are included in this architecture document.**
