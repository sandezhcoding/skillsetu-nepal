# SkillSetu Nepal — Intelligent Career Guidance, Skill Assessment & Employment Matching Platform

**Institution:** Ambition Guru College (Affiliated to Rajarshi Janak University)  
**Department:** Department of Computer Application — BCA Semester V  
**Team:** Sandesh Kumar Kalwar, Dipesh Saud & Tejaswi Bhattarai  

## 1. Required Software
- **XAMPP** (PHP 8.1+ with Apache & MySQL/MariaDB)
- **Visual Studio Code** (recommended extensions: *PHP Intelephense*, *SQLTools*)
- Modern Web Browser (Chrome, Edge, Firefox)

## 2. XAMPP & VS Code Setup
1. Extract `skillsetu-nepal.zip` so the folder is located at:
   `C:\xampp\htdocs\skillsetu-nepal`
2. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin` in your browser:
   - Click **Import** → choose `database/skillsetu_nepal.sql` → click **Import** (creates all 18 normalized relational tables).
   - Click **Import** again → choose `database/seed.sql` → click **Import** (loads 10 IT career paths, skills, question bank, sample jobs, and demo accounts).
4. Open `C:\xampp\htdocs\skillsetu-nepal` in **VS Code** to edit code or update contact/social details in `config/app.php`.
5. Visit **`http://localhost/skillsetu-nepal/`** in your browser.

## 3. Database Configuration
Default XAMPP credentials are configured in `config/database.php` (`127.0.0.1`, database `skillsetu_nepal`, user `root`, blank password). For production hosting, set environment variables `SKILLSETU_DB_HOST`, `SKILLSETU_DB_NAME`, `SKILLSETU_DB_USER`, and `SKILLSETU_DB_PASS` instead of committing credentials to Git.

## 4. Seeded Demo Accounts (bcrypt `password_hash`)
| Role | Email | Password |
| :--- | :--- | :--- |
| **Student** | `sandesh@ambitionguru.edu.np` | `password` |
| **Employer (Verified)** | `hr@nepaltechworks.com` | `password` |
| **Employer (Pending)** | `careers@himalayancloud.np` | `password` |
| **Administrator** | `admin@skillsetunepal.edu.np` | `password` |

## 5. Security & Deterministic Algorithms Implemented
- `password_hash()` / `password_verify()`, PDO prepared statements, CSRF tokens (`includes/csrf.php`), XSS escaping (`e()`), session regeneration, and server-side RBAC (`require_role()`).
- **Career Compatibility:** `C = Sum(wi * si) / Sum(wi)`
- **Skill Gap:** `Gi = max(0, Ri - Si)`
- **Job Matching:** `J = 0.60S + 0.20E + 0.10L + 0.10P`
- **Readiness Indicator:** `R = 0.50S + 0.25P + 0.15E + 0.10X`
