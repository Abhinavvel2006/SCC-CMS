<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ url_for('static', filename='css/style.css') }}">
</head>
<body>

    <section id="admin-login">
        <main class="login-main">
            <div class="admin-login-shell">
                <article class="admin-login-card">
                    <div class="admin-login-brand">
                        <img src="{{ url_for('static', filename='images/logo.png') }}" alt="Scott Christian College">
                        <div>
                            <strong>Scott Christian College</strong>
                            <span>Administration Portal</span>
                        </div>
                    </div>
                    <div class="admin-login-head">
                        <h2>Welcome Back</h2>
                        <p>Sign in to manage admissions and student records.</p>
                    </div>
                    <div class="admin-login-body">
                        {% if flashes %}
                        {% for flash in flashes %}
                        <div class="alert alert-{{ flash.category }}" role="status">{{ flash.message }}</div>
                        {% endfor %}
                        {% endif %}
                        <form id="admin-login-form" class="admin-login-form" method="POST" action="{{ url_for('admin_login_page') }}">
                            <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                            <div>
                                <label for="admin-username">
                                    Administrator Username
                                </label>
                                <input
                                    id="admin-username"
                                    name="admin_username"
                                    class="form-control"
                                    type="text"
                                    placeholder="Enter admin username"
                                    required
                                >
                            </div>
                            <div>
                                <label for="admin-password">
                                    Password
                                </label>
                                <input
                                    id="admin-password"
                                    name="admin_password"
                                    class="form-control"
                                    type="password"
                                    placeholder="Enter password"
                                    required
                                >
                            </div>
                            <button type="submit" class="btn btn-primary">
                                Secure Login
                            </button>
                        </form>
                        <a class="admin-login-back" href="{{ url_for('index') }}">&larr; Back to College Website</a>
                    </div>
                </article>
            </div>
        </main>
    </section>
</body>
</html>
