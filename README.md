# SCC-CMS local development app

Scott Christian College Management System is a PHP and MySQL development app for the public college information page and local admissions, student, staff, and admin workflows.

## Local setup with XAMPP

1. Copy `.env.example` to `.env` and set the MySQL host, port, database, and user for your local XAMPP installation. Keep `.env` private.
2. Create the database named in `MYSQL_DATABASE`, then import `database/schema.sql` using phpMyAdmin or MySQL Workbench.
3. Import `database/seed-development.sql` to add clearly labelled synthetic programme choices for the local admissions test form.
4. For an existing database created from the old SQL scripts, take a backup and run the credential migration from PowerShell:

   ```powershell
   C:\xampp\php\php.exe database\migrations\2026_12_19_secure_credentials.php
   ```

   The migration connects to the database configured in `.env` and changes its schema. Back up that database and point `.env` at a local copy before running it. It removes legacy plaintext admin/student password columns, disables those credentials, and prepares existing students for setup links. This implementation did not run the migration or connect to a database.

5. Set `ADMIN_BOOTSTRAP_USERNAME` and a unique `ADMIN_BOOTSTRAP_PASSWORD` of at least 16 characters in `.env`, then run:

   ```powershell
   C:\xampp\php\php.exe utils\bootstrap_admin.php
   ```

   Remove the bootstrap password from `.env` after the command succeeds. The command can also reset the local admin password by running it again with a new value.

6. Start Apache and MySQL in XAMPP and open `http://localhost/SCC-CMS/`.

If PHP is not installed at `C:\xampp\php\php.exe`, use the PHP executable bundled with your XAMPP installation.

## Workflow boundaries

- Set `APP_ENV=development` for local work. The admissions form is labelled as a local test workflow and saves only to the configured local database. Set `APP_ENV=production` to disable local admissions submissions.
- Local information pages summarize stable college profile, programme, department, campus, examination, research, calendar, library, and alumni content. Current dates, eligibility, fees, examination records, officeholder details, and live service data are not included. The app does not connect to the college ERP or accept official applications.
- Existing student accounts must get a one-time setup link from Admin > All Students. The link expires after 24 hours and is shown to the admin in the local app. Outbound email is disabled.
- New local student accounts receive a setup link in the admin application decision notice. Students set a password of at least 12 characters; passwords are stored using PHP password hashing.
- Admin and staff pages require separate accounts. Staff accounts are created by an admin and stored with password hashes.

## Routes

- `/` public information and local test workflows
- `/student-login`, `/student`, `/staff-login`, `/staff`
- `/admin-login`, `/admin`
- `/account/setup?token=...` one-time student password setup
- `/college/about` redirects to the homepage About Us section; `/college/admissions`, `/college/programmes`, `/college/departments`, `/college/campus-life`, `/college/student-corner`, `/college/examinations`, `/college/iqac`, `/college/research`, `/college/academic-calendar`, `/college/alumni`, and `/college/library` are local information pages
- `/leadership` and `/administration` local overview pages; `/read-more` redirects to the matching local information page

## Deployment notes

Use HTTPS, a least-privilege MySQL account, institution-approved privacy and retention rules, and an approved account recovery process before any production use. Configure the production database and environment separately from local development. No live ERP integration, student data import, or outbound email service is included here.
