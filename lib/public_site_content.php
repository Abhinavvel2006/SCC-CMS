<?php

function leadership_desks(): array
{
    return [
        'principal' => [
            'title' => "Principal's Desk",
            'subtitle' => 'Department of English & Centre for Research',
            'name' => 'Dr. J. G. Duresh · Principal-in-Charge',
            'initials' => 'JD',
            'photo' => 'images/principal-jg-duresh.jpg',
            'message_paragraphs' => [
                'Dr. J. G. Duresh is an academician and educational administrator associated with the Department of English and Centre for Research at Scott Christian College (Autonomous), Nagercoil. His work reflects a lasting commitment to teaching, research and intellectual engagement.',
                'Guided by the college motto, “The Truth Shall Make You Free,” his message centres on academic excellence, moral integrity, critical thinking and the all-round development of students.',
                'As Principal-in-Charge, Dr. Duresh leads the college’s work in academic quality, ethical formation, research and social service, while preparing the institution to meet the changing needs of higher education.',
            ],
            'highlights' => [
                ['title' => 'Academic quality', 'body' => 'Support rigorous teaching, thoughtful learning and high standards across the college.', 'icon' => 'glyphicon-education'],
                ['title' => 'Student development', 'body' => 'Encourage critical thinking, integrity and the confidence to contribute to society.', 'icon' => 'glyphicon-user'],
                ['title' => 'Research and inquiry', 'body' => 'Build a learning culture where research and intellectual curiosity can grow.', 'icon' => 'glyphicon-search'],
                ['title' => 'Service', 'body' => 'Connect education with social responsibility and meaningful community engagement.', 'icon' => 'glyphicon-heart'],
            ],
        ],
        'chairman' => [
            'title' => "Chairman's Desk",
            'subtitle' => 'College Leadership',
            'name' => 'The Rt. Rev. Dr. S. Christopher Vijayan · Chairman and Bishop',
            'initials' => 'CH',
            'message_paragraphs' => [
                'Scott Christian College was established to widen access to education and continues to serve the educational needs of the region. Its long history carries a responsibility to help students find their direction and prepare for lives of service.',
                'The college brings together academic departments, a general library and physical education. Its work depends on committed faculty, staff and students who continue to strengthen learning and campus life.',
                'The college looks ahead with compassion, shared purpose and a commitment to honour the trust placed in it by its founders.',
            ],
            'highlights' => [
                ['title' => 'Purposeful education', 'body' => 'Keep education open, relevant and connected to the needs of the wider community.', 'icon' => 'glyphicon-book'],
                ['title' => 'Shared responsibility', 'body' => 'Recognise the contribution of students, staff, alumni and the college community.', 'icon' => 'glyphicon-globe'],
            ],
        ],
        'correspondent' => [
            'title' => "Correspondent's Desk",
            'subtitle' => 'Institutional Leadership',
            'name' => 'Er. S. Byju Nizeth Paaul · Correspondent-Secretary',
            'initials' => 'CN',
            'message_paragraphs' => [
                'Scott Christian College (Autonomous) works to contribute to society and the nation through education. The service of the missionaries who established the college, and the commitment of generations of teaching staff, non-teaching staff and alumni, remain central to that work.',
                'Educational progress calls for a clear vision, steady effort and thoughtful planning. Alongside preparing students for careers, the college seeks to nurture curiosity and develop people who are ethical, reflective and socially responsible.',
                'True to its motto, “The Truth Shall Make You Free,” the college aims to help students grow in knowledge, character and service.',
            ],
            'highlights' => [
                ['title' => 'A clear vision', 'body' => 'Plan for lasting progress through focused goals and careful execution.', 'icon' => 'glyphicon-eye-open'],
                ['title' => 'Whole-person learning', 'body' => 'Make room for intellectual, ethical and social growth alongside career preparation.', 'icon' => 'glyphicon-leaf'],
            ],
        ],
        'bursar' => [
            'title' => "Bursar's Desk",
            'subtitle' => 'Institutional Administration',
            'name' => 'Bursar’s Office',
            'initials' => 'BU',
            'message_paragraphs' => [
                'The Bursar’s Office supports the college through financial administration and the careful stewardship of institutional resources.',
                'For current fee, account or office service information, please contact the college directly.',
            ],
            'highlights' => [
                ['title' => 'Financial administration', 'body' => 'Support clear and responsible handling of college financial processes.', 'icon' => 'glyphicon-folder-open'],
                ['title' => 'Student enquiries', 'body' => 'Direct fee and account questions to the college for current guidance.', 'icon' => 'glyphicon-comment'],
            ],
        ],
        'iqac-coordinator' => [
            'title' => 'IQAC Coordinator',
            'subtitle' => 'Quality Assurance',
            'name' => 'Internal Quality Assurance Cell',
            'initials' => 'IQ',
            'message_paragraphs' => [
                'The Internal Quality Assurance Cell supports a continuing cycle of reflection, planning and improvement across the college.',
                'Its work helps academic and administrative teams review practices, strengthen quality and keep institutional development aligned with the college’s educational mission.',
            ],
            'highlights' => [
                ['title' => 'Continuous improvement', 'body' => 'Review institutional practices and identify practical opportunities to improve.', 'icon' => 'glyphicon-stats'],
                ['title' => 'Quality culture', 'body' => 'Support collaboration across academic and administrative teams.', 'icon' => 'glyphicon-ok-circle'],
            ],
        ],
    ];
}

