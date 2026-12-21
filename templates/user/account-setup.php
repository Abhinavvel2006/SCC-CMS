<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Set Student Password | Scott Christian College</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="{{ url_for('static', filename='bootstrap-3.3.7-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url_for('static', filename='css/style.css') }}">
</head>
<body class="responsive-content-page">
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <!-- shared-site-navigation -->
    <main class="responsive-page-shell account-setup-shell" id="main-content" tabindex="-1">

        {% if flashes %}
        <div class="account-setup-flashes">
            {% for flash in flashes %}
            <div class="alert alert-{{ flash.category }}" role="status">{{ flash.message }}</div>
            {% endfor %}
        </div>
        {% endif %}

        <section class="responsive-page-content account-setup-card">
            {% if setup_valid %}
            <span class="responsive-eyebrow">First-time setup</span>
            <h1>Set your student password</h1>
            <p>Choose a password with at least 12 characters. This single-use link expires after 24 hours.</p>
            <form method="POST" action="{{ url_for('student_setup_page') }}" class="admission-form-grid">
                <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                <input type="hidden" name="token" value="{{ token }}">
                <div class="field full-width">
                    <label for="setup-password">New password</label>
                    <input id="setup-password" name="password" type="password" class="form-control" minlength="12" autocomplete="new-password" required>
                </div>
                <div class="field full-width">
                    <label for="setup-password-confirm">Confirm password</label>
                    <input id="setup-password-confirm" name="password_confirm" type="password" class="form-control" minlength="12" autocomplete="new-password" required>
                </div>
                <div class="field full-width">
                    <button type="submit" class="btn btn-primary">Save password</button>
                </div>
            </form>
            {% else %}
            <span class="responsive-eyebrow">Setup link unavailable</span>
            <h1>This link cannot be used</h1>
            <p>It may have expired or already been used. Ask the college administrator to create a new student setup link.</p>
            <a class="btn btn-primary" href="{{ url_for('student_login_page') }}">Go to student login</a>
            {% endif %}
        </section>
    </main>
    <!-- shared-site-footer -->
    <!-- shared-site-navigation-scripts -->
</body>
</html>
