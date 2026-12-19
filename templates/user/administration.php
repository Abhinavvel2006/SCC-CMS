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
    <main class="responsive-page-shell">
        <header class="responsive-page-header">
            <a class="responsive-page-brand" href="{{ url_for('index') }}">
                <img src="{{ url_for('static', filename='images/logo.png') }}" alt="Scott Christian College">
                <span><strong>Scott Christian College</strong><small>Administration</small></span>
            </a>
            <a class="btn btn-default" href="{{ url_for('index') }}">Home</a>
        </header>

        <section class="responsive-page-hero">
            <div>
                <span class="responsive-eyebrow">{{ page.eyebrow }}</span>
                <h1>{{ page.title }}</h1>
                <p>{{ page.summary }}</p>
            </div>
            <form class="leadership-selector" method="GET" action="{{ url_for('administration_page') }}">
                <label for="administration-section">Select Administration Area</label>
                <select id="administration-section" name="section" class="form-control" onchange="this.form.submit()">
                    <option value="governing-body" {% if selected_section == 'governing-body' %}selected{% endif %}>Governing Body</option>
                    <option value="academic-council" {% if selected_section == 'academic-council' %}selected{% endif %}>Academic Council</option>
                    <option value="board-of-studies" {% if selected_section == 'board-of-studies' %}selected{% endif %}>Board of Studies</option>
                    <option value="finance-committee" {% if selected_section == 'finance-committee' %}selected{% endif %}>Finance Committee</option>
                    <option value="committees" {% if selected_section == 'committees' %}selected{% endif %}>College Committees</option>
                    <option value="bursar-desk" {% if selected_section == 'bursar-desk' %}selected{% endif %}>Bursar's Desk</option>
                </select>
            </form>
        </section>

        <section class="responsive-page-content">
            <article class="local-info-card official-resource-card">
                <span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span>
                <h2>{{ page.title }}</h2>
                <p>{{ page.summary }}</p>
                <a class="btn btn-primary" href="{{ url_for('home_section', section='contact') }}">Contact the college</a>
            </article>
        </section>
    </main>
</body>
</html>
