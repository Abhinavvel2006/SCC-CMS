<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ page.title }} | Scott Christian College</title>
    <link rel="stylesheet" href="{{ url_for('static', filename='bootstrap-3.3.7-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url_for('static', filename='css/style.css') }}">
</head>
<body class="responsive-content-page">
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <!-- shared-site-navigation -->
    <main class="responsive-page-shell" id="main-content" tabindex="-1">

        <header class="responsive-page-heading">
            <div>
                <span class="responsive-eyebrow">{{ page.eyebrow }}</span>
                <h1>{{ page.title }}</h1>
                <p>{{ page.intro }}</p>
            </div>
        </header>

        <section class="responsive-page-content">
            {% if page.notice %}
            <div class="alert alert-{{ page.notice_type or 'info' }}" role="status">{{ page.notice }}</div>
            {% endif %}

            <div class="row local-content-grid college-info-grid">
                {% for card in page.cards %}
                <div class="col-md-6">
                    <article class="local-info-card">
                        <span class="glyphicon {{ card.icon }}" aria-hidden="true"></span>
                        <h3>{{ card.title }}</h3>
                        {% if card.body %}<p>{{ card.body }}</p>{% endif %}
                    </article>
                </div>
                {% endfor %}
            </div>

            {% if page.action_url %}
            <div class="college-info-actions">
                <a class="btn btn-primary" href="{{ page.action_url }}">{{ page.action_label }}</a>
                {% if page.secondary_url %}<a class="btn btn-default" href="{{ page.secondary_url }}">{{ page.secondary_label }}</a>{% endif %}
                <a class="btn btn-default" href="{{ url_for('index') }}">Return home</a>
            </div>
            {% endif %}
        </section>
    </main>
    <!-- shared-site-footer -->
    <!-- shared-site-navigation-scripts -->
</body>
</html>
