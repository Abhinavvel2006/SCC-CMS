<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Portal | Scott Christian College</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="{{ url_for('static', filename='bootstrap-3.3.7-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url_for('static', filename='css/style.css') }}">
</head>
<body class="staff-portal-page">
    <main class="staff-portal-shell">
        <header class="staff-portal-header">
            <img src="{{ url_for('static', filename='images/logo.png') }}" alt="College logo">
            <div>
                <strong>Scott Christian College</strong>
                <span>Staff Portal</span>
            </div>
            <form method="POST" action="{{ url_for('staff_logout') }}">
                <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                <button class="btn btn-default" type="submit">Logout</button>
            </form>
        </header>
        <section class="staff-portal-content">
            <h1>Welcome, {{ staff_name }}</h1>
            <p>Use the portal navigation for your assigned academic and administrative services.</p>
            <div class="row">
                <div class="col-sm-6">
                    <article class="staff-service-card">
                        <span class="glyphicon glyphicon-book"></span>
                        <h3>Academic Services</h3>
                        <p>Departments, programmes and examination resources.</p>
                    </article>
                </div>
                <div class="col-sm-6">
                    <article class="staff-service-card">
                        <span class="glyphicon glyphicon-file"></span>
                        <h3>College Notices</h3>
                        <p>View and circulate published college announcements.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
