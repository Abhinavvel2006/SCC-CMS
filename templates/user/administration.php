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
    <main class="responsive-page-shell administration-page-shell" id="main-content" tabindex="-1">

        <header class="responsive-page-heading">
            <div>
                <span class="responsive-eyebrow">{{ page.eyebrow }}</span>
                <h1>{{ page.title }}</h1>
            </div>
        </header>

        <section class="administration-layout" aria-label="Administration information">
            <nav class="administration-index" aria-label="Administration sections">
                <span class="administration-index-label">Explore</span>
                <h2>Administration</h2>
                {% for area in administration_pages %}
                <a href="{{ url_for('administration_page', section=area.slug) }}" class="administration-index-link{% if selected_section == area.slug %} is-active{% endif %}" {% if selected_section == area.slug %}aria-current="page"{% endif %}>
                    <span class="glyphicon {{ area.icon }}" aria-hidden="true"></span>
                    <span>{{ area.title }}</span>
                </a>
                {% endfor %}
            </nav>

            <div class="administration-content">
                <article class="administration-overview-card">
                    <span class="glyphicon {{ page.icon }}" aria-hidden="true"></span>
                    <span class="responsive-eyebrow">{{ page.eyebrow }}</span>
                    <h2>{{ page.title }}</h2>
                    <p>{{ page.summary }}</p>
                    <div class="administration-detail-grid">
                        {% for detail in page.details %}
                        <section class="administration-detail-card">
                            <span class="glyphicon {{ detail.icon }}" aria-hidden="true"></span>
                            <h3>{{ detail.title }}</h3>
                            <p>{{ detail.body }}</p>
                        </section>
                        {% endfor %}
                    </div>
                    {% if page.diagram %}
                    <section class="administration-organogram" aria-labelledby="organogram-title">
                        <h3 id="organogram-title">Institutional structure</h3>
                        <ol class="organogram-levels">
                            {% for level in page.diagram %}
                            <li><span>{{ level }}</span></li>
                            {% endfor %}
                        </ol>
                    </section>
                    {% endif %}
                    <a class="btn btn-primary" href="{{ url_for('home_section', section='contact') }}">Contact the college</a>
                </article>
            </div>
        </section>
    </main>
    <!-- shared-site-footer -->
    <!-- shared-site-navigation-scripts -->
</body>
</html>
