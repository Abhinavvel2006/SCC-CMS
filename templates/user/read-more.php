<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ topic.title }} | Scott Christian College</title>
    <link rel="stylesheet" href="{{ url_for('static', filename='bootstrap-3.3.7-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url_for('static', filename='css/style.css') }}">
</head>
<body class="responsive-content-page">
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <!-- shared-site-navigation -->
    <main class="responsive-page-shell" id="main-content" tabindex="-1">
        <header class="responsive-page-heading">
            <div><span class="responsive-eyebrow">{{ topic.eyebrow }}</span><h1>{{ topic.title }}</h1><p>{{ topic.summary }}</p></div>
        </header>
        <section class="responsive-page-content">
            <article class="local-info-card official-resource-card">
                <span class="glyphicon glyphicon-bookmark" aria-hidden="true"></span>
                <h2>College information</h2>
                <p>Explore the college information pages available in this local project.</p>
                <a class="btn btn-primary" href="{{ url_for('college_info_page', page='about') }}">Read about the college</a>
            </article>
        </section>
    </main>
    <!-- shared-site-footer -->
    <!-- shared-site-navigation-scripts -->
</body>
</html>
