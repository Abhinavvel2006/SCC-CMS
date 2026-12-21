<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ page.title }} | Scott Christian College</title>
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
                <span class="responsive-eyebrow">{{ page.eyebrow }}</span>
                <h1>{{ page.title }}</h1>
                <p>{{ page.intro }}</p>
            </div>
        </header>

        <section class="responsive-page-content">
            {% if page.notice %}
            <div class="alert alert-{{ page.notice_type or 'info' }}" role="status">{{ page.notice }}</div>
            {% endif %}

            {% if page.layout == 'alumni-directory' %}
            <p class="alumni-source-note">Profiles and portraits are drawn from the <a href="{{ page.source_url }}" target="_blank" rel="noopener noreferrer">college's public Notable Alumni directory</a>.</p>
            <div class="row local-content-grid alumni-directory-grid">
                {% for card in page.cards %}
                <div class="col-lg-4 col-sm-6">
                    <article class="local-info-card alumni-profile-card">
                        <div class="alumni-profile-media">
                            {% if card.image %}
                            <img src="{{ url_for('static', filename=card.image) }}" alt="{{ card.image_alt }}" loading="lazy">
                            {% else %}
                            <span class="alumni-profile-placeholder"><span class="glyphicon {{ card.icon }}" aria-hidden="true"></span></span>
                            {% endif %}
                        </div>
                        <p class="alumni-profile-meta">{{ card.meta }}</p>
                        <h2>{{ card.title }}</h2>
                        <p>{{ card.body }}</p>
                    </article>
                </div>
                {% endfor %}
            </div>
            {% else %}
            {% if page.layout == 'photo-gallery' %}
            <div class="row local-content-grid college-gallery-grid">
                {% for card in page.cards %}
                <div class="col-md-6">
                    <article class="college-gallery-card">
                        <div class="college-gallery-media">
                            <img src="{{ url_for('static', filename=card.image) }}" alt="{{ card.image_alt }}" loading="lazy">
                        </div>
                        <div class="college-gallery-copy">
                            <span class="college-gallery-category">{{ card.category_label }}</span>
                            <h3>{{ card.title }}</h3>
                            <p>{{ card.description }}</p>
                        </div>
                    </article>
                </div>
                {% endfor %}
            </div>
            {% else %}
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
            {% endif %}
            {% endif %}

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
