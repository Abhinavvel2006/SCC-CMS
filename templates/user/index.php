<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ seo.title }}</title>
    <meta name="description" content="{{ seo.description }}">
    <meta name="robots" content="{{ seo.robots }}">
    <link rel="canonical" href="{{ seo.canonical }}">
    <meta property="og:type" content="{{ seo.og_type }}">
    <meta property="og:title" content="{{ seo.title }}">
    <meta property="og:description" content="{{ seo.description }}">
    <meta property="og:url" content="{{ seo.canonical }}">
    <meta property="og:image" content="{{ seo.og_image }}">
    <meta property="og:site_name" content="Scott Christian College (Autonomous)">
    <meta name="twitter:card" content="summary">
    <link rel="stylesheet" href="{{ url_for('static', filename='bootstrap-3.3.7-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url_for('static', filename='css/style.css') }}">

</head>

<body class="college-public-site" data-app-base="{{ app_base }}" data-home-summary-url="{{ app_base }}/api/home-summary">
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <div class="reference-news-strip">
        <div class="container-fluid">
            <div class="reference-news-label">News:</div>
            <div class="reference-news-link">
                <a href="{{ url_for('college_info_page', page='admissions') }}">Admissions overview and local test form</a>
            </div>
        </div>
    </div>
    <!-- shared-site-navigation -->

    <!-- Chatbot -->
    <div class="chatbot-container">
        <!-- Chatbot Button -->
        <button class="chatbot-button" id="chatbotButton">
            <img src="{{ url_for('static', filename='images/robot.jpg') }}" alt="Chatbot" class="img-rounded">
        </button>
        <!-- Chatbot Window -->
        <div class="chatbot-window" id="chatbotWindow">
            <div class="chatbot-header">
                <div class="chatbot-title">
                    <img src="{{ url_for('static', filename='images/robot.jpg') }}" alt="Robot">
                            <span>College Information</span>
                </div>
                <button class="chatbot-close" id="chatbotClose">
                    &times;
                </button>
            </div>
            <div class="chatbot-messages" id="chatbotMessages">
                <div class="bot-message">
                    Hello! 👋<br>
                    How can I help you?
                </div>
            </div>
            <div class="chatbot-options">
                <button class="chat-option">
                    👤 Registration
                </button>
                <button class="chat-option">
                    📄 Required Documents
                </button>
                <button class="chat-option">
                    🏫 Departments
                </button>
                <button class="chat-option">
                    🔍 Enrollment Status
                </button>
                <button class="chat-option">
                    ❓ Help
                </button>
            </div>
            <div class="chatbot-input-area">
                <input type="text" id="chatbotInput" placeholder="Type your question..." autocomplete="off">
                <button id="chatbotSend" type="button">
                    ➤
                </button>
            </div>
        </div>
    </div>

    {% if flashes %}
    <div class="container flash-messages" role="status">
        {% for flash in flashes %}
        <div class="alert alert-{{ flash.category }}">{{ flash.message }}</div>
        {% endfor %}
    </div>
    {% endif %}

    <!--    main-->
    <div class="main-content" id="main-content" tabindex="-1">
        <section id="home" class="section active-section">
            <div class="container">
                <div class="row home-overview">
                    <div class="col-md-8">
                        <section class="home-welcome-card" aria-labelledby="home-welcome-title">
                            <span class="home-overview-kicker">Established 1893 · Nagercoil</span>
                            <h1 id="home-welcome-title">Welcome to Scott Christian College</h1>
                            <p>Scott Christian College combines its long educational history with a mission centred on learning, student development, and service.</p>
                            <div class="home-overview-actions">
                                <button class="btn btn-primary btn-lg" type="button" onclick="showSection('about')">About the College</button>
                            </div>
                        </section>
                    </div>

                    <div class="col-md-4">
                        <aside class="quick-info-card" aria-labelledby="quick-info-title">
                            <div class="quick-info-card-heading">
                                <span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>
                                <div>
                                    <span class="quick-info-kicker">College snapshot</span>
                                    <h2 id="quick-info-title">Quick Information</h2>
                                </div>
                            </div>
                            <dl class="quick-info-list">
                                <div><dt>Established</dt><dd>1893</dd></div>
                                <div><dt>Affiliated to</dt><dd>Manonmaniam Sundaranar University</dd></div>
                                <div><dt>NAAC accreditation</dt><dd>A+ · CGPA 3.26</dd></div>
                            </dl>
                            <button class="btn btn-primary btn-block" type="button" onclick="showSection('admissions')">Admissions</button>
                        </aside>
                    </div>
                </div>

                <div class="row home-reference-content">
                    <div class="col-md-4">
                        <section class="panel panel-default featured-alumni-panel" aria-labelledby="featured-alumni-title">
                            <div class="panel-heading"><strong id="featured-alumni-title">Notable Alumni</strong></div>
                            <div class="panel-body">
                                <div class="featured-alumni-carousel" data-home-carousel role="region" aria-roledescription="carousel" aria-label="Notable Scott Christian College alumni">
                                    <div class="featured-alumni-stage">
                                        {% for alumnus in featured_alumni %}
                                        <figure class="{{ alumnus.slide_class }}" data-home-carousel-slide aria-roledescription="slide" aria-label="{{ alumnus.slide_label }}" aria-hidden="{{ alumnus.slide_hidden }}">
                                            <img src="{{ url_for('static', filename=alumnus.image) }}" alt="{{ alumnus.image_alt }}" loading="lazy">
                                            <figcaption class="featured-alumni-copy">
                                                <small>Featured alumnus</small>
                                                <h3>{{ alumnus.title }}</h3>
                                                <p class="featured-alumni-meta">{{ alumnus.meta }}</p>
                                                <p>{{ alumnus.body }}</p>
                                            </figcaption>
                                        </figure>
                                        {% endfor %}
                                    </div>
                                    <div class="featured-alumni-controls">
                                        <button class="featured-alumni-arrow" type="button" data-home-carousel-previous aria-label="Previous notable alumnus">
                                            <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                                        </button>
                                        <span class="featured-alumni-status" data-home-carousel-status aria-live="off">1 / 5</span>
                                        <button class="featured-alumni-rotation" type="button" data-home-carousel-rotation aria-label="Pause automatic rotation">
                                            <span class="glyphicon glyphicon-pause" aria-hidden="true"></span>
                                            <span class="sr-only">Pause automatic rotation</span>
                                        </button>
                                        <button class="featured-alumni-arrow" type="button" data-home-carousel-next aria-label="Next notable alumnus">
                                            <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                                        </button>
                                    </div>
                                    <div class="featured-alumni-indicators" role="group" aria-label="Choose a notable alumnus">
                                        {% for alumnus in featured_alumni %}
                                        <button class="{{ alumnus.indicator_class }}" type="button" data-home-carousel-to="{{ alumnus.slide_index }}" aria-label="Show profile {{ alumnus.slide_number }}: {{ alumnus.title }}" aria-current="{{ alumnus.indicator_current }}"></button>
                                        {% endfor %}
                                    </div>
                                </div>
                        </section>
                    </div>

                    <div class="col-md-4">
                        <section class="panel panel-default campus-gallery-panel" aria-labelledby="campus-gallery-title">
                            <div class="panel-body">
                                <div class="campus-gallery-carousel" data-home-carousel role="region" aria-roledescription="carousel" aria-label="Scott Christian College campus photos">
                                    <div class="campus-gallery-stage">
                                        {% for campus_image in campus_gallery_images %}
                                        <figure class="{{ campus_image.slide_class }}" data-home-carousel-slide aria-roledescription="slide" aria-label="{{ campus_image.slide_label }}" aria-hidden="{{ campus_image.slide_hidden }}">
                                            <img src="{{ url_for('static', filename=campus_image.image) }}" alt="{{ campus_image.image_alt }}" {% if not loop.first %}loading="lazy"{% endif %}>
                                        </figure>
                                        {% endfor %}
                                    </div>
                                    <div class="featured-alumni-controls campus-gallery-controls">
                                        <button class="featured-alumni-arrow campus-gallery-arrow" type="button" data-home-carousel-previous aria-label="Previous college image">
                                            <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                                        </button>
                                        <span class="featured-alumni-status campus-gallery-status" data-home-carousel-status aria-live="off">1 / 8</span>
                                        <button class="featured-alumni-rotation campus-gallery-rotation" type="button" data-home-carousel-rotation aria-label="Pause automatic rotation">
                                            <span class="glyphicon glyphicon-pause" aria-hidden="true"></span>
                                            <span class="sr-only">Pause automatic rotation</span>
                                        </button>
                                        <button class="featured-alumni-arrow campus-gallery-arrow" type="button" data-home-carousel-next aria-label="Next college image">
                                            <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                                        </button>
                                    </div>
                                    <div class="featured-alumni-indicators campus-gallery-indicators" role="group" aria-label="Choose a college photo">
                                        {% for campus_image in campus_gallery_images %}
                                        <button class="{{ campus_image.indicator_class }}" type="button" data-home-carousel-to="{{ campus_image.slide_index }}" aria-label="Show college photo {{ campus_image.slide_number }}" aria-current="{{ campus_image.indicator_current }}"></button>
                                        {% endfor %}
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="col-md-4">
                        <div class="panel panel-default reference-events">
                            <div class="panel-heading"><strong>News and Events</strong></div>
                            <div class="panel-body">
                                <div class="reference-events-marquee" id="home-updates" aria-live="polite">
                                    <div class="reference-event">
                                        <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                                        <div>
                                            <small class="update-category">College updates</small>
                                            <h4>Loading college notices…</h4>
                                            <p>The college homepage is ready while current notices load.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="section">
            <div class="container">
                <div class="page-header">
                    <h1>About Scott Christian College</h1>
                    <p class="lead">Our history, educational purpose, and campus.</p>
                </div>

                <div class="about-history-layout">
                    <aside class="about-sidebar" aria-label="College vision and mission">
                        <h2 class="about-sidebar-title">Scott Christian College</h2>

                        <details class="about-detail">
                            <summary>Vision</summary>
                            <div class="about-detail-body">
                                <p>To be a widely respected educational institution that advances social upliftment and transforms lives through education.</p>
                            </div>
                        </details>

                        <details class="about-detail">
                            <summary>Mission</summary>
                            <div class="about-detail-body">
                                <ul>
                                    <li>Teach through innovative learning methods.</li>
                                    <li>Support strong learning outcomes for every student.</li>
                                    <li>Offer relevant curricula and holistic development.</li>
                                    <li>Build partnerships with institutions of excellence.</li>
                                    <li>Develop vocational, life, and professional skills.</li>
                                </ul>
                            </div>
                        </details>

                        <details class="about-detail" open>
                            <summary>Objectives</summary>
                            <div class="about-detail-body">
                                <ul>
                                    <li>Build a culture of self-learning with updated strategies.</li>
                                    <li>Assess learning outcomes and expand applied courses.</li>
                                    <li>Prepare students for careers through guidance and placement training.</li>
                                    <li>Develop creativity, problem-solving, and life skills.</li>
                                </ul>
                            </div>
                        </details>

                        <figure class="about-sidebar-photo">
                            <img src="{{ url_for('static', filename='images/ScottCollegeAdmission2.jpg') }}" alt="Main academic building at Scott Christian College" loading="lazy">
                            <figcaption>College campus</figcaption>
                        </figure>
                        <figure class="about-sidebar-photo">
                            <img src="{{ url_for('static', filename='images/ScottCollegeAdmission1.jpg') }}" alt="Entrance arch at Scott Christian College" loading="lazy">
                            <figcaption>College entrance</figcaption>
                        </figure>
                    </aside>

                    <article class="about-history">
                        <header class="about-history-heading">
                            <span class="about-history-kicker">Institutional history</span>
                            <h2>Scott Christian College (Autonomous), Nagercoil</h2>
                            <p>Affiliated to Manonmaniam Sundaranar University, Tirunelveli</p>
                        </header>
                        <div class="about-history-copy">
                            <p>The college traces its roots to a school established in 1809 at Mylaudy by Rev. William Tobias Ringeltaube, a missionary of the London Missionary Society in South Travancore.</p>
                            <p>In 1893, the school was elevated to a Second Grade College affiliated with the University of Madras. It began with twelve students, led by its first Principal, Rev. Dr. James Duthie. A science block was built between 1908 and 1910, and the library had grown to about 4,000 volumes by 1924.</p>
                            <p>In 1927, G. H. Marsden became Principal. Women students began joining regular batches that year, and compulsory games were introduced for men students. Scott Christian College became the University of Madras's first mofussil college to make physical education compulsory for men and appoint a qualified physical director.</p>
                            <p>After the University of Travancore was established in 1938, the college joined its academic system. Degree courses began in 1950 with Mathematics and History. Chemistry followed in 1952, Economics and Physics in 1954, Zoology in 1956, and Botany in 1966. The degree classes moved to the new campus in 1970–71.</p>
                            <p>Academic programmes continued to expand across arts, science, and commerce. Postgraduate courses began in 1971, and research activity grew from the recognition of Economics as a research centre in 1990 to additional subjects over the following decades.</p>
                            <p>Autonomous status was conferred in April 2005. A separate examination block opened in 2015. Today, Scott Christian College serves students in Nagercoil as an autonomous institution affiliated with Manonmaniam Sundaranar University.</p>
                        </div>
                        <div class="about-current-facts">
                            <span><strong>School founded</strong>1809 · Mylaudy</span>
                            <span><strong>College established</strong>1893</span>
                            <span><strong>Autonomous status</strong>April 2005</span>
                            <span><strong>Accreditation</strong>NAAC A+ · CGPA 3.26</span>
                        </div>
                    </article>
                </div>

                <section class="about-campus-maps" aria-labelledby="campus-maps-heading">
                    <div class="page-header">
                        <h2 id="campus-maps-heading">Campus maps</h2>
                        <p class="lead">Explore the college grounds and the main block floor plans.</p>
                    </div>
                    <div class="about-map-grid">
                        <figure class="about-map-card">
                            <a href="{{ url_for('static', filename='images/SCC-COLLEGE-MAP_1-683x1024.jpg') }}" target="_blank" rel="noopener">
                                <img src="{{ url_for('static', filename='images/SCC-COLLEGE-MAP_1-683x1024.jpg') }}" alt="Scott Christian College campus map with building and facility locations" loading="lazy">
                            </a>
                            <figcaption class="sr-only">Scott Christian College campus map</figcaption>
                        </figure>
                        <figure class="about-map-card">
                            <a href="{{ url_for('static', filename='images/SCC-COLLEGE-MAP_2-683x1024.jpg') }}" target="_blank" rel="noopener">
                                <img src="{{ url_for('static', filename='images/SCC-COLLEGE-MAP_2-683x1024.jpg') }}" alt="Main block ground floor plan with room and department locations" loading="lazy">
                            </a>
                            <figcaption class="sr-only">Main Block ground floor map</figcaption>
                        </figure>
                        <figure class="about-map-card">
                            <a href="{{ url_for('static', filename='images/SCC-COLLEGE-MAP_3-683x1024.jpg') }}" target="_blank" rel="noopener">
                                <img src="{{ url_for('static', filename='images/SCC-COLLEGE-MAP_3-683x1024.jpg') }}" alt="Main block first floor plan with room and department locations" loading="lazy">
                            </a>
                            <figcaption class="sr-only">Main Block first floor map</figcaption>
                        </figure>
                    </div>
                </section>
            </div>
        </section>

        <section id="leadership" class="section">
            <div class="container">
                <div class="page-header">
                    <h1>College Leadership</h1>
                    <p class="lead">Leadership dedicated to academic excellence and holistic student development.</p>
                </div>
                <div class="row leadership-grid">
                    <div class="col-md-6">
                        <article class="panel panel-primary leadership-card">
                            <div class="panel-heading"><strong>Chairman Desk</strong></div>
                            <div class="panel-body">
                                <div class="leadership-avatar">SC</div>
                                <h3>Chairman</h3>
                                <p>This local overview does not include the current officeholder message or records.</p>
                                <a href="{{ url_for('leadership_page', desk='chairman') }}">Chairman’s Desk overview</a>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-6">
                        <article class="panel panel-primary leadership-card">
                            <div class="panel-heading"><strong>Principal Desk</strong></div>
                            <div class="panel-body">
                                <img class="leadership-avatar-photo" src="{{ url_for('static', filename='images/principal-jg-duresh.jpg') }}" alt="Portrait of Dr. J. G. Duresh">
                                <h3>Dr. J. G. Duresh</h3>
                                <p>Principal-in-Charge. Read his message on academic quality, research, ethical formation and social service.</p>
                                <a href="{{ url_for('leadership_page', desk='principal') }}">Read the Principal’s message</a>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section id="administration" class="section">
            <div class="container">
                <div class="page-header">
                    <h1>Administration</h1>
                    <p class="lead">College governance, committees and institutional administration.</p>
                </div>
                <div class="row local-content-grid">
                    <div class="col-md-4"><article class="local-info-card"><span class="glyphicon glyphicon-user"></span><h3>Governing Body</h3><p>Current governance membership is not included in this local overview.</p><a href="{{ url_for('administration_page', section='governing-body') }}">View local overview</a></article></div>
                    <div class="col-md-4"><article class="local-info-card"><span class="glyphicon glyphicon-education"></span><h3>Academic Council</h3><p>Current membership and approved records are not included here.</p><a href="{{ url_for('administration_page', section='academic-council') }}">View local overview</a></article></div>
                    <div class="col-md-4"><article class="local-info-card"><span class="glyphicon glyphicon-list-alt"></span><h3>Board of Studies</h3><p>Current membership and approved records are not included here.</p><a href="{{ url_for('administration_page', section='board-of-studies') }}">View local overview</a></article></div>
                    <div class="col-md-4"><article class="local-info-card"><span class="glyphicon glyphicon-piggy-bank"></span><h3>Finance Committee</h3><p>Current membership and approved records are not included here.</p><a href="{{ url_for('administration_page', section='finance-committee') }}">View local overview</a></article></div>
                    <div class="col-md-4"><article class="local-info-card"><span class="glyphicon glyphicon-ok-circle"></span><h3>College Committees</h3><p>Committee membership and documents are not included in this local overview.</p><a href="{{ url_for('administration_page', section='committees') }}">View local overview</a></article></div>
                    <div class="col-md-4"><article class="local-info-card"><span class="glyphicon glyphicon-briefcase"></span><h3>Bursar’s Desk</h3><p>Current officeholder information is not included in this local overview.</p><a href="{{ url_for('administration_page', section='bursar-desk') }}">View local overview</a></article></div>
                </div>
            </div>
        </section>

        <section id="research" class="section">
            <div class="container">
                <div class="page-header">
                    <h1>Research and Innovation</h1>
                    <p class="lead">Research projects, laboratories and innovation activities.</p>
                </div>
                <div class="row">
                    <div class="col-md-7">
                        <div class="panel panel-primary"><div class="panel-heading"><strong>Research at Scott</strong></div><div class="panel-body"><p>Research structure is summarized locally. Project records and current notices are not connected to this app.</p></div></div>
                        <a class="btn btn-primary" href="{{ url_for('college_info_page', page='research') }}">Read the research overview</a>
                    </div>
                    <div class="col-md-5">
                        <div class="panel panel-default"><div class="panel-heading"><strong>Research Resources</strong></div><ul class="list-group"><li class="list-group-item"><a href="{{ url_for('college_info_page', page='research') }}">Research and Development</a></li><li class="list-group-item"><a href="{{ url_for('college_info_page', page='departments') }}">Department pages</a></li></ul></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="calendar" class="section">
            <div class="container">
                <div class="page-header"><h1>Academic Calendar</h1></div>
                <div class="panel panel-primary"><div class="panel-heading"><strong>Academic Calendar</strong></div><div class="panel-body"><p>Current semester dates have not been added to this local project.</p><a class="btn btn-primary" href="{{ url_for('college_info_page', page='academic-calendar') }}">Open local calendar page</a></div></div>
            </div>
        </section>

        <section id="examinations" class="section">
            <div class="container">
                <div class="page-header"><h1>Examinations</h1><p class="lead">Results, hall tickets, question papers and examination information.</p></div>
                <div class="panel panel-primary"><div class="panel-body"><p>Current results, hall tickets, and examination notices are not connected to this local project.</p><a class="btn btn-primary" href="{{ url_for('college_info_page', page='examinations') }}">Open local examination page</a></div></div>
            </div>
        </section>

        <section id="admissions" class="section">
            <div class="container">
                <div class="page-header">
                    <h1>Admissions</h1>
                    <p class="lead">Review the local admissions overview and programme summaries.</p>
                </div>

                <div class="alert alert-info">
                    <strong>Admissions overview.</strong> Current criteria, fees, and application dates are not available in this local project.
                    <a href="{{ url_for('college_info_page', page='admissions') }}">Read the local admissions information</a>.
                </div>
                {% if app_env != 'production' %}
                <div class="alert alert-warning local-test-notice">
                    <strong>Local test workflow.</strong> Submissions here are saved only to this development database.
                    They are not official college applications.
                </div>
                {% endif %}

                {% if app_env == 'production' %}
                <div class="panel panel-default">
                    <div class="panel-body">
                        <p>The local test application form is disabled in production.</p>
                        <a class="btn btn-primary" href="{{ url_for('college_info_page', page='admissions') }}">Read admissions overview</a>
                    </div>
                </div>
                {% else %}
                <div class="row admission-layout">
                    <div class="col-lg-5 col-md-5">
                        <div class="panel panel-default admission-gallery">
                            <div class="panel-heading">
                                <strong>Campus Highlights</strong>
                            </div>
                            <div class="panel-body">
                                <p class="admission-gallery-copy">Explore the college atmosphere before you complete the
                                    application form.</p>
                                <div class="row admission-gallery-row">
                                    <div class="col-sm-6 col-md-12">
                                        <div class="admission-image-card">
                                            <img src="{{ url_for('static', filename='images/ScottCollegeAdmission1.jpg') }}"
                                                alt="Scott Christian College entrance">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-12">
                                        <div class="admission-image-card">
                                            <img src="{{ url_for('static', filename='images/ScottCollegeAdmission2.jpg') }}"
                                                alt="Scott Christian College campus building">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7 col-md-7">
                        <div class="panel panel-primary admission-form-panel">
                            <div class="panel-heading">
                                <h3 class="panel-title"><strong>Local application test form</strong></h3>
                            </div>

                            <div class="panel-body">
                                <form action="{{ url_for('admission') }}" method="POST" class="admission-form">
                                    <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="applicant-name">Student Name</label>
                                                <input type="text" name="student_name" class="form-control"
                                                    id="applicant-name" minlength="2" maxlength="100" placeholder="Enter student name" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="applicant-dob">Date of Birth</label>
                                                <input type="date" id="applicant-dob" name="dob" class="form-control" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="applicant-gender">Gender</label>
                                                <select id="applicant-gender" name="gender" class="form-control" required>
                                                    <option value="">Choose an option</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                    <option value="Other">Other</option>
                                                    <option value="Prefer not to say">Prefer not to say</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="applicant-department">Department / programme</label>
                                                <select id="applicant-department" name="department_id" class="form-control" required>
                                                    <option value="">Choose a programme</option>
                                                    {% for department in departments %}
                                                    <option value="{{ department.department_id }}">{{ department.department_name }}</option>
                                                    {% endfor %}
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="applicant-phone">Phone Number</label>
                                                <input type="tel" id="applicant-phone" name="phone" class="form-control"
                                                    maxlength="20" placeholder="Enter phone number" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="applicant-email">Email</label>
                                        <input type="email" id="applicant-email" name="email" class="form-control" maxlength="100"
                                            placeholder="student@example.com" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Address</label>
                                        <textarea name="address" rows="3" class="form-control"
                                            placeholder="Enter address"></textarea>
                                    </div>

                                    <div class="admission-form-actions">
                                        <button type="submit" class="btn btn-success btn-lg"><span
                                                class="glyphicon glyphicon-ok"></span> Save test application</button>
                                        <button type="reset" class="btn btn-default btn-lg">Reset</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                {% endif %}
            </div>
        </section>

        <section id="programs" class="section">
            <div class="container">
                <div class="page-header">
                    <h1>Programmes and Departments</h1>
                    <p class="lead">Explore local programme and department summaries. Current eligibility details are not included.</p>
                </div>
                <div class="row program-grid">
                    <div class="col-md-6">
                        <article class="local-info-card">
                            <span class="glyphicon glyphicon-education"></span>
                            <h2>Programmes Offered</h2>
                            <p>Browse programme areas summarized from the public college directory.</p>
                            <a class="btn btn-primary" href="{{ url_for('college_info_page', page='programmes') }}">Browse local programmes</a>
                        </article>
                    </div>
                    <div class="col-md-6">
                        <article class="local-info-card">
                            <span class="glyphicon glyphicon-book"></span>
                            <h2>Departments</h2>
                            <p>Explore the department names listed in the public college directory.</p>
                            <a class="btn btn-primary" href="{{ url_for('college_info_page', page='departments') }}">Browse departments</a>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section id="login" class="section">
            <div class="container">
                <div class="portal-login-heading text-center">
                    <span class="portal-eyebrow">Secure College Portal</span>
                    <h1>Choose Your Login</h1>
                    <p>Access the student or staff portal.</p>
                </div>
                <div class="row portal-login-grid">
                    <div class="col-md-6">
                        <div class="panel panel-primary login-panel">
                            <div class="panel-heading text-center">
                                <h3 class="panel-title">Student Portal Login</h3>
                            </div>
                            <div class="panel-body">
                                <form method="POST" action="{{ url_for('student_login_page') }}">
                                    <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                    <div class="form-group">
                                        <label>Username</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><span
                                                    class="glyphicon glyphicon-user"></span></span>
                                            <input type="text" class="form-control" placeholder="Student ID"
                                                name="username" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Password</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><span
                                                    class="glyphicon glyphicon-lock"></span></span>
                                            <input type="password" class="form-control"
                                                placeholder="Enter your password" name="password" autocomplete="current-password" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="panel panel-primary login-panel staff-login-panel">
                            <div class="panel-heading text-center">
                                <h3 class="panel-title">Staff Portal Login</h3>
                            </div>
                            <div class="panel-body">
                                <form method="POST" action="{{ url_for('staff_login_page') }}">
                                    <input type="hidden" name="_csrf_token" value="{{ csrf_token }}">
                                    <div class="form-group">
                                        <label>Staff Username</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="glyphicon glyphicon-briefcase"></span></span>
                                            <input type="text" class="form-control" placeholder="Staff username"
                                                name="staff_username" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Password</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="glyphicon glyphicon-lock"></span></span>
                                            <input type="password" class="form-control" placeholder="Password"
                                                name="staff_password" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-block">Staff Login</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="section">
            <div class="container">
                <div class="page-header">
                    <h1>Contact Us</h1>
                </div>
                <div class="page-body">
                    <p style="font-weight: bold; font-size: 30px; text-align: center;">Visit our College</p>
                    <p style="text-align: center; margin: 30px 0; padding: 10px 0; font-size: 16px;">Scott Christian College is an autonomous, co-educational, arts and science college in Nagercoil, Tamil Nadu Run by the Diocese of Kanyakumari of the Church of South India, the college is affiliated with Manonmaniam Sundaranar University, Tirunelveli. The college is located on K.P. Road in Parvathipuram, Nagercoil, Tamil Nadu - 629003.</p>
                </div>
                <div class="row">
                    <div class="col-md-5">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h3 class="panel-title">Contact Information</h3>
                            </div>
                            <div class="panel-body">
                                <p><span class="glyphicon glyphicon-map-marker"></span> <strong>Address</strong><br>K.P
                                    Road, Parvathipuram, Nagercoil, Tamil Nadu - 629003</p>
                                <hr>
                                <p><span class="glyphicon glyphicon-envelope"></span>
                                    <strong>Email</strong><br><a href="mailto:sccprincipal@yahoo.com">sccprincipal@yahoo.com</a>
                                </p>
                                <hr>
                                <p><span class="glyphicon glyphicon-phone"></span> <strong>Phone</strong><br><a href="tel:+914652235240">04652-235240</a></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="panel panel-default">
                            <div class="panel-body map-container">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6641.708679165825!2d77.40793478764283!3d8.184251099628028!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b04f0c5a1031095%3A0xde3a26e07bc3d173!2sScott%20Christian%20College%2C%20Nagercoil!5e0!3m2!1sen!2sin!4v1786543693644!5m2!1sen!2sin"
                                    width="100%" height="350" style="border:0;" allowfullscreen=""
                                    loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- shared-site-footer -->
    <!-- shared-site-navigation-scripts -->
    <script src="{{ url_for('static', filename='js/Script.js') }}"></script>
    <script src="{{ url_for('static', filename='js/home-carousel.js') }}" defer></script>
</body>

</html>
