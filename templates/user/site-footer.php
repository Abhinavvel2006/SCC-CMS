<footer class="college-footer">
    <div class="container">
        <div class="footer-header">
            <h3>Scott Christian College</h3>
            <p>Autonomous Arts and Science College · Nagercoil</p>
        </div>

        <div class="row footer-content">
            <div class="col-md-4 col-sm-6 footer-section">
                <h4>Quick Navigation</h4>
                <ul>
                    <li><a href="{{ url_for('home_section', section='about') }}">About Us</a></li>
                    <li><a href="{{ url_for('college_info_page', page='programmes') }}">Programmes</a></li>
                    <li><a href="{{ url_for('home_section', section='admissions') }}">Admissions</a></li>
                    <li><a href="{{ url_for('student_login_page') }}">Student Portal</a></li>
                    <li><a href="{{ url_for('home_section', section='contact') }}">Contact</a></li>
                </ul>
            </div>

            <div class="col-md-4 col-sm-6 footer-section">
                <h4>Contact Information</h4>
                <p><span class="glyphicon glyphicon-map-marker" aria-hidden="true"></span> <strong>Address</strong><br>K.P. Road, Nagercoil, Tamil Nadu - 629003</p>
                <p><span class="glyphicon glyphicon-phone" aria-hidden="true"></span> <strong>Phone</strong><br><a href="tel:+914652235240">04652-235240</a></p>
                <p><span class="glyphicon glyphicon-envelope" aria-hidden="true"></span> <strong>Email</strong><br><a href="mailto:sccprincipal@yahoo.com" class="footer-email">sccprincipal@yahoo.com</a></p>
            </div>

            <div class="col-md-4 col-sm-6 footer-section">
                <h4>Administration</h4>
                <ul>
                    <li><a href="{{ url_for('leadership_page', desk='principal') }}">Principal’s Desk</a></li>
                    <li><a href="{{ url_for('leadership_page', desk='correspondent') }}">Correspondent’s Desk</a></li>
                    <li><a href="{{ url_for('administration_page', section='governing-body') }}">Governing Board</a></li>
                    <li><a href="{{ url_for('administration_page', section='committees') }}">College Committees</a></li>
                    <li><a href="{{ url_for('home_section', section='contact') }}">Contact the college</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p><strong>Scott Christian College</strong> | Established 1893</p>
            <p>&copy; {{ current_year }} Scott Christian College. All rights reserved.</p>
        </div>
    </div>
</footer>