function administration_pages(): array
{
    return [
        'governing-body' => [
            'slug' => 'governing-body',
            'title' => 'Governing Board',
            'eyebrow' => 'Institutional Governance',
            'icon' => 'glyphicon-king',
            'summary' => 'Scott Christian College (Autonomous) is managed by the Kanyakumari Diocese of the Church of South India. The Governing Board guides institutional policy, planning and development.',
            'details' => [
                ['title' => 'Governance and planning', 'body' => 'Provide direction for institutional priorities, long-term planning and development.', 'icon' => 'glyphicon-road'],
                ['title' => 'Representative oversight', 'body' => 'Bring management, academic and external perspectives into institutional decisions. Contact the college for the latest approved membership list.', 'icon' => 'glyphicon-user'],
            ],
        ],
        'academic-council' => [
            'slug' => 'academic-council',
            'title' => 'Academic Council',
            'eyebrow' => 'Academic Governance',
            'icon' => 'glyphicon-education',
            'summary' => 'The Academic Council supports the academic direction of the autonomous college and helps maintain the quality and relevance of its programmes.',
            'details' => [
                ['title' => 'Academic standards', 'body' => 'Review academic policies and support consistent standards across programmes.', 'icon' => 'glyphicon-check'],
                ['title' => 'Programme development', 'body' => 'Provide a forum for considering curriculum, learning outcomes and academic priorities.', 'icon' => 'glyphicon-book'],
            ],
        ],
        'board-of-studies' => [
            'slug' => 'board-of-studies',
            'title' => 'Board of Studies',
            'eyebrow' => 'Department Academics',
            'icon' => 'glyphicon-blackboard',
            'summary' => 'Boards of Studies bring subject expertise into programme design and review across the college’s departments.',
            'details' => [
                ['title' => 'Curriculum review', 'body' => 'Review course content and recommend updates that keep programmes coherent and current.', 'icon' => 'glyphicon-refresh'],
                ['title' => 'Subject expertise', 'body' => 'Use department knowledge and academic input to support relevant learning outcomes.', 'icon' => 'glyphicon-briefcase'],
            ],
        ],
        'finance-committee' => [
            'slug' => 'finance-committee',
            'title' => 'Finance Committee',
            'eyebrow' => 'Financial Administration',
            'icon' => 'glyphicon-credit-card',
            'summary' => 'The Finance Committee supports financial planning and responsible use of resources in service of the college’s academic and operational needs.',
            'details' => [
                ['title' => 'Financial planning', 'body' => 'Consider budget priorities and the resources needed to support college plans.', 'icon' => 'glyphicon-list-alt'],
                ['title' => 'Responsible stewardship', 'body' => 'Promote careful, transparent oversight of institutional funds and commitments.', 'icon' => 'glyphicon-lock'],
            ],
        ],
        'committees' => [
            'slug' => 'committees',
            'title' => 'College Committees',
            'eyebrow' => 'Institutional Committees',
            'icon' => 'glyphicon-th-list',
            'summary' => 'College committees coordinate work across quality assurance, student welfare, grievance support and campus activities.',
            'details' => [
                ['title' => 'Quality and development', 'body' => 'Support review, planning and improvement in academic and administrative work.', 'icon' => 'glyphicon-stats'],
                ['title' => 'Student support', 'body' => 'Help organise services that support student wellbeing, safety and participation.', 'icon' => 'glyphicon-heart'],
                ['title' => 'Grievance and conduct', 'body' => 'Provide structured channels for concerns, fair process and responsible conduct.', 'icon' => 'glyphicon-comment'],
                ['title' => 'Campus programmes', 'body' => 'Coordinate activities that strengthen learning, service and college community life.', 'icon' => 'glyphicon-calendar'],
            ],
        ],
        'bursar-desk' => [
            'slug' => 'bursar-desk',
            'title' => "Bursar's Desk",
            'eyebrow' => 'Institutional Administration',
            'icon' => 'glyphicon-folder-open',
            'summary' => 'The Bursar’s Desk supports the financial administration of the college and helps students and staff find the right office for finance-related enquiries.',
            'details' => [
                ['title' => 'Office support', 'body' => 'Coordinate financial administration and institutional resource processes.', 'icon' => 'glyphicon-cog'],
                ['title' => 'Current information', 'body' => 'Contact the college for the latest fee schedules, account guidance and office hours.', 'icon' => 'glyphicon-info-sign'],
            ],
        ],
        'controller-of-examinations' => [
            'slug' => 'controller-of-examinations',
            'title' => 'Controller of Examinations',
            'eyebrow' => 'Examination Administration',
            'icon' => 'glyphicon-check',
            'summary' => 'The Office of the Controller of Examinations coordinates the college’s examination processes and communicates examination information to students.',
            'details' => [
                ['title' => 'Examination schedules', 'body' => 'Publish examination dates, instructions and related student notices.', 'icon' => 'glyphicon-calendar'],
                ['title' => 'Assessment and results', 'body' => 'Coordinate examination administration and support the timely processing of results.', 'icon' => 'glyphicon-list-alt'],
                ['title' => 'Student assistance', 'body' => 'Direct hall ticket and examination enquiries to the Controller’s office.', 'icon' => 'glyphicon-question-sign'],
            ],
        ],
        'academic-leadership' => [
            'slug' => 'academic-leadership',
            'title' => 'Academic Leadership',
            'eyebrow' => 'Academic Leadership',
            'icon' => 'glyphicon-briefcase',
            'summary' => 'Academic leadership connects the Principal, Vice Principals, Deans and Heads of Departments in planning and supporting the college’s academic work.',
            'details' => [
                ['title' => 'College-wide coordination', 'body' => 'Academic leaders collaborate on teaching, research, student affairs, quality assurance and extension activities.', 'icon' => 'glyphicon-transfer'],
                ['title' => 'Department leadership', 'body' => 'Heads of Departments guide subject teaching, programme delivery and departmental activities.', 'icon' => 'glyphicon-tasks'],
                ['title' => 'Current officeholders', 'body' => 'For the current list of Deans, Associate Deans and Heads of Departments, contact the college office.', 'icon' => 'glyphicon-info-sign'],
            ],
        ],
        'organogram' => [
            'slug' => 'organogram',
            'title' => 'Organogram',
            'eyebrow' => 'Institutional Structure',
            'icon' => 'glyphicon-random',
            'summary' => 'This overview shows how governance, academic leadership and operational offices work together to support Scott Christian College.',
            'details' => [
                ['title' => 'Connected responsibilities', 'body' => 'Institutional governance sets direction, college leaders coordinate delivery, and academic and support teams serve students and staff.', 'icon' => 'glyphicon-link'],
            ],
            'diagram' => [
                'Management and Governing Board',
                'Correspondent-Secretary and Principal',
                'Vice Principals, Deans and Controller of Examinations',
                'Heads of Departments, faculty and administrative offices',
                'Students and college community',
            ],
        ],
    ];
}
