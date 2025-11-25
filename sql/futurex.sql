-- futurex.sql
CREATE DATABASE IF NOT EXISTS futurex CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE futurex;

CREATE TABLE IF NOT EXISTS futurex_students (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  course_enrolled VARCHAR(120) DEFAULT NULL,
  profile_image VARCHAR(255) DEFAULT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
USE futurex;

-- attendance table
CREATE TABLE IF NOT EXISTS attendance (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  type ENUM('in','out') NOT NULL,
  ts TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  note VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (student_id) REFERENCES futurex_students(id) ON DELETE CASCADE
);

-- certificates table
CREATE TABLE IF NOT EXISTS certificates (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  filename VARCHAR(255) NOT NULL,
  title VARCHAR(255) DEFAULT NULL,
  uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES futurex_students(id) ON DELETE CASCADE
);

-- student progress (percentage values per student, for chart)
CREATE TABLE IF NOT EXISTS student_progress (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  course VARCHAR(120) DEFAULT NULL,
  progress_percent TINYINT UNSIGNED DEFAULT 0,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES futurex_students(id) ON DELETE CASCADE
);

-- admin users (simple table - change password after install)
CREATE TABLE IF NOT EXISTS admin_users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(120) DEFAULT 'Admin',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- seed a default admin (username: admin, password: adminpass)
INSERT INTO admin_users (username,password,name)
VALUES ('admin','adminpass','Site Admin')
ON DUPLICATE KEY UPDATE username = username;

