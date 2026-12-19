<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Enrollment System</title>
    <link rel="stylesheet" href="{{ url_for('static', filename='bootstrap-3.3.7-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url_for('static', filename='css/style.css') }}">

</head>

<body>
    <div class="reference-news-strip">
        <div class="container-fluid">
            <div class="reference-news-label">News:</div>
            <div class="reference-news-link">
                <a href="#admissions" onclick="showSection('admissions')">Admissions Open for 2026-2027 - Apply Today</a>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-inverse">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#mainNavbar">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>

                <div class="college-header-bar">
                    <a class="navbar-brand college-brand" href="#" onclick="showSection('home'); return false;">
                        <img src="{{ url_for('static', filename='images/logo.png') }}" alt="College Logo">
                        <span>
                            <strong>Scott Christian College</strong>
                            <small>Student Enrollment System</small>
                            <em>Affiliated to Manonmaniam Sundaranar University, Tirunelveli</em>
                        </span>
                    </a>

                    <div class="college-header-meta">
                        <div class="college-header-item">
                            <span class="glyphicon glyphicon-earphone"></span>
                            <div>
                                <strong>Contact</strong>
                                <small>+91 9586157231</small>
                            </div>
                        </div>
                        <div class="college-header-item">
                            <img src="{{ url_for('static', filename='images/NAAC.png') }}" alt="NAAC Accreditation" width="50px" height="50px">
                            <div>
                                <strong>NAAC Accreditation: A+</strong>
                                <small>CGPA: 3.26</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="#home" onclick="showSection('home')"><span class="glyphicon glyphicon-home"></span>
                            Home</a></li>
                    <li><a href="#about" onclick="showSection('about')">About Us</a></li>
                    <li><a href="#leadership" onclick="showSection('leadership')">Leadership</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Administration <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li><a href="#administration" onclick="showSection('administration')">Governing Body</a></li>
                            <li><a href="#administration" onclick="showSection('administration')">Academic Council</a></li>
                            <li><a href="#administration" onclick="showSection('administration')">Board of Studies</a></li>
                            <li><a href="#administration" onclick="showSection('administration')">Finance Committee</a></li>
                            <li><a href="#administration" onclick="showSection('administration')">Committees</a></li>
                            <li><a href="#administration" onclick="showSection('administration')">Bursar's Desk</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Academics <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li><a href="#programs" onclick="showSection('programs')">Programmes</a></li>
                            <li><a href="#programs" onclick="showSection('programs')">Departments</a></li>
                            <li><a href="#research" onclick="showSection('research')">Research</a></li>
                            <li><a href="#calendar" onclick="showSection('calendar')">Academic Calendar</a></li>
                        </ul>
                    </li>
                    <li><a href="#admissions" onclick="showSection('admissions')">Admissions</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Examinations <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li><a href="#examinations" onclick="showSection('examinations')">Results</a></li>
                            <li><a href="#examinations" onclick="showSection('examinations')">Hall Tickets & Notices</a></li>
                            <li><a href="#examinations" onclick="showSection('examinations')">Old Question Papers</a></li>
                            <li><a href="#examinations" onclick="showSection('examinations')">Examination Statutes</a></li>
                        </ul>
                    </li>
                    <li><a href="/student-login">Student Login</a></li>
                    <li><a href="/staff-login">Staff Login</a></li>
                    <li><a href="#contact" onclick="showSection('contact')">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!--    banner-->
    <div class="college-banner">
        <div class="container text-center">
            <h2>Shaping Careers <br>Building Futures<br></h2>
            <p>Admissions Open for 2026-2027 - Apply Today</p>
            <button class="btn btn-primary" onclick="showSection('admissions')">Apply Now</button>
        </div>
    </div>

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
                    <span>Enrollment Assistant</span>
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

    <!--    main-->
    <div class="main-content">
        <section id="home" class="section active-section">
            <div class="container">
                <div class="panel panel-default">
                    <div class="panel-heading text-center">
                        <h3 class="panel-title"><strong>Campus Gallery</strong></h3>
                    </div>

                    <div class="panel-body">
                        <div id="homeCarousel" class="carousel slide" data-ride="carousel">
                            <ol class="carousel-indicators">
                                <li data-target="#homeCarousel" data-slide-to="0" class="active"></li>
                                <li data-target="#homeCarousel" data-slide-to="1"></li>
                                <li data-target="#homeCarousel" data-slide-to="2"></li>
                                <li data-target="#homeCarousel" data-slide-to="3"></li>
                                <li data-target="#homeCarousel" data-slide-to="4"></li>
                                <li data-target="#homeCarousel" data-slide-to="5"></li>
                            </ol>

                            <div class="carousel-inner">
                                <div class="item active">
                                    <img src="{{ url_for('static', filename='images/campus-event-1.jpg') }}" alt="College campus event">
                                </div>
                                <div class="item">
                                    <img src="{{ url_for('static', filename='images/campus-event-2.jpg') }}" alt="Campus programme">
                                </div>
                                <div class="item">
                                    <img src="{{ url_for('static', filename='images/campus-event-3.jpg') }}" alt="College ceremony">
                                </div>
                                <div class="item">
                                    <img src="{{ url_for('static', filename='images/campus-event-4.jpg') }}" alt="College gathering">
                                </div>
                                <div class="item">
                                    <img src="{{ url_for('static', filename='images/campus-event-5.jpg') }}" alt="Campus activity">
                                </div>
                                <div class="item">
                                    <img src="{{ url_for('static', filename='images/campus-event-6.jpg') }}" alt="Graduation event">
                                </div>
                            </div>

                            <a class="left carousel-control" href="#homeCarousel" data-slide="prev">
                                <span class="glyphicon glyphicon-chevron-left"></span>
                            </a>
                            <a class="right carousel-control" href="#homeCarousel" data-slide="next">
                                <span class="glyphicon glyphicon-chevron-right"></span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row home-overview">
                    <div class="col-md-8">
                        <div class="jumbotron welcome-box">
                            <h2>Welcome to Scott Christian College</h2>
                            <p>Empowering the next generation of leaders, engineers, and innovators through world-class
                                education and research opportunities.</p>
                            <p><button class="btn btn-primary btn-lg" onclick="showSection('about')">Learn More</button>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h3 class="panel-title">Quick Information</h3>
                            </div>
                            <div class="panel-body">
                                <p><strong>Established:</strong> 1893</p>
                                <p><strong>Students:</strong> 4,500+</p>
                                <p><strong>Faculty:</strong> 220+</p>
                                <p><strong>Campus:</strong> 43 Acres</p>
                                <button class="btn btn-primary btn-block"
                                    onclick="showSection('admissions')">Admissions</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row home-reference-content">
                    <div class="col-md-4">
                        <div class="panel panel-default reference-alumni">
                            <div class="panel-heading"><strong>Notable Alumni</strong></div>
                            <div class="panel-body">
                                <article class="alumni-feature">
                                    <div class="alumni-avatar">ER</div>
                                    <div>
                                        <h4>Sri. E. Jacob R. Daniel</h4>
                                        <p>Retired Judge and distinguished Scott Christian College alumnus.</p>
                                    </div>
                                </article>
                                <article class="alumni-feature">
                                    <div class="alumni-avatar">BJ</div>
                                    <div>
                                        <h4>Dr. B. Ajayan Vinu</h4>
                                        <p>Professor, University of Newcastle, Australia.</p>
                                    </div>
                                </article>
                                <article class="alumni-feature">
                                    <div class="alumni-avatar">RR</div>
                                    <div>
                                        <h4>Sri. Ranjan Roy Daniel</h4>
                                        <p>Indian physicist and former Director, Tata Institute of Fundamental Research.</p>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="panel panel-default reference-events">
                            <div class="panel-heading"><strong>News and Events</strong></div>
                            <div class="panel-body">
                                <div class="reference-events-marquee">
                                    {% if college_updates %}
                                    {% for update in college_updates %}
                                    <div class="reference-event">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                        <div>
                                            <small class="update-category">{{ update.category }}</small>
                                            <h4>{{ update.title }}</h4>
                                            <p>{{ update.details }}</p>
                                            {% if update.link_url %}
                                            <a href="{{ update.link_url }}" target="_blank" rel="noopener">Open Notice</a>
                                            {% endif %}
                                        </div>
                                    </div>
                                    {% endfor %}
                                    {% else %}
                                    <div class="reference-event">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                        <div>
                                            <small class="update-category">Admissions</small>
                                            <h4>Admissions 2026-2027</h4>
                                            <p>Applications are open for undergraduate and postgraduate programmes.</p>
                                            <a href="#admissions" onclick="showSection('admissions')">View admission details</a>
                                        </div>
                                    </div>
                                    <div class="reference-event">
                                        <span class="glyphicon glyphicon-book"></span>
                                        <div>
                                            <small class="update-category">Event</small>
                                            <h4>Academic Seminar</h4>
                                            <p>Academic seminars and student-focused programmes are conducted throughout the year.</p>
                                        </div>
                                    </div>
                                    {% endif %}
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
                    <h1>About Institution</h1>
                </div>

                <div class="panel panel-primary">
                    <div class="panel-body">
                        <p>Founded in 1893, Scott Christian College has a rich tradition of academic excellence,
                            holistic student development, and cutting-edge technological research.</p>
                        <hr>
                        <h3>Vision</h3>
                        <p>Its mission focuses on imparting innovative knowledge, holistic development through dynamic
                            curricula, outcome-based education, skill enhancement, and shaping morally upright, socially
                            responsible individuals.</p>

                        <h3>Mission</h3>
                        <p>To provide industry-relevant education, foster innovation and research, and nurture socially
                            responsible graduates equipped to solve real-world challenges.</p>

                        <h3>Motto</h3>
                        <blockquote>The Truth Shall Make You Free</blockquote>
                    </div>
                </div>

                <div class="row program-grid">
                    <div class="col-md-6">
                        <div class="panel panel-default">
                            <div class="panel-heading"><strong>College Details</strong></div>
                            <ul class="list-group">
                                <li class="list-group-item"><strong>Established:</strong> 1893</li>
                                <li class="list-group-item"><strong>Affiliation:</strong> Manonmaniam Sundaranar
                                    University</li>
                                <li class="list-group-item"><strong>Accreditation:</strong> NAAC A+ Grade</li>
                                <li class="list-group-item"><strong>Campus Area:</strong> 43 Acres</li>
                                <li class="list-group-item"><strong>Total Students:</strong> 4,500+</li>
                                <li class="list-group-item"><strong>Faculty Members:</strong> 220+</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="panel panel-default">
                            <div class="panel-heading"><strong>Campus Facilities</strong></div>
                            <ul class="list-group">
                                <li class="list-group-item">Central Library</li>
                                <li class="list-group-item">Computer & Electronics Labs</li>
                                <li class="list-group-item">Hostel Accommodation</li>
                                <li class="list-group-item">Sports Complex</li>
                                <li class="list-group-item">Auditorium and Seminar Halls</li>
                                <li class="list-group-item">Wi-Fi Enabled Campus</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button class="btn btn-primary program-btn" onclick="showSection('programs')">View Programs</button>
                </div>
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
                                <p>Guiding the institution with a vision rooted in Christian values, academic
                                    responsibility, social service, and the continuous advancement of higher education.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-6">
                        <article class="panel panel-primary leadership-card">
                            <div class="panel-heading"><strong>Principal Desk</strong></div>
                            <div class="panel-body">
                                <div class="leadership-avatar">SP</div>
                                <h3>Principal</h3>
                                <p>Committed to creating an inclusive learning environment, empowering faculty,
                                    strengthening research, and preparing students for responsible leadership.</p>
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
                    <div class="col-md-4"><article class="local-info-card"><span class="glyphicon glyphicon-user"></span><h3>Governing Body</h3><p>Institutional oversight and policy direction.</p></article></div>
                    <div class="col-md-4"><article class="local-info-card"><span class="glyphicon glyphicon-education"></span><h3>Academic Council</h3><p>Academic standards, curricula and programme governance.</p></article></div>
                    <div class="col-md-4"><article class="local-info-card"><span class="glyphicon glyphicon-list-alt"></span><h3>Board of Studies</h3><p>Department-level syllabus and academic planning.</p></article></div>
                    <div class="col-md-4"><article class="local-info-card"><span class="glyphicon glyphicon-piggy-bank"></span><h3>Finance Committee</h3><p>Budget planning, accounts and financial controls.</p></article></div>
                    <div class="col-md-4"><article class="local-info-card"><span class="glyphicon glyphicon-ok-circle"></span><h3>College Committees</h3><p>Grievance, anti-ragging, internal complaints and student support.</p></article></div>
                    <div class="col-md-4"><article class="local-info-card"><span class="glyphicon glyphicon-briefcase"></span><h3>Bursar's Desk</h3><p>Student fee and bursary administration.</p></article></div>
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
                        <div class="panel panel-primary"><div class="panel-heading"><strong>Research at Scott</strong></div><div class="panel-body"><p>Explore departmental research, funded projects, postgraduate study and innovation-led learning in a supportive academic environment.</p></div></div>
                    </div>
                    <div class="col-md-5">
                        <div class="panel panel-default"><div class="panel-heading"><strong>Research Resources</strong></div><ul class="list-group"><li class="list-group-item">Research laboratories</li><li class="list-group-item">Department projects</li><li class="list-group-item">Institution innovation activities</li><li class="list-group-item">Academic collaborations</li></ul></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="calendar" class="section">
            <div class="container">
                <div class="page-header"><h1>Academic Calendar</h1></div>
                <div class="panel panel-primary"><div class="panel-heading"><strong>Academic Year 2026-2027</strong></div><div class="panel-body"><p>For semester dates, examination schedules and holidays, refer to notices published by the College Office and the latest update posted on the CMS home page.</p><button class="btn btn-primary" onclick="showSection('home')">View Latest Notices</button></div></div>
            </div>
        </section>

        <section id="examinations" class="section">
            <div class="container">
                <div class="page-header"><h1>Examinations</h1><p class="lead">Results, hall tickets, question papers and examination information.</p></div>
                <div class="row local-content-grid">
                    <div class="col-md-6"><article class="local-info-card"><span class="glyphicon glyphicon-check"></span><h3>Semester Results</h3><p>Published results and revaluation notices are available in the CMS news panel.</p></article></div>
                    <div class="col-md-6"><article class="local-info-card"><span class="glyphicon glyphicon-credit-card"></span><h3>Hall Tickets</h3><p>Hall-ticket announcements are displayed with download information in News and Events.</p></article></div>
                    <div class="col-md-6"><article class="local-info-card"><span class="glyphicon glyphicon-file"></span><h3>Old Question Papers</h3><p>Contact the department or examination office for programme-specific question papers.</p></article></div>
                    <div class="col-md-6"><article class="local-info-card"><span class="glyphicon glyphicon-book"></span><h3>Examination Statutes</h3><p>Examination rules and ordinances are maintained by the College Office.</p></article></div>
                </div>
            </div>
        </section>

        <section id="admissions" class="section">
            <div class="container">
                <div class="page-header">
                    <h1>Admissions Open for 2026-2027</h1>
                </div>

                <div class="alert alert-info">
                    <strong>Admissions Open!</strong> Applications are now available for undergraduate and postgraduate
                    programs.
                </div>

                <div class="row contact-grid">
                    <div class="col-md-6">
                        <div class="panel panel-primary">
                            <div class="panel-heading">Application Deadline</div>
                            <div class="panel-body text-center">
                                <h3>June 30, 2026</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="panel panel-success">
                            <div class="panel-heading">Programs</div>
                            <div class="panel-body text-center">
                                <h3>UG & PG</h3>
                            </div>
                        </div>
                    </div>
                </div>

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
                                <h3 class="panel-title"><strong>Student Enrollment Form</strong></h3>
                            </div>

                            <div class="panel-body">
                                <form action="{{ url_for('admission') }}" method="POST" class="admission-form">
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label>Student Name</label>
                                                <input type="text" name="student_name" class="form-control"
                                                    placeholder="Enter Student Name" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Date of Birth</label>
                                                <input type="date" name="dob" class="form-control">
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Gender</label>
                                                <select name="gender" class="form-control">
                                                    <option>Male</option>
                                                    <option>Female</option>
                                                    <option>Other</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Department</label>
                                                <select name="department_id" class="form-control">
                                                    <option value="1">BCA</option>
                                                    <option value="2">B.Sc Computer Science</option>
                                                    <option value="3">B.Com</option>
                                                    <option value="4">B.Sc Physics</option>
                                                    <option value="5">B.Sc Chemistry</option>
                                                    <option value="6">B.Sc Mathematics</option>
                                                    <option value="7">B.Sc Botany</option>
                                                    <option value="8">B.A Tamil</option>
                                                    <option value="9">B.A English</option>
                                                    <option value="10">B.A History</option>
                                                    <option value="11">M.Sc Computer Science</option>
                                                    <option value="12">M.Sc Physics</option>
                                                    <option value="13">M.Com</option>
                                                    <option value="14">M.Sc Chemistry</option>
                                                    <option value="15">M.Sc Mathematics</option>
                                                    <option value="16">M.Sc Botany</option>
                                                    <option value="17">M.A Tamil</option>
                                                    <option value="18">M.A English</option>
                                                    <option value="19">M.A History</option>
                                                    <option value="20">MCA</option>
                                                    <option value="21">MBA</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Phone Number</label>
                                                <input type="text" name="phone" class="form-control"
                                                    placeholder="Enter phone number">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control"
                                            placeholder="student@example.com">
                                    </div>

                                    <div class="form-group">
                                        <label>Address</label>
                                        <textarea name="address" rows="3" class="form-control"
                                            placeholder="Enter address"></textarea>
                                    </div>

                                    <div class="admission-form-actions">
                                        <button type="submit" class="btn btn-success btn-lg"><span
                                                class="glyphicon glyphicon-ok"></span> Enroll Student</button>
                                        <button type="reset" class="btn btn-default btn-lg">Reset</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="programs" class="section">
            <div class="container">
                <div class="page-header">
                    <h1>Programmes Offered</h1>
                    <p class="lead">Undergraduate and postgraduate programmes designed to build strong technical and
                        professional foundations.</p>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h3 class="panel-title">Undergraduate Programmes</h3>
                            </div>
                            <ul class="list-group">
                                <li class="list-group-item">BCA - Bachelor of Computer Applications</li>
                                <li class="list-group-item">B.Sc - Computer Science</li>
                                <li class="list-group-item">BBA - Bachelor of Business Administration</li>
                                <li class="list-group-item">B.Com - Bachelor of Commerce</li>
                                <li class="list-group-item">B.Sc - Physics</li>
                                <li class="list-group-item">B.Sc - Chemistry</li>
                                <li class="list-group-item">B.Sc - Mathematics</li>
                                <li class="list-group-item">B.Sc - Botany</li>
                                <li class="list-group-item">B.A - Tamil</li>
                                <li class="list-group-item">B.A - English</li>
                                <li class="list-group-item">B.A - History</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                <h3 class="panel-title">Postgraduate Programmes</h3>
                            </div>
                            <ul class="list-group">
                                <li class="list-group-item">M.Sc - Computer Science</li>
                                <li class="list-group-item">MCA - Master of Computer Applications</li>
                                <li class="list-group-item">MBA - Master of Business Administration</li>
                                <li class="list-group-item">M.Com - Master of Commerce</li>
                                <li class="list-group-item">M.Sc - Physics</li>
                                <li class="list-group-item">M.Sc - Chemistry</li>
                                <li class="list-group-item">M.Sc - Mathematics</li>
                                <li class="list-group-item">M.Sc - Botany</li>
                                <li class="list-group-item">M.A - Tamil</li>
                                <li class="list-group-item">M.A - English</li>
                                <li class="list-group-item">M.A - History</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                <h3 class="panel-title">Doctoral Programmes (Ph.D.)</h3>
                            </div>
                            <ul class="list-group">
                                <li class="list-group-item">Economics</li>
                                <li class="list-group-item">Tamil</li>
                                <li class="list-group-item">English</li>
                                <li class="list-group-item">Zoology</li>
                                <li class="list-group-item">Botany</li>
                                <li class="list-group-item">Chemistry</li>
                                <li class="list-group-item">History</li>
                                <li class="list-group-item">Physics</li>
                                <li class="list-group-item">Mathematics</li>
                                <li class="list-group-item">Commerce</li>
                                <li class="list-group-item">Business Administration</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="panel panel-default">
                    <div class="panel-heading text-center"><strong>Campus Gallery</strong></div>
                    <div class="panel-body">
                        <div id="programCarousel" class="carousel slide" data-ride="carousel">
                            <div class="carousel-inner">
                                <div class="item active">
                                    <img src="{{ url_for('static', filename='images/campus-event-5.jpg') }}" alt="Campus activity">
                                </div>
                                <div class="item">
                                    <img src="{{ url_for('static', filename='images/campus-event-6.jpg') }}" alt="Campus programme">
                                </div>
                                <div class="item">
                                    <img src="{{ url_for('static', filename='images/campus-event-7.jpg') }}" alt="College gathering">
                                </div>
                                <div class="item">
                                    <img src="{{ url_for('static', filename='images/campus-event-8.jpg') }}" alt="Campus ceremony">
                                </div>
                            </div>

                            <a class="left carousel-control" href="#programCarousel" data-slide="prev">
                                <span class="glyphicon glyphicon-chevron-left"></span>
                            </a>
                            <a class="right carousel-control" href="#programCarousel" data-slide="next">
                                <span class="glyphicon glyphicon-chevron-right"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="login" class="section">
            {% if flashes %}
            <div class="container flash-messages">
                {% for flash in flashes %}
                <div class="alert alert-{{ flash.category }}">
                    {{ flash.message }}
                </div>
                {% endfor %}
            </div>
            {% endif %}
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
                                <form method="POST" action="/student-login">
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
                                                placeholder="Date of birth (YYYY-MM-DD)" name="password" required>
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
                                <form method="POST" action="/staff-login">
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
                                    <strong>Email</strong><br>scc@scottchristiancollege.edu
                                </p>
                                <hr>
                                <p><span class="glyphicon glyphicon-phone"></span> <strong>Phone</strong><br>+91
                                    9586157231</p>
                                <hr>
                                <p><span class="glyphicon glyphicon-time"></span> <strong>Office Hours</strong><br>Mon -
                                    Sat, 9:00 AM - 5:00 PM</p>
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

    <footer class="college-footer">
        <div class="container">
            <!-- Footer Header -->
            <div class="footer-header">
                <h3>Scott Christian College</h3>
                <p>Student Enrollment System</p>
            </div>

            <div class="row footer-content">
                <!-- Navigation Links -->
                <div class="col-md-4 col-sm-6 footer-section">
                    <h4>Quick Navigation</h4>
                    <ul>
                        <li><a href="#about" onclick="showSection('about')">About Us</a></li>
                        <li><a href="#programs" onclick="showSection('programs')">Our Programs</a></li>
                        <li><a href="#admissions" onclick="showSection('admissions')">Apply Now</a></li>
                        <li><a href="#login" onclick="showSection('login')">Student Portal</a></li>
                        <li><a href="#contact" onclick="showSection('contact')">Contact</a></li>
                    </ul>
                </div>

                <!-- Contact Information -->
                <div class="col-md-4 col-sm-6 footer-section">
                    <h4>Contact Information</h4>
                    <p><span class="glyphicon glyphicon-map-marker"></span> <strong>Address</strong><br>K.P Road,
                        Parvathipuram, Nagercoil, Tamil Nadu - 629003</p>
                    <p><span class="glyphicon glyphicon-phone"></span> <strong>Phone</strong><br>+91 9586157231</p>
                    <p><span class="glyphicon glyphicon-time"></span> <strong>Hours</strong><br>Mon - Sat, 9:00 AM -
                        5:00 PM</p>
                </div>

                <!-- Send Message Section -->
                <div class="col-md-4 col-sm-6 footer-section">
                    <h4>Send Message</h4>
                    <p>Send your queries to our college desk:</p>
                    <p>
                        <span class="glyphicon glyphicon-envelope"></span> <strong>Email</strong><br>
                        <a href="mailto:sccnagercoil@gmail.com" class="footer-email">sccnagercoil@gmail.com</a>
                    </p>
                    <p class="footer-notice">We'll respond to your message within 24 hours.</p>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <p>
                    <strong>Scott Christian College</strong> | Established 1893 | Student Enrollment System
                </p>
                <p>
                    &copy; 2026. All Rights Reserved. Scott Christian College |
                    <a href="#">Privacy Policy</a> |
                    <a href="#">Terms & Conditions</a>
                </p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ url_for('static', filename='bootstrap-3.3.7-dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ url_for('static', filename='js/Script.js') }}"></script>
</body>

</html>