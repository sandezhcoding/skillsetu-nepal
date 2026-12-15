<?php
// SkillSetu Nepal — Central Application Configuration
// Edit contact details, social URLs, and base URL here when deploying.

define('APP_NAME', 'SkillSetu Nepal');
define('APP_TAGLINE', 'Build Your Skills. Discover Your Path. Connect With Opportunities.');
define('APP_COLLEGE', 'Ambition Guru College');
define('APP_UNIVERSITY', 'Affiliated to Rajarshi Janak University');
define('APP_PROGRAM', 'Bachelor of Computer Application (BCA), Semester V');
define('APP_TEAM', 'Sandesh Kumar Kalwar, Dipesh Saud & Tejaswi Bhattarai');

// Editable contact & social config (replace placeholders with verified details)
define('CONTACT_EMAIL', 'contact@skillsetunepal.local');
define('CONTACT_PHONE', '[Add Verified Phone Number]');
define('CONTACT_ADDRESS', 'Department of Computer Application, Ambition Guru College, Nepal');
define('SOCIAL_GITHUB', '#');
define('SOCIAL_LINKEDIN', '#');
define('SOCIAL_FACEBOOK', '#');

// Base path helper for XAMPP (e.g. /skillsetu-nepal)
if (!defined('BASE_URL')) {
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $base = preg_replace('#/(student|employer|admin)/[^/]+$#', '', $scriptName);
    $base = preg_replace('#/[^/]+\.php$#', '', $base);
    define('BASE_URL', rtrim($base, '/'));
}

// Secure session settings
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}
