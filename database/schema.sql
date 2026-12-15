CREATE DATABASE IF NOT EXISTS skillsetu_nepal
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE skillsetu_nepal;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','employer','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE student_profiles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  degree VARCHAR(80) NULL,
  college VARCHAR(150) NULL,
  location VARCHAR(100) NULL,
  career_interest VARCHAR(120) NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE skills (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  category VARCHAR(80) NOT NULL
);

CREATE TABLE student_skills (
  student_id INT UNSIGNED NOT NULL,
  skill_id INT UNSIGNED NOT NULL,
  proficiency TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (student_id, skill_id),
  FOREIGN KEY (student_id) REFERENCES student_profiles(id) ON DELETE CASCADE,
  FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE,
  CHECK (proficiency <= 100)
);

INSERT IGNORE INTO skills (name, category) VALUES
('HTML','Frontend'),('CSS','Frontend'),('JavaScript','Frontend'),
('PHP','Backend'),('MySQL','Database'),('Python','Programming'),
('Communication','Soft Skills'),('Problem Solving','Soft Skills');
