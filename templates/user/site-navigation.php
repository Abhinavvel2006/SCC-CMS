<nav class="navbar navbar-inverse" aria-label="Main site navigation">
    <div class="container-fluid">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle site navigation">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>

            <div class="college-header-bar">
                <a class="navbar-brand college-brand" href="{{ url_for('home_section', section='home') }}">
                    <img src="{{ url_for('static', filename='images/logo.png') }}" alt="Scott Christian College logo">
                    <span>
                        <strong>Scott Christian College</strong>
                        <small>Autonomous Arts and Science College</small>
                        <em>Affiliated to Manonmaniam Sundaranar University, Tirunelveli</em>
                    </span>
                </a>

                <div class="college-header-meta">
                    <div class="college-header-contact" aria-label="College contact details" style="font-size: 14px; font-weight: bold;">
                        <a class="college-contact-link" href="tel:+914652235240">
                            <span class="glyphicon glyphicon-earphone" aria-hidden="true"></span>
                            <span>04652-235240</span> 
                        </a>
                        <a class="college-contact-link" href="mailto:sccprincipal@yahoo.com">
                            <span class="glyphicon glyphicon-envelope" aria-hidden="true"></span>
                            <span>sccprincipal@yahoo.com</span>
                        </a>
                    </div>
                    <div class="college-header-item college-accreditation-item">
                        <img src="{{ url_for('static', filename='images/NAAC.png') }}" alt="NAAC accreditation" width="50" height="50">
                        <div>
                            <strong>NAAC Accreditation: A+</strong>
                            <small>CGPA: 3.26</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="nav navbar-nav site-primary-nav">
                <li><a href="{{ url_for('home_section', section='home') }}"><span class="glyphicon glyphicon-home" aria-hidden="true"></span> Home</a></li>
                <li><a href="{{ url_for('home_section', section='about') }}">About Us</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Administration <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li class="dropdown-header">Leadership desks</li>
                        <li><a href="{{ url_for('leadership_page', desk='chairman') }}">Chairman's Desk</a></li>
                        <li><a href="{{ url_for('leadership_page', desk='correspondent') }}">Correspondent's Desk</a></li>
                        <li><a href="{{ url_for('leadership_page', desk='principal') }}">Principal's Desk</a></li>
                        <li><a href="{{ url_for('administration_page', section='bursar-desk') }}">Bursar's Desk</a></li>
                        <li class="dropdown-header">Governance and offices</li>
                        <li><a href="{{ url_for('administration_page', section='controller-of-examinations') }}">Controller of Examinations</a></li>
                        <li><a href="{{ url_for('administration_page', section='governing-body') }}">Governing Board</a></li>
                        <li><a href="{{ url_for('administration_page', section='committees') }}">Committees</a></li>
                        <li><a href="{{ url_for('administration_page', section='academic-leadership') }}">Academic Leadership</a></li>
                        <li><a href="{{ url_for('administration_page', section='organogram') }}">Organogram</a></li>
                        <li><a href="{{ url_for('administration_page', section='academic-council') }}">Academic Council</a></li>
                        <li><a href="{{ url_for('administration_page', section='board-of-studies') }}">Board of Studies</a></li>
                        <li><a href="{{ url_for('administration_page', section='finance-committee') }}">Finance Committee</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Academics <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url_for('college_info_page', page='programmes') }}">Programmes offered</a></li>
                        <li><a href="{{ url_for('college_info_page', page='departments') }}">Departments</a></li>
                        <li><a href="{{ url_for('college_info_page', page='research') }}">Research</a></li>
                        <li><a href="{{ url_for('college_info_page', page='academic-calendar') }}">Academic Calendar</a></li>
                        <li><a href="{{ url_for('college_info_page', page='iqac') }}">IQAC</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Campus Life <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url_for('college_info_page', page='campus-life') }}">Campus overview</a></li>
                        <li><a href="{{ url_for('college_info_page', page='library') }}">Library</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Students <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url_for('home_section', section='admissions') }}">Admissions</a></li>
                        <li><a href="{{ url_for('college_info_page', page='student-corner') }}">Student Corner</a></li>
                        <li><a href="{{ url_for('college_info_page', page='examinations') }}">Examinations</a></li>
                    </ul>
                </li>
                <li><a href="{{ url_for('college_info_page', page='alumni') }}">Alumni</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Portals <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url_for('student_login_page') }}">Student Login</a></li>
                        <li><a href="{{ url_for('staff_login_page') }}">Staff Login</a></li>
                    </ul>
                </li>
                <li><a href="{{ url_for('home_section', section='contact') }}">Contact Us</a></li>
                <li><a href="{{ url_for('college_info_page', page='gallery') }}">Gallery</a></li>
            </ul>
        </div>
    </div>
</nav>
