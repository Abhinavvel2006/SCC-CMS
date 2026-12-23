<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ url_for('static', filename='css/style.css') }}?v=20261223b">
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background: var(--page-bg);
        }

        .action-buttons {
            min-width: 150px;
        }

        .action-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .action-stack form {
            margin: 0;
        }

        .action-stack .btn {
            min-width: 74px;
        }

        .student-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }
    </style>
</head>

<body class="admin-dashboard" data-app-base="{{ app_base }}">
    <div class="layout">
        <nav class="navbar navbar-default mobile-navbar">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                        data-target="#mobileSidebarNav" aria-expanded="false">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="#">
                        <img src="{{ url_for('static', filename='images/logo.png') }}"
                            alt="Scott Christian College logo" class="mobile-brand-logo">
                        <span class="mobile-brand-text">
                            <strong>Scott Christian College</strong>
                            <span>Student Enrollment System</span>
                        </span>
                    </a>
                </div>
                <div class="collapse navbar-collapse mobile-menu" id="mobileSidebarNav">
                    <div class="nav-links">
                        <div class="nav-main">
                            <div class="nav-group">
                                <div class="nav-parent"><i class="fa-solid fa-house"></i> Dashboard</div>
                                <div class="nav-sub">
                                    <a href="{{ url_for('admin_dashboard', section='application') }}"
                                        class="nav-link {% if section == 'application' %}active{% endif %}"
                                        data-target="application"><i class="fa-regular fa-file-lines"></i> Admission
                                        Applications</a>
                                </div>
                            </div>
                            <a href="{{ url_for('admin_dashboard', section='student_admission') }}"
                                class="nav-link {% if section=='student_admission' %}active{% endif %}"
                                data-target="student_admission"><i class="fa-solid fa-user-plus"></i> Student
                                Admission</a>
                            <a href="{{ url_for('admin_dashboard', section='all_student') }}"
                                class="nav-link {% if section == 'all_student' %}active{% endif %}"
                                data-target="all_student"><i class="fa-solid fa-user-group"></i>
                                All Students</a>
                            <a href="{{ url_for('admin_dashboard', section='college_updates') }}"
                                class="nav-link {% if section == 'college_updates' %}active{% endif %}">
                                <i class="fa-solid fa-bullhorn"></i> College Updates</a>
                            <a href="{{ url_for('admin_dashboard', section='principal_information') }}"
                                class="nav-link {% if section == 'principal_information' %}active{% endif %}">
                                <i class="fa-solid fa-user-tie"></i> Principal Information</a>
                            <a href="{{ url_for('admin_dashboard', section='staff_management') }}"
                                class="nav-link {% if section == 'staff_management' %}active{% endif %}">
                                <i class="fa-solid fa-users-gear"></i> Staff Management</a>
                            <a href="{{ url_for('admin_dashboard', section='department_management') }}"
                                class="nav-link {% if section == 'department_management' %}active{% endif %}">
                                <i class="fa-solid fa-building-columns"></i> Department Management</a>
                            <a href="{{ url_for('admin_dashboard', section='academic_management') }}"
                                class="nav-link {% if section == 'academic_management' %}active{% endif %}">
                                <i class="fa-solid fa-graduation-cap"></i> Academic Management</a>
                            <a href="{{ url_for('admin_dashboard', section='fees_management') }}"
                                class="nav-link {% if section == 'fees_management' %}active{% endif %}">
                                <i class="fa-solid fa-indian-rupee-sign"></i> Fees Management</a>
                            <a href="{{ url_for('admin_dashboard', section='reports') }}"
                                class="nav-link {% if section == 'reports' %}active{% endif %}">
                                <i class="fa-solid fa-chart-column"></i> Reports</a>
                            <a href="{{ url_for('admin_dashboard', section='settings') }}"
                                class="nav-link {% if section == 'settings' %}active{% endif %}">
                                <i class="fa-solid fa-gears"></i> Settings</a>
                        </div>
                        <div class="nav-secondary">
                            <form method="POST" action="{{ url_for('admin_logout') }}" class="logout-form">
                                <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                <button type="submit" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        <aside class="sidebar">
            <div class="brand">
                <img src="{{ url_for('static', filename='images/logo.png') }}" alt="Scott Christian College logo">
                <div>
                    <h1>Scott Christian College</h1>
                    <p>Student Enrollment System</p>
                </div>
            </div>

            <p class="sidebar-label">ADMIN PANEL</p>

            <nav class="nav-links">
                <div class="nav-main">
                    <div class="nav-group">
                        <div class="nav-parent">
                            <i class="fa-solid fa-house"></i> Dashboard
                        </div>

                        <div class="nav-sub">
                            <a href="{{ url_for('admin_dashboard', section='application') }}"
                                class="nav-link {% if section == 'application' %}active{% endif %}"
                                data-target="application">

                                <i class="fa-regular fa-file-lines"></i>
                                Admission Applications
                            </a>
                        </div>
                    </div>

                    <a href="{{ url_for('admin_dashboard', section='student_admission') }}"
                        class="nav-link {% if section == 'student_admission' %}active{% endif %}"
                        data-target="student_admission">

                        <i class="fa-solid fa-user-plus"></i>
                        Student Admission
                    </a>

                    <a href="{{ url_for('admin_dashboard', section='all_student') }}"
                        class="nav-link {% if section == 'all_student' %}active{% endif %}" data-target="all_student">

                        <i class="fa-solid fa-user-group"></i>
                        All Students
                    </a>
                    <a href="{{ url_for('admin_dashboard', section='college_updates') }}"
                        class="nav-link {% if section == 'college_updates' %}active{% endif %}">
                        <i class="fa-solid fa-bullhorn"></i>
                        College Updates
                    </a>
                    <a href="{{ url_for('admin_dashboard', section='principal_information') }}"
                        class="nav-link {% if section == 'principal_information' %}active{% endif %}">
                        <i class="fa-solid fa-user-tie"></i>
                        Principal Information
                    </a>
                    <a href="{{ url_for('admin_dashboard', section='staff_management') }}"
                        class="nav-link {% if section == 'staff_management' %}active{% endif %}">
                        <i class="fa-solid fa-users-gear"></i>
                        Staff Management
                    </a>
                    <a href="{{ url_for('admin_dashboard', section='department_management') }}"
                        class="nav-link {% if section == 'department_management' %}active{% endif %}">
                        <i class="fa-solid fa-building-columns"></i>
                        Department Management
                    </a>
                    <a href="{{ url_for('admin_dashboard', section='academic_management') }}"
                        class="nav-link {% if section == 'academic_management' %}active{% endif %}">
                        <i class="fa-solid fa-graduation-cap"></i>
                        Academic Management
                    </a>
                    <a href="{{ url_for('admin_dashboard', section='fees_management') }}"
                        class="nav-link {% if section == 'fees_management' %}active{% endif %}">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                        Fees Management
                    </a>
                    <a href="{{ url_for('admin_dashboard', section='reports') }}"
                        class="nav-link {% if section == 'reports' %}active{% endif %}">
                        <i class="fa-solid fa-chart-column"></i>
                        Reports
                    </a>
                    <a href="{{ url_for('admin_dashboard', section='settings') }}"
                        class="nav-link {% if section == 'settings' %}active{% endif %}">
                        <i class="fa-solid fa-gears"></i>
                        Settings
                    </a>
                    <div class="nav-secondary">
                        <form method="POST" action="{{ url_for('admin_logout') }}" class="logout-form">
                            <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                            <button type="submit" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                        </form>
                    </div>
            </nav>

            <div class="sidebar-footer">
                <div>&copy; {{ current_year }} Scott Christian College</div>
                <div>All rights reserved</div>
            </div>
        </aside>

        {% if flashes %}
        <div class="container-fluid flash-messages" role="status">
            {% for flash in flashes %}
            <div class="alert alert-{{ flash.category }}">
                {{ flash.message }}
                {% if flash.setup_link %}
                <div class="setup-link-result">
                    <a href="{{ flash.setup_link }}" target="_blank" rel="noopener">Open one-time student setup page</a>
                    <code>{{ flash.setup_link }}</code>
                </div>
                {% endif %}
            </div>
            {% endfor %}
        </div>
        {% endif %}
        <section id="application" class="content-section {% if section == 'application' %}active-section{% endif %}">
            <main class="main">
                <div class="page-shell">
                    <div class="top-strip">
                        <div class="title-block">
                            <h2>Local Test Applications</h2>
                            <p>Review local development submissions. These are not official college applications.</p>
                        </div>
                        <div class="admin-chip">
                            <i class="fa-solid fa-circle-user"></i>
                            <span>Admin</span>
                        </div>
                    </div>

                    {% if app_env == 'production' %}
                    <div class="alert alert-info">Local test applications are disabled in production. <a href="{{ url_for('college_info_page', page='admissions') }}">Read the local admissions overview</a>.</div>
                    {% else %}
                    <div class="alert alert-warning">This dashboard contains local test submissions only. They are not official college applications. <a href="{{ url_for('college_info_page', page='admissions') }}">Read the local admissions overview</a>.</div>
                    {% endif %}

                    <section class="cards">
                        <article class="stat-card primary">
                            <div class="stat-icon"><i class="fa-regular fa-file"></i></div>
                            <div class="stat-content">
                                <h3>Total Applications</h3>
                                <strong>{{ total_applicant }}</strong>
                                <span>All time</span>
                            </div>
                        </article>

                        <article class="stat-card warning">
                            <div class="stat-icon"><i class="fa-regular fa-clock"></i></div>
                            <div class="stat-content">
                                <h3>Pending Review</h3>
                                <strong>{{ total_pending }}</strong>
                                <span>Awaiting action</span>
                            </div>
                        </article>

                        <article class="stat-card success">
                            <div class="stat-icon"><i class="fa-regular fa-circle-check"></i></div>
                            <div class="stat-content">
                                <h3>Accepted</h3>
                                <strong>{{ total_accepted }}</strong>
                                <span>All time</span>
                            </div>
                        </article>

                        <article class="stat-card danger">
                            <div class="stat-icon"><i class="fa-regular fa-circle-xmark"></i></div>
                            <div class="stat-content">
                                <h3>Rejected</h3>
                                <strong>{{ total_rejected }}</strong>
                                <span>All time</span>
                            </div>
                        </article>
                    </section>

                    <section class="panel">
                        <div class="panel-head">Registered Applicants</div>
                        <div class="panel-body">
                            <form method="GET" action="{{ url_for('admin_dashboard') }}" class="filter-form"
                                id="applicant-filter-form">
                                <input type="hidden" name="section" value="application">
                                <div class="filters">
                                    <div class="field">
                                        <label for="search-app">Search Application</label>
                                        <input id="search-app" class="form-control" type="text"
                                            placeholder="Search by name, email or ID" name="search"
                                            value="{{ search or '' }}">
                                    </div>
                                    <div class="field">
                                        <label for="course">Course Applied</label>

                                        <select id="course" name="department" class="form-control">

                                            <option value="">Select Course</option>

                                            {% for department in departments %}
                                            <option value="{{ department['department_id'] }}" {% if
                                                selected_department==department['department_id']|string %} selected {%
                                                endif %}>
                                                {{ department['department_name'] }}
                                            </option>
                                            {% endfor %}

                                        </select>
                                    </div>
                                    <div class="field">
                                        <label for="status">Status</label>
                                        <select id="status" name="status" class="form-control">
                                            <option value="">All</option>
                                            <option value="PENDING" {% if selected_status=="PENDING" %} selected {%
                                                endif %}>Pending</option>
                                            <option value="ACCEPTED" {% if selected_status=="ACCEPTED" %} selected {%
                                                endif %}>Accepted</option>
                                            <option value="REJECTED" {% if selected_status=="REJECTED" %} selected
                                                {%endif %}>Rejected</option>
                                        </select>
                                    </div>
                                    <div class="filter-btn">
                                        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                                        <button type="button" id="clear-applicant-filter"
                                            class="btn btn-danger btn-sm">Clear</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </section>

                    <section class="panel">
                        <div class="panel-head">Applicant Details</div>
                        <div class="panel-body table-wrap">
                            <table class="table app-table">
                                <thead>
                                    <tr>
                                        <th>Application ID</th>
                                        <th>Student Name</th>
                                        <th>Email</th>
                                        <th>Course</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {% for application in applications %}
                                    <tr>
                                        <td>{{ application.application_id }}</td>
                                        <td>{{ application.student_name }}</td>
                                        <td>{{ application.email }}</td>
                                        <td>{{ application.department_name }}</td>
                                        <td>{{ application.status }}</td>
                                        <td class="action-buttons">
                                            <div class="action-stack">
                                                {% if app_env != 'production' and application.status == 'PENDING' %}
                                                <form method="POST"
                                                    action="{{ url_for('admin_accept_application_page', application_id=application.application_id) }}">
                                                    <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                                    <button type="submit" class="btn btn-success btn-sm">Accept</button>
                                                </form>
                                                <form method="POST"
                                                    action="{{ url_for('admin_reject_application_page', application_id=application.application_id) }}">
                                                    <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                                </form>
                                                {% else %}
                                                {% if application.status == 'PENDING' %}
                                                <span class="text-muted">Local workflow disabled</span>
                                                {% else %}
                                                <span class="text-muted">Decision finalized</span>
                                                {% endif %}
                                                {% endif %}
                                            </div>
                                        </td>
                                    </tr>
                                    {% endfor %}
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </main>
        </section>

        <section id="student_admission"
            class="content-section {% if section == 'student_admission' %}active-section{% endif %}">
            <main class="main">
                <div class="page-shell">
                    <div class="top-strip">
                        <div class="title-block">
                            <h2>Local Admission Test Form</h2>
                            <p>Save a synthetic development submission for the local workflow.</p>
                        </div>
                        <div class="admin-chip">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Admin</span>
                        </div>
                    </div>

                    {% if app_env != 'production' %}
                    <div class="alert alert-warning">Local test workflow only. This does not create an official college application. <a href="{{ url_for('college_info_page', page='admissions') }}">Read the local admissions overview</a>.</div>
                    <div class="admission-form-shell">
                        <article class="admission-form-card">
                            <div class="admission-form-head">
                                <h2 class="text-center">Admission Form</h2>
                            </div>
                            <div class="admission-form-body">
                                <form method="post" action="{{ url_for('admin_student_admission_page') }}">
                                    <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                    <div class="admission-form-grid">
                                        <div class="field">
                                            <label for="student-name">Student Name</label>
                                            <input id="student-name" name="student_name" class="form-control"
                                                type="text" minlength="2" maxlength="100" placeholder="Enter student name" required>
                                        </div>
                                        <div class="field">
                                            <label for="student-dob">Date of Birth</label>
                                            <input id="student-dob" name="dob" class="form-control" type="date"
                                                required>
                                        </div>
                                        <div class="field">
                                            <label for="student-gender">Gender</label>
                                            <select id="student-gender" name="gender" class="form-control" required>
                                                <option value="">Select gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Other">Other</option>
                                                <option value="Prefer not to say">Prefer not to say</option>
                                            </select>
                                        </div>
                                        <div class="field">
                                            <label for="student-department">Department</label>
                                            <select id="student-department" name="department_id" class="form-control"
                                                required>
                                                <option value="">Select department</option>
                                                {% for department in departments %}
                                                <option value="{{ department.department_id }}">{{ department.department_name }}</option>
                                                {% endfor %}
                                            </select>
                                        </div>
                                        <div class="field">
                                            <label for="student-email">Email</label>
                                            <input id="student-email" name="email" class="form-control" type="email"
                                                maxlength="100" placeholder="Enter email address" required>
                                        </div>
                                        <div class="field">
                                            <label for="student-phone">Phone Number</label>
                                            <input id="student-phone" name="phone" class="form-control" type="tel"
                                                maxlength="20" placeholder="Enter phone number" required>
                                        </div>
                                        <div class="field full-width">
                                            <label for="student-address">Address</label>
                                            <textarea id="student-address" name="address" class="form-control"
                                                maxlength="1000" placeholder="Enter address" required></textarea>
                                        </div>
                                    </div>
                                    <div class="admission-form-actions">
                                        <button type="submit" class="btn btn-primary">Submit Admission</button>
                                    </div>
                                </form>
                            </div>
                        </article>
                    </div>
                    {% else %}
                    <div class="alert alert-info">The local test admissions workflow is disabled in production. <a href="{{ url_for('college_info_page', page='admissions') }}">Read the local admissions overview</a>.</div>
                    {% endif %}
                </div>
            </main>
        </section>
        <section id="all_student" class="content-section {% if section == 'all_student' %}active-section{% endif %}">
            <main class="student-main">
                <div class="page-shell">
                    <div class="top-strip">
                        <div class="title-block">
                            <h2>Registered Students</h2>
                            <p>Search and review student records in the configured local database.</p>
                        </div>
                        <div class="admin-chip">
                            <i class="fa-solid fa-address-card"></i>
                            <span>Student Records</span>
                        </div>
                    </div>

                    <section class="panel">
                        <div class="panel-head">Find Student Details</div>
                        <div class="panel-body">
                            <form method="GET" action="{{ url_for('admin_dashboard') }}" class="filter-form"
                                id="student-filter-form">
                                <input type="hidden" name="section" value="all_student">
                                <div class="filters">
                                    <div class="field">
                                        <label for="student-search">Search Student</label>
                                        <input id="student-search" class="form-control" type="text"
                                            name="student_search"
                                            placeholder="Search by student name, student ID or application ID"
                                            value="{{ student_search or '' }}">
                                    </div>
                                    <div class="field">
                                        <label for="student-dept-filter">Department</label>
                                        <select id="student-dept-filter" name="student_department" class="form-control">
                                            <option value="">All Departments</option>
                                            {% for department in student_departments %}
                                            <option value="{{ department.department_id }}" {% if
                                                selected_student_department==department.department_id|string %} selected
                                                {% endif %}>
                                                {{ department.department_name }}
                                            </option>
                                            {% endfor %}
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label for="student-status-filter">Status</label>
                                        <select id="student-status-filter" name="student_status" class="form-control">
                                            <option value="">All</option>
                                            <option value="CONTINUE" {% if selected_student_status=="CONTINUE" %}
                                                selected {% endif %}>Continue</option>
                                            <option value="DISCONTINUE" {% if selected_student_status=="DISCONTINUE" %}
                                                selected {% endif %}>Discontinue</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label for="student-joined-filter">Joined Date</label>
                                        <input id="student-joined-filter" class="form-control" type="date"
                                            name="student_joined_date" value="{{ selected_student_joined_date or '' }}">
                                    </div>
                                    <div class="filter-btn">
                                        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                                        <button type="button" id="clear-student-filter"
                                            class="btn btn-danger btn-sm">Clear</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </section>

                    <section id="student-detail">
                        <div class="students-details">
                            <div class="student-record-head">
                                <div>
                                    <h3>Student Details</h3>
                                </div>
                            </div>
                            <div class="table-wrap">
                                <table class="table app-table">
                                    <thead>
                                        <tr>
                                            <th>Student ID</th>
                                            <th>Application ID</th>
                                            <th>Student Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Status</th>
                                            <th>Joined At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {% if student_records %}
                                        {% for student in student_records %}
                                        <tr>
                                            <td>{{ student.student_id }}</td>
                                            <td>{{ student.app_id }}</td>
                                            <td>{{ student.student_name }}</td>
                                            <td>{{ student.email }}</td>
                                            <td>{{ student.phone }}</td>
                                            <td>{{ student.status }}</td>
                                            <td>{{ student.joined_at }}</td>
                                            <td>
                                                {% if student.status != 'DISCONTINUE' %}
                                                <div class="student-actions">
                                                <button type="button" class="btn btn-success btn-sm student-view-btn"
                                                    data-toggle="modal"
                                                    data-target="#student-view-modal-{{ loop.index }}">
                                                    View
                                                </button>
                                                <a class="btn btn-warning btn-sm student-edit-btn"
                                                    href="{{ url_for('admin_student_edit_page', student_id=student.student_id) }}">
                                                    Edit
                                                </a>
                                                <form method="POST" action="{{ url_for('admin_student_setup_link_page', student_id=student.student_id) }}">
                                                    <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                                    <button type="submit" class="btn btn-default btn-sm">Create setup link</button>
                                                </form>
                                                </div>
                                                {% else %}
                                                <span class="text-muted">No actions available</span>
                                                {% endif %}
                                            </td>
                                        </tr>
                                        {% endfor %}
                                        {% else %}
                                        <tr>
                                            <td colspan="8" class="empty-table-state">No student details found.</td>
                                        </tr>
                                        {% endif %}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </section>

    {% for student in student_records %}
    <div class="modal fade" id="student-view-modal-{{ loop.index }}" tabindex="-1" role="dialog"
        aria-labelledby="student-view-label-{{ loop.index }}">
        <div class="modal-dialog" role="document">
            <div class="modal-content student-modal">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="student-view-label-{{ loop.index }}">Student Information</h4>
                </div>
                <div class="modal-body student-modal-body">
                    <div class="student-modal-grid">
                        <div><strong>Student ID</strong><span>{{ student.student_id }}</span></div>
                        <div><strong>Application ID</strong><span>{{ student.app_id }}</span></div>
                        <div><strong>Student Name</strong><span>{{ student.student_name }}</span></div>
                        <div><strong>Student DOB</strong><span>{{ student.dob }}</span></div>
                        <div><strong>Class No</strong><span>{{ student.class_no }}</span></div>
                        <div><strong>Email</strong><span>{{ student.email }}</span></div>
                        <div><strong>Phone</strong><span>{{ student.phone }}</span></div>
                        <div><strong>Department</strong><span>{{ student.department_name }}</span></div>
                        <div><strong>Status</strong><span>{{ student.status }}</span></div>
                        <div><strong>Joined At</strong><span>{{ student.joined_at }}</span></div>
                        <div class="full-width"><strong>Address</strong><span>{{ student.address }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {% endfor %}

        <section id="college_updates" class="content-section {% if section == 'college_updates' %}active-section{% endif %}">
            <main class="main">
                <div class="page-shell">
                    <div class="top-strip">
                        <div class="title-block">
                            <h2>College News and Updates</h2>
                            <p>Publish result notices, hall tickets and public announcements</p>
                        </div>
                    </div>
                    <section class="panel update-publisher">
                        <div class="panel-head">Publish a new update</div>
                        <div class="panel-body">
                            <form method="POST" action="{{ url_for('college_update_create') }}" class="admission-form-grid">
                                <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                <div class="field">
                                    <label>Update Type</label>
                                    <select name="category" class="form-control">
                                        <option>News</option>
                                        <option>Event</option>
                                        <option>Result</option>
                                        <option>Hall Ticket</option>
                                        <option>Admission</option>
                                        <option>Notice</option>
                                    </select>
                                </div>
                                <div class="field">
                                    <label>Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="Enter update title" required>
                                </div>
                                <div class="field full-width">
                                    <label>Details</label>
                                    <textarea name="details" class="form-control" rows="3" placeholder="Enter announcement details"></textarea>
                                </div>
                                <div class="field full-width">
                                    <label>Download or Notice Link</label>
                                    <input type="url" name="link_url" class="form-control" placeholder="https://example.com/notice.pdf">
                                </div>
                                <div class="field full-width">
                                    <button type="submit" class="btn btn-primary">Publish Update</button>
                                </div>
                            </form>
                        </div>
                    </section>
                    <section class="panel">
                        <div class="panel-head">Published Updates</div>
                        <div class="panel-body update-list">
                            {% for update in college_updates %}
                            <article class="published-update">
                                <div>
                                    <span class="update-category">{{ update.category }}</span>
                                    <h3>{{ update.title }}</h3>
                                    <p>{{ update.details }}</p>
                                    {% if update.link_url %}
                                    <a href="{{ update.link_url }}" target="_blank" rel="noopener">{{ update.link_url }}</a>
                                    {% endif %}
                                </div>
                                <form method="POST" action="{{ url_for('admin_college_update_delete_page', update_id=update.update_id) }}">
                                    <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </article>
                            {% endfor %}
                        </div>
                    </section>
                </div>
            </main>
        </section>

        <section id="principal_information" class="content-section {% if section == 'principal_information' %}active-section{% endif %}">
            <main class="main">
                <div class="page-shell">
                    <div class="top-strip">
                        <div class="title-block">
                            <h2>Principal Information</h2>
                            <p>Manage the principal name, designation, profile and public information</p>
                        </div>
                    </div>
                    <section class="panel">
                        <div class="panel-head">Principal Profile</div>
                        <div class="panel-body">
                            <form method="POST" action="{{ url_for('principal_information_update') }}" class="admission-form-grid">
                                <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                <div class="field">
                                    <label for="principal-name">Principal Name</label>
                                    <input id="principal-name" name="principal_name" class="form-control" maxlength="150" value="{{ principal_information.principal_name }}" required>
                                </div>
                                <div class="field">
                                    <label for="principal-designation">Designation</label>
                                    <input id="principal-designation" name="designation" class="form-control" maxlength="150" value="{{ principal_information.designation }}" required>
                                </div>
                                <div class="field full-width">
                                    <label for="principal-profile">Profile</label>
                                    <textarea id="principal-profile" name="profile" class="form-control" rows="4" maxlength="10000">{{ principal_information.profile }}</textarea>
                                </div>
                                <div class="field full-width">
                                    <label for="principal-information">Information</label>
                                    <textarea id="principal-information" name="information" class="form-control" rows="5" maxlength="10000">{{ principal_information.information }}</textarea>
                                </div>
                                <div class="field full-width">
                                    <button type="submit" class="btn btn-primary">Save Principal Information</button>
                                </div>
                            </form>
                        </div>
                    </section>
                </div>
            </main>
        </section>

        <section id="staff_management" class="content-section {% if section == 'staff_management' %}active-section{% endif %}">
            <main class="main">
                <div class="page-shell">
                    <div class="top-strip">
                        <div class="title-block">
                            <h2>Staff Management</h2>
                            <p>Create, view, edit and deactivate staff accounts</p>
                        </div>
                    </div>
                    <section class="panel">
                        <div class="panel-head">Create Staff Account</div>
                        <div class="panel-body">
                            <form method="POST" action="{{ url_for('staff_account_create') }}" class="admission-form-grid">
                                <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                <div class="field">
                                    <label>Staff Name</label>
                                    <input type="text" name="staff_name" class="form-control" placeholder="Staff member name" maxlength="150" required>
                                </div>
                                <div class="field">
                                    <label>Staff Username</label>
                                    <input type="text" name="staff_username" class="form-control" placeholder="Username" maxlength="100" required>
                                </div>
                                <div class="field full-width">
                                    <label>Password</label>
                                    <input type="password" name="staff_password" class="form-control" placeholder="At least 12 characters" minlength="12" required>
                                </div>
                                <div class="field full-width">
                                    <button type="submit" class="btn btn-primary">Create Staff Account</button>
                                </div>
                            </form>
                        </div>
                    </section>
                    <section class="panel">
                        <div class="panel-head">Staff Accounts</div>
                        <div class="panel-body table-wrap">
                            <table class="table app-table">
                                <thead><tr><th>Name</th><th>Username</th><th>Status</th><th>Actions</th></tr></thead>
                                <tbody>
                                    {% for staff in staff_accounts %}
                                    <tr>
                                        <td>{{ staff.staff_name }}</td>
                                        <td>{{ staff.username }}</td>
                                        <td>{% if staff.is_active == 1 %}Active{% else %}Deactivated{% endif %}</td>
                                        <td>
                                            <div class="action-stack">
                                                <form method="POST" action="{{ url_for('staff_account_update', staff_id=staff.staff_id) }}">
                                                    <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                                    <input type="text" name="staff_name" value="{{ staff.staff_name }}" class="form-control input-sm" maxlength="150" aria-label="Staff name" required>
                                                    <input type="text" name="staff_username" value="{{ staff.username }}" class="form-control input-sm" aria-label="Staff username">
                                                    <button type="submit" class="btn btn-warning btn-sm">Update</button>
                                                </form>
                                                <form method="POST" action="{{ url_for('staff_account_reset_password', staff_id=staff.staff_id) }}">
                                                    <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                                    <input type="password" name="staff_password" class="form-control input-sm" minlength="12" placeholder="New password" required>
                                                    <button type="submit" class="btn btn-default btn-sm">Reset</button>
                                                </form>
                                                {% if staff.is_active == 1 %}
                                                <form method="POST" action="{{ url_for('staff_account_deactivate', staff_id=staff.staff_id) }}">
                                                    <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                                    <button type="submit" class="btn btn-danger btn-sm">Deactivate</button>
                                                </form>
                                                {% else %}
                                                <form method="POST" action="{{ url_for('staff_account_activate', staff_id=staff.staff_id) }}">
                                                    <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                                    <button type="submit" class="btn btn-success btn-sm">Activate</button>
                                                </form>
                                                {% endif %}
                                            </div>
                                        </td>
                                    </tr>
                                    {% endfor %}
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </main>
        </section>

        <section id="department_management" class="content-section {% if section == 'department_management' %}active-section{% endif %}">
            <main class="main">
                <div class="page-shell">
                    <div class="top-strip">
                        <div class="title-block">
                            <h2>Department Management</h2>
                            <p>Create and maintain college departments</p>
                        </div>
                    </div>
                    <section class="panel">
                        <div class="panel-head">Add Department</div>
                        <div class="panel-body">
                            <form method="POST" action="{{ url_for('department_create') }}" class="admission-form-grid">
                                <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                <div class="field">
                                    <label>Department Name</label>
                                    <input type="text" name="department_name" class="form-control" maxlength="100" placeholder="Department name" required>
                                </div>
                                <div class="field">
                                    <button type="submit" class="btn btn-primary">Add Department</button>
                                </div>
                            </form>
                        </div>
                    </section>
                    <section class="panel">
                        <div class="panel-head">Departments</div>
                        <div class="panel-body table-wrap">
                            <table class="table app-table">
                                <thead><tr><th>Department</th><th>Students</th><th>Rename</th></tr></thead>
                                <tbody>
                                    {% for department in department_stats %}
                                    <tr>
                                        <td>{{ department.department_name }}</td>
                                        <td>{{ department.student_count }}</td>
                                        <td>
                                            <form method="POST" action="{{ url_for('department_update', department_id=department.department_id) }}" class="action-stack">
                                                <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                                <input type="text" name="department_name" value="{{ department.department_name }}" class="form-control input-sm" maxlength="100" required>
                                                <button type="submit" class="btn btn-warning btn-sm">Update</button>
                                            </form>
                                        </td>
                                    </tr>
                                    {% endfor %}
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </main>
        </section>

        <section id="academic_management" class="content-section {% if section == 'academic_management' %}active-section{% endif %}">
            <main class="main">
                <div class="page-shell">
                    <div class="top-strip">
                        <div class="title-block">
                            <h2>Academic Management</h2>
                            <p>Review academic programmes and enrolled students</p>
                        </div>
                    </div>
                    <section class="cards">
                        <article class="stat-card primary"><div class="stat-icon"><i class="fa-solid fa-building-columns"></i></div><div class="stat-content"><h3>Departments</h3><strong>{{ total_department }}</strong><span>Configured programmes</span></div></article>
                        <article class="stat-card success"><div class="stat-icon"><i class="fa-solid fa-user-graduate"></i></div><div class="stat-content"><h3>Enrolled Students</h3><strong>{{ total_student }}</strong><span>All student records</span></div></article>
                    </section>
                    <section class="panel">
                        <div class="panel-head">Department and Student Overview</div>
                        <div class="panel-body table-wrap">
                            <table class="table app-table">
                                <thead><tr><th>Department</th><th>Enrolled Students</th></tr></thead>
                                <tbody>
                                    {% for department in department_stats %}
                                    <tr><td>{{ department.department_name }}</td><td>{{ department.student_count }}</td></tr>
                                    {% endfor %}
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </main>
        </section>

        <section id="fees_management" class="content-section {% if section == 'fees_management' %}active-section{% endif %}">
            <main class="main">
                <div class="page-shell">
                    <div class="top-strip">
                        <div class="title-block">
                            <h2>Fees Management</h2>
                            <p>Fee administration overview using the existing college records</p>
                        </div>
                    </div>
                    <section class="panel">
                        <div class="panel-head">Fee Records</div>
                        <div class="panel-body">
                            <div class="alert alert-info">No separate fee table is configured. This page preserves the existing database and prevents duplicate fee data. Current admission and student records remain available through their existing sections.</div>
                            <a class="btn btn-primary" href="{{ url_for('admin_dashboard', section='all_student') }}">Open Student Records</a>
                        </div>
                    </section>
                </div>
            </main>
        </section>

        <section id="reports" class="content-section {% if section == 'reports' %}active-section{% endif %}">
            <main class="main">
                <div class="page-shell">
                    <div class="top-strip">
                        <div class="title-block">
                            <h2>Reports</h2>
                            <p>Administrative summaries from current college records</p>
                        </div>
                    </div>
                    <section class="cards">
                        <article class="stat-card primary"><div class="stat-icon"><i class="fa-regular fa-file"></i></div><div class="stat-content"><h3>Applications</h3><strong>{{ total_applicant }}</strong><span>Total submitted</span></div></article>
                        <article class="stat-card success"><div class="stat-icon"><i class="fa-solid fa-user-graduate"></i></div><div class="stat-content"><h3>Students</h3><strong>{{ total_student }}</strong><span>All student records</span></div></article>
                        <article class="stat-card warning"><div class="stat-icon"><i class="fa-solid fa-building-columns"></i></div><div class="stat-content"><h3>Departments</h3><strong>{{ total_department }}</strong><span>Configured</span></div></article>
                        <article class="stat-card danger"><div class="stat-icon"><i class="fa-solid fa-bullhorn"></i></div><div class="stat-content"><h3>Updates</h3><strong>{{ total_update }}</strong><span>Published</span></div></article>
                    </section>
                </div>
            </main>
        </section>

        <section id="settings" class="content-section {% if section == 'settings' %}active-section{% endif %}">
            <main class="main">
                <div class="page-shell">
                    <div class="top-strip">
                        <div class="title-block">
                            <h2>Reports and Settings</h2>
                            <p>System configuration and database status</p>
                        </div>
                    </div>
                    <section class="panel">
                        <div class="panel-head">Settings Overview</div>
                        <div class="panel-body">
                            <div class="student-modal-grid">
                                <div><strong>Environment</strong><span>{% if app_env == 'production' %}Production{% else %}Development{% endif %}</span></div>
                                <div><strong>Database</strong><span>AWS RDS configuration preserved</span></div>
                                <div><strong>Admin Account</strong><span>{{ admin_username }}</span></div>
                                <div><strong>Content Theme</strong><span>Navy-blue sidebar with blue and white panels</span></div>
                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="{{ url_for('static', filename='js/Script.js') }}?v=20261223b"></script>
</body>

</html>
