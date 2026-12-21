<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login | Scott Christian College</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="{{ url_for('static', filename='bootstrap-3.3.7-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url_for('static', filename='css/style.css') }}">
</head>
<body class="role-login-page staff-role-login">
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <!-- shared-site-navigation -->
    <main class="role-login-shell" id="main-content" tabindex="-1">
        <a class="role-login-brand" href="{{ url_for('index') }}">
            <img src="{{ url_for('static', filename='images/logo.png') }}" alt="Scott Christian College">
            <span>
                <strong>Scott Christian College</strong>
                <small>Staff Portal</small>
            </span>
        </a>
        <article class="role-login-card">
            <div class="role-login-icon"><span class="glyphicon glyphicon-briefcase"></span></div>
            <h1>Staff Login</h1>
            <p>Sign in to access staff resources and college services.</p>
            {% if flashes %}
            {% for flash in flashes %}
            <div class="alert alert-{{ flash.category }}">{{ flash.message }}</div>
            {% endfor %}
            {% endif %}
            <form method="POST" action="{{ url_for('staff_login_page') }}">
                <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                <div class="form-group">
                    <label for="staff-username">Staff Username</label>
                    <input id="staff-username" type="text" name="staff_username" class="form-control"
                        placeholder="Enter staff username" autocomplete="username" required>
                </div>
                <div class="form-group">
                    <label for="staff-password">Password</label>
                    <input id="staff-password" type="password" name="staff_password" class="form-control"
                        placeholder="Enter password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Sign in to Staff Portal</button>
            </form>
            <a class="role-login-back" href="{{ url_for('index') }}">&larr; Back to College Website</a>
        </article>
    </main>
    <!-- shared-site-footer -->
    <!-- shared-site-navigation-scripts -->
</body>
</html>
