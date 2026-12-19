<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page Not Found | Scott Christian College</title>
    <link rel="stylesheet" href="{{ url_for('static', filename='css/style.css') }}">
</head>
<body class="responsive-content-page">
    <main class="responsive-page-shell">
        <section class="responsive-page-content">
            <span class="responsive-eyebrow">404</span>
            <h1>Page not found</h1>
            <p>The page may have moved, or the address may be incorrect.</p>
            <a class="btn btn-primary" href="{{ url_for('index') }}">Return to the college home page</a>
        </section>
    </main>
</body>
</html>
