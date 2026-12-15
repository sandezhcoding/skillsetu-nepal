-- =====================================================================
-- SkillSetu Nepal — Seed Data (Demo Accounts, 10 Careers, Skills, Quiz, Jobs)
-- Demo Passwords:
--   Student  (sandesh@ambitionguru.edu.np) : password
--   Employer (hr@nepaltechworks.com)       : password
--   Admin    (admin@skillsetunepal.edu.np) : password
-- =====================================================================

USE skillsetu_nepal;

INSERT INTO users (id, full_name, email, password_hash, role) VALUES
(1, 'Sandesh Kumar Kalwar', 'sandesh@ambitionguru.edu.np', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
(2, 'Nepal TechWorks Pvt. Ltd.', 'hr@nepaltechworks.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employer'),
(3, 'Himalayan Cloud Labs', 'careers@himalayancloud.np', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employer'),
(4, 'Administrator (Ambition Guru DCA)', 'admin@skillsetunepal.edu.np', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO student_profiles (user_id, college, degree, semester, location, career_interests, experience_score, bio) VALUES
(1, 'Ambition Guru College', 'BCA', 5, 'Kathmandu', 'Frontend Development, Full-Stack PHP, Web Engineering', 65, 'BCA 5th Semester student building practical web systems and preparing for IT internships in Nepal.');

INSERT INTO employer_profiles (user_id, company_name, contact_person, description, website, location, verification_status, verified_at) VALUES
(2, 'Nepal TechWorks Pvt. Ltd.', 'Aayush Adhikari', 'Software engineering studio in Kathmandu mentoring BCA, BIT, and BSc CSIT interns.', 'https://example.com', 'Kathmandu', 'verified', NOW()),
(3, 'Himalayan Cloud Labs', 'Prativa Shrestha', 'Cloud and web engineering team building modern digital platforms.', 'https://example.com', 'Lalitpur', 'pending', NULL);

-- Skills across all 6 core categories
INSERT INTO skills (id, name, category) VALUES
(1, 'HTML', 'Web Development'),
(2, 'CSS', 'Web Development'),
(3, 'JavaScript', 'Web Development'),
(4, 'PHP', 'Programming'),
(5, 'MySQL', 'Database Management'),
(6, 'Python', 'Programming'),
(7, 'UI/UX Design', 'Web Development'),
(8, 'Software Testing & QA', 'Problem Solving'),
(9, 'Computer Networking', 'Computer Fundamentals'),
(10, 'Cybersecurity Basics', 'Computer Fundamentals'),
(11, 'Git & GitHub', 'Computer Fundamentals'),
(12, 'Communication', 'Communication'),
(13, 'Problem Solving & DSA', 'Problem Solving');

-- Illustrative Table 4.3 student skills (HTML=90, CSS=75, JS=50)
INSERT INTO student_skills (student_id, skill_id, proficiency, verified_via_assessment) VALUES
(1, 1, 90, 1), (1, 2, 75, 1), (1, 3, 50, 1),
(1, 4, 78, 0), (1, 5, 80, 0), (1, 6, 60, 0),
(1, 7, 70, 0), (1, 11, 75, 0), (1, 12, 82, 0), (1, 13, 68, 0);

-- All 10 IT Career Paths from Section 5
INSERT INTO career_paths (id, slug, title, description, avg_entry_salary_npr) VALUES
(1, 'frontend-developer', 'Frontend Developer', 'Builds responsive, accessible, interactive user interfaces using HTML5, CSS3, Bootstrap, and JavaScript.', 'NPR 30,000 - 55,000'),
(2, 'backend-developer', 'Backend Developer', 'Architects server-side APIs, authentication, business logic, and relational database systems.', 'NPR 35,000 - 65,000'),
(3, 'full-stack-developer', 'Full-Stack Developer', 'Combines frontend craftsmanship with backend PHP/MySQL architecture to ship complete web applications.', 'NPR 40,000 - 70,000'),
(4, 'ui-ux-designer', 'UI/UX Designer', 'Designs wireframes, design systems, prototypes, and intuitive user journeys for web and mobile products.', 'NPR 28,000 - 50,000'),
(5, 'python-developer', 'Python Developer', 'Develops automation scripts, web backends, and data-driven software using Python.', 'NPR 35,000 - 65,000'),
(6, 'php-developer', 'PHP Developer', 'Builds secure, scalable web platforms and portals using PHP, PDO, and MySQL.', 'NPR 30,000 - 55,000'),
(7, 'database-administrator', 'Database Administrator', 'Designs normalized schemas, tunes SQL queries, manages backups, and safeguards data integrity.', 'NPR 35,000 - 60,000'),
(8, 'software-tester', 'Software Tester', 'Executes functional, regression, and security test cases to ensure defect-free releases.', 'NPR 25,000 - 45,000'),
(9, 'network-administrator', 'Network Administrator', 'Configures routing, switching, firewalls, and enterprise network reliability.', 'NPR 30,000 - 55,000'),
(10, 'cybersecurity-analyst', 'Cybersecurity Analyst', 'Protects web applications and networks through vulnerability testing, RBAC, and threat monitoring.', 'NPR 40,000 - 75,000');

INSERT INTO career_skills (career_id, skill_id, required_proficiency, weight, prerequisite_note) VALUES
(1, 1, 80, 0.30, 'Semantic HTML5 & forms'),
(1, 2, 80, 0.30, 'Responsive Flexbox & Grid'),
(1, 3, 80, 0.30, 'DOM, Fetch & ES6 fundamentals'),
(1, 11, 70, 0.10, 'Git branching & pull requests'),
(2, 4, 85, 0.35, 'PHP PDO & MVC structure'),
(2, 5, 85, 0.35, 'Joins, indexes & normalization'),
(2, 13, 75, 0.20, 'Algorithmic thinking'),
(2, 11, 70, 0.10, 'Version control workflow'),
(3, 1, 75, 0.15, 'HTML5 fundamentals'),
(3, 2, 75, 0.15, 'CSS3 & Bootstrap'),
(3, 3, 75, 0.20, 'Interactive JS'),
(3, 4, 85, 0.25, 'Server-side PHP & sessions'),
(3, 5, 80, 0.25, 'Relational MySQL design'),
(4, 7, 85, 0.45, 'Wireframing & usability'),
(4, 2, 80, 0.25, 'CSS layout systems'),
(4, 12, 80, 0.30, 'Stakeholder presentation'),
(5, 6, 85, 0.45, 'Python OOP & standard library'),
(5, 5, 75, 0.25, 'SQL querying'),
(5, 13, 80, 0.30, 'Data structures & algorithms'),
(6, 4, 85, 0.45, 'Modern PHP 8 & PDO security'),
(6, 5, 80, 0.35, 'MySQL schema optimization'),
(6, 1, 75, 0.20, 'Server-rendered templates'),
(7, 5, 90, 0.55, 'SQL tuning, backups & ACID'),
(7, 13, 75, 0.25, 'Query optimization'),
(7, 10, 70, 0.20, 'Database access security'),
(8, 8, 85, 0.45, 'Test cases & bug reporting'),
(8, 13, 75, 0.30, 'Edge-case reasoning'),
(8, 12, 80, 0.25, 'Clear defect documentation'),
(9, 9, 85, 0.55, 'TCP/IP, DNS & routing'),
(9, 10, 75, 0.25, 'Firewall & VPN basics'),
(9, 13, 70, 0.20, 'Troubleshooting'),
(10, 10, 85, 0.45, 'OWASP Top 10 & CSRF/XSS'),
(10, 9, 80, 0.30, 'Network protocols'),
(10, 4, 70, 0.25, 'Secure backend coding');

-- Structured Assessment & Question Bank
INSERT INTO assessments (id, title, category, description, duration_seconds) VALUES
(1, 'Web Development & Frontend Core', 'Web Development', 'Evaluate practical proficiency in HTML5, CSS3, and JavaScript fundamentals.', 300),
(2, 'PHP, MySQL & Application Security', 'Programming', 'Assess backend development, PDO prepared statements, relational design, and RBAC.', 300);

INSERT INTO assessment_questions (assessment_id, skill_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES
(1, 1, 'Which HTML5 element semantically represents the primary navigation block of a website?', '<div>', '<nav>', '<aside>', '<section>', 'B'),
(1, 2, 'Which CSS Flexbox property aligns flex items along the cross axis?', 'justify-content', 'align-items', 'flex-wrap', 'order', 'B'),
(1, 3, 'What does Array.prototype.filter() return in JavaScript?', 'The first matching item', 'A new array of elements passing the test', 'A boolean value', 'The length of the array', 'B'),
(1, 3, 'In SkillSetu Nepal, which formula calculates the skill gap Gi?', 'Gi = Si - Ri', 'Gi = max(0, Ri - Si)', 'Gi = Ri + Si', 'Gi = min(0, Ri - Si)', 'B'),
(1, 2, 'Which CSS unit scales relative to the root html font size?', 'px', 'em', 'rem', 'vw', 'C'),
(2, 4, 'Why are PDO prepared statements required in PHP database queries?', 'To speed up CSS rendering', 'To prevent SQL injection attacks', 'To replace HTML forms', 'To compress images', 'B'),
(2, 5, 'Which SQL constraint prevents duplicate applications by the same student for the same job?', 'UNIQUE KEY (student_id, job_id)', 'ORDER BY student_id', 'DEFAULT 0', 'GROUP BY job_id', 'A'),
(2, 4, 'Which PHP function securely hashes passwords before storage?', 'md5()', 'sha1()', 'password_hash()', 'base64_encode()', 'C'),
(2, 10, 'What does CSRF protection prevent in web applications?', 'Slow SQL queries', 'Unauthorized cross-site form submissions', 'Broken CSS layouts', 'Missing image alt text', 'B'),
(2, 5, 'How are many-to-many relationships (e.g., students and skills) modeled in MySQL?', 'Comma-separated strings', 'A normalized junction table with foreign keys', 'Duplicated user columns', 'Text comments', 'B');

-- Sample Portfolio Projects
INSERT INTO student_projects (student_id, title, description, tech_stack, repo_url, live_url, certificate_details) VALUES
(1, 'SkillSetu Nepal — Intelligent Career Platform', 'Full-stack PHP/MySQL platform featuring deterministic career recommendations, skill-gap analysis, learning roadmaps, and job matching for IT students.', 'HTML5, CSS3, Bootstrap 5, JavaScript, PHP, MySQL, Chart.js', 'https://github.com/example/skillsetu-nepal', '', 'BCA 5th Semester Internal Defense Project — Ambition Guru College'),
(1, 'Responsive Student Portfolio & Attendance Tracker', 'Web portal enabling BCA students to log lab projects and track semester coursework milestones.', 'HTML5, CSS3, JavaScript, PHP, MySQL', 'https://github.com/example/student-tracker', '', 'Web Engineering Workshop Certificate');

-- Sample Verified Employer Job Listings
INSERT INTO job_listings (id, employer_id, title, opportunity_type, location, salary_range, eligible_degrees, description, status) VALUES
(1, 2, 'Junior Frontend Developer', 'Entry-Level Job', 'Kathmandu', 'NPR 35,000 - 50,000', 'BCA, BIT, BSc CSIT', 'Build responsive dashboards and interactive user interfaces with HTML5, CSS3, Bootstrap 5, and JavaScript.', 'approved'),
(2, 2, 'Web Development Intern', 'Internship', 'Kathmandu', 'NPR 15,000 Stipend', 'BCA, BIT, BSc CSIT', '3-month mentored internship working alongside senior engineers on live client portals.', 'approved'),
(3, 2, 'Junior PHP & MySQL Developer', 'Entry-Level Job', 'Lalitpur', 'NPR 32,000 - 48,000', 'BCA, BIT, BSc CSIT', 'Develop secure PDO/MySQL web backends, RBAC modules, and reporting APIs.', 'approved'),
(4, 3, 'UI/UX & Frontend Intern', 'Remote Internship', 'Remote', 'NPR 16,000 Stipend', 'BCA, BIT, BSc CSIT', 'Design wireframes and build clean Bootstrap 5 components for SaaS applications.', 'pending');

INSERT INTO job_skills (job_id, skill_id, min_proficiency) VALUES
(1, 1, 75), (1, 2, 75), (1, 3, 70),
(2, 1, 70), (2, 2, 65), (2, 11, 60),
(3, 4, 75), (3, 5, 75), (3, 3, 60),
(4, 7, 70), (4, 2, 70), (4, 1, 70);

INSERT INTO job_applications (job_id, student_id, match_score, cover_note, status) VALUES
(2, 1, 86, 'Excited to apply my BCA 5th semester web engineering and SkillSetu project experience.', 'Shortlisted');

INSERT INTO notifications (user_id, message) VALUES
(1, 'Welcome to SkillSetu Nepal! Your Web Development Intern application was Shortlisted by Nepal TechWorks Pvt. Ltd.'),
(2, 'New applicant Sandesh Kumar Kalwar applied for Web Development Intern (86% Match).'),
(4, 'Employer Himalayan Cloud Labs is awaiting verification in Verify Employers.');
