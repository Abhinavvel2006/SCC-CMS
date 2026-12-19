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
    <main class="responsive-page-shell">
        <header class="responsive-page-header">
            <a class="responsive-page-brand" href="{{ url_for('index') }}">
                <img src="{{ url_for('static', filename='images/logo.png') }}" alt="Scott Christian College">
                <span><strong>Scott Christian College</strong><small>College Information</small></span>
            </a>
            <a class="btn btn-default" href="{{ url_for('index') }}">Home</a>
        </header>
        <section class="responsive-page-hero">
            <div><span class="responsive-eyebrow">{{ topic.eyebrow }}</span><h1>{{ topic.title }}</h1><p>{{ topic.summary }}</p></div>
        </section>
        <section class="responsive-page-content">
            <article class="local-info-card official-resource-card">
                <span class="glyphicon glyphicon-bookmark" aria-hidden="true"></span>
                <h2>College information</h2>
                <p>Explore the college information pages available in this local project.</p>
                <a class="btn btn-primary" href="{{ url_for('college_info_page', page='about') }}">Read about the college</a>
            </article>
        </section>
    </main>
</body>
</html>
