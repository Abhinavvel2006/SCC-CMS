<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ desk.title }} | Scott Christian College</title>
    <link rel="stylesheet" href="{{ url_for('static', filename='bootstrap-3.3.7-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url_for('static', filename='css/style.css') }}">
</head>
<body class="responsive-content-page">
    <main class="responsive-page-shell">
        <header class="responsive-page-header">
            <a class="responsive-page-brand" href="{{ url_for('index') }}">
                <img src="{{ url_for('static', filename='images/logo.png') }}" alt="Scott Christian College">
                <span><strong>Scott Christian College</strong><small>College Leadership</small></span>
            </a>
            <a class="btn btn-default" href="{{ url_for('index') }}">Home</a>
        </header>

        <section class="responsive-page-hero">
            <div>
                <span class="responsive-eyebrow">Leadership</span>
                <h1>{{ desk.title }}</h1>
                <p>{{ desk.subtitle }}</p>
            </div>
            <form class="leadership-selector" method="GET" action="{{ url_for('leadership_page') }}">
                <label for="leadership-desk">Select Leadership Desk</label>
                <select id="leadership-desk" name="desk" class="form-control" onchange="this.form.submit()">
                    <option value="principal" {% if selected_desk == 'principal' %}selected{% endif %}>Principal's Desk</option>
                    <option value="chairman" {% if selected_desk == 'chairman' %}selected{% endif %}>Chairman's Desk</option>
                    <option value="bursar" {% if selected_desk == 'bursar' %}selected{% endif %}>Bursar's Desk</option>
                    <option value="iqac-coordinator" {% if selected_desk == 'iqac-coordinator' %}selected{% endif %}>IQAC Coordinator</option>
                </select>
            </form>
        </section>

        <section class="responsive-page-content">
            <article class="desk-profile-card">
                {% if desk.photo %}
                <img class="desk-avatar-photo" src="{{ url_for('static', filename=desk.photo) }}" alt="Portrait of {{ desk.name }}">
                {% else %}
                <div class="desk-avatar">{{ desk.initials }}</div>
                {% endif %}
                <div>
                    <span class="responsive-eyebrow">{{ desk.name }}</span>
                    <h2>{{ desk.title }}</h2>
                    {% if desk.message_paragraphs %}
                    <h3 class="desk-message-heading">Principal's message</h3>
                    <div class="desk-message-copy">
                        {% for paragraph in desk.message_paragraphs %}
                        <p>{{ paragraph }}</p>
                        {% endfor %}
                    </div>
                    {% else %}
                    <p>{{ desk.body }}</p>
                    {% endif %}
                </div>
            </article>
            <a class="btn btn-primary" href="{{ url_for('home_section', section='contact') }}">Contact the college</a>
        </section>
    </main>
</body>
</html>
