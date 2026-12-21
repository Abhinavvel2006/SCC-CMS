<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ desk.title }} | Scott Christian College</title>
    <meta name="description" content="{{ seo.description }}">
    <meta name="robots" content="{{ seo.robots }}">
    <link rel="canonical" href="{{ seo.canonical }}">
    <meta property="og:type" content="{{ seo.og_type }}">
    <meta property="og:title" content="{{ seo.title }}">
    <meta property="og:description" content="{{ seo.description }}">
    <meta property="og:url" content="{{ seo.canonical }}">
    <meta property="og:image" content="{{ seo.og_image }}">
    <link rel="stylesheet" href="{{ url_for('static', filename='bootstrap-3.3.7-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url_for('static', filename='css/style.css') }}">
</head>
<body class="responsive-content-page">
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <!-- shared-site-navigation -->
    <main class="responsive-page-shell" id="main-content" tabindex="-1">

        <header class="responsive-page-heading">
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
                    <option value="correspondent" {% if selected_desk == 'correspondent' %}selected{% endif %}>Correspondent's Desk</option>
                    <option value="iqac-coordinator" {% if selected_desk == 'iqac-coordinator' %}selected{% endif %}>IQAC Coordinator</option>
                </select>
            </form>
        </header>

        <section class="responsive-page-content">
            <article class="desk-profile-card">
                {% if desk.photo %}
                <img class="desk-avatar-photo" src="{{ url_for('static', filename=desk.photo) }}" alt="Portrait of {{ desk.name }}">
                {% else %}
                <div class="desk-avatar">{{ desk.initials }}</div>
                {% endif %}
                <div>
                    <span class="responsive-eyebrow">{{ desk.name }}</span>
                    {% if desk.message_paragraphs %}
                    <h2 class="desk-message-heading">Message</h2>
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
            {% if desk.highlights %}
            <section class="leadership-highlights" aria-labelledby="leadership-highlights-title">
                <div class="section-heading">
                    <span class="responsive-eyebrow">A shared mission</span>
                    <h2 id="leadership-highlights-title">Leadership priorities</h2>
                </div>
                <div class="leadership-highlight-grid">
                    {% for highlight in desk.highlights %}
                    <article class="leadership-highlight-card">
                        <span class="glyphicon {{ highlight.icon }}" aria-hidden="true"></span>
                        <h3>{{ highlight.title }}</h3>
                        <p>{{ highlight.body }}</p>
                    </article>
                    {% endfor %}
                </div>
            </section>
            {% endif %}
            <a class="btn btn-primary" href="{{ url_for('home_section', section='contact') }}">Contact the college</a>
        </section>
    </main>
    <!-- shared-site-footer -->
    <!-- shared-site-navigation-scripts -->
</body>
</html>
