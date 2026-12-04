CREATE DATABASE IF NOT EXISTS nka_school CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nka_school;

CREATE TABLE IF NOT EXISTS admins (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(100) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admissions (
 id INT AUTO_INCREMENT PRIMARY KEY,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 student VARCHAR(200) NOT NULL,
 class_applying VARCHAR(50) NOT NULL,
 guardian VARCHAR(200) NOT NULL,
 contact VARCHAR(50) NOT NULL,
 subject1 VARCHAR(100) NULL,
 subject2 VARCHAR(100) NULL,
 message TEXT NULL
);

CREATE TABLE IF NOT EXISTS messages (
 id INT AUTO_INCREMENT PRIMARY KEY,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 name VARCHAR(200) NOT NULL,
 email VARCHAR(200) NOT NULL,
 message TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS notices (
 id INT AUTO_INCREMENT PRIMARY KEY,
 notice_date VARCHAR(100) NOT NULL,
 title VARCHAR(255) NOT NULL,
 body TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS gallery (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(255) NOT NULL,
 file_path VARCHAR(500) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS achievements (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(255) NOT NULL,
 description TEXT NULL,
 file_path VARCHAR(500) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Initial public content. These records preserve the three achievement picture positions.
INSERT INTO achievements (id,title,description,file_path) VALUES
(1,'Rastrapati Running Shield','A first-prize volleyball achievement by the academy''s boys'' and girls'' teams.','assets/sports-champions.jpg'),
(2,'First Prize — PABSON Volleyball Tournament (boys and girls)','A proud sporting achievement for the school community.','assets/rastrapati-running-shield.jpg'),
(3,'Table Tennis Champions','Celebrating a championship achievement in table tennis.','assets/student-achievement.jpg')
ON DUPLICATE KEY UPDATE title=VALUES(title),description=VALUES(description),file_path=VALUES(file_path);

INSERT INTO gallery (id,title,file_path) VALUES
(1,'School Calendar','assets/school-calendar.jpg'),
(2,'PABSON Volleyball Winners','assets/boys-volleyball-winner.jpg'),
(3,'Academy Logo','assets/logo.jpg'),
(4,'Student Achievement','assets/student-achievement.jpg'),
(5,'Admissions Open','assets/admission-poster.jpg'),
(6,'Rastrapati Running Shield','assets/rastrapati-running-shield.jpg'),
(7,'Sports Champions','assets/sports-champions.jpg'),
(8,'Grade 10 Students','assets/class10-students.jpg')
ON DUPLICATE KEY UPDATE title=VALUES(title),file_path=VALUES(file_path);

INSERT INTO notices (id,notice_date,title,body) VALUES
(1,'2083 Academic Session','Admissions Open','Admissions are open for the new academic session. Contact the school for current admission information.')
ON DUPLICATE KEY UPDATE notice_date=VALUES(notice_date),title=VALUES(title),body=VALUES(body);
