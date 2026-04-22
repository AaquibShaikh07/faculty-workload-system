📘 Faculty Workload & Lecture Allocation System

🎓 Overview

The Faculty Workload & Lecture Allocation System is a web-based academic management project designed to efficiently manage faculty details, subjects, and lecture distribution.

It is built using PHP + MySQL and deployed on an Ubuntu EC2 server with Apache2, providing a lightweight, fast, and responsive system.

🚀 Features
👨‍🏫 Faculty Management
Add faculty details
Store department and email information
📘 Subject Management
Add subjects
Assign semester details
📊 Lecture Allocation
Assign faculty to subjects
Manage lecture hours efficiently
📄 Reporting System
View all faculty data
View subject list
View lecture allocations
🎨 UI/UX
Animated gradient background
Glassmorphism design
Responsive layout
Modern dashboard interface
🛠️ Tech Stack
Layer	Technology
Frontend	HTML5, CSS3
Backend	PHP
Database	MySQL
Server	Apache2
OS	Ubuntu (EC2)
📂 Project Structure
/var/www/html/
│
├── index.php
├── db.php
├── add_faculty.php
├── add_subject.php
├── allocate.php
├── view.php
├── style.css
⚙️ Installation Guide
1️⃣ Install Dependencies
sudo apt update -y
sudo apt install apache2 mysql-server php libapache2-mod-php php-mysql -y
2️⃣ Start Services
sudo systemctl start apache2
sudo systemctl start mysql
3️⃣ Database Setup
CREATE DATABASE faculty_db;

USE faculty_db;

CREATE TABLE faculty (
    faculty_id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_name VARCHAR(100),
    department VARCHAR(100),
    email VARCHAR(100)
);

CREATE TABLE subject (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100),
    semester INT
);

CREATE TABLE lecture_allocation (
    allocation_id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT,
    subject_id INT,
    lecture_hours INT
);
🔐 Database Connection (PHP)
<?php
$conn = new mysqli("localhost", "root", "YOUR_PASSWORD", "faculty_db");

if ($conn->connect_error) {
    die("Connection failed");
}
?>
🌐 How to Run
Copy project files to:
/var/www/html/
Open browser:
http://YOUR_EC2_PUBLIC_IP/
📸 Screenshots

- Dashboard Page
- <img width="960" height="540" alt="image" src="https://github.com/user-attachments/assets/b369ac84-da16-4ba6-8aef-96025357a58b" />

- Add Faculty Page
- <img width="960" height="540" alt="image" src="https://github.com/user-attachments/assets/71c72798-a4a1-4e78-ae37-636baf7495ad" />

- Subject Page
- <img width="960" height="540" alt="image" src="https://github.com/user-attachments/assets/7e8b7273-6607-4466-97b8-39957fff9e2a" />

- Allocation Page
- <img width="960" height="540" alt="image" src="https://github.com/user-attachments/assets/1d7c1106-249e-4ad6-b2ef-badabd8a0a6a" />

- View Page
- <img width="960" height="540" alt="image" src="https://github.com/user-attachments/assets/8dff0367-8d3e-4702-bdec-7d9ee80978b7" />

📈 Future Enhancements
🔐 Admin Login System
👨‍🏫 Faculty Login Panel
📊 Graph-based workload analytics
📅 Auto timetable generator
📄 PDF report download
🔍 Search & filter system
📱 Bootstrap responsive UI upgrade
👨‍💻 Author

Aaquib Shaikh
Final Year Engineering Project
Hosted on AWS EC2 (Ubuntu + Apache)

⭐ Project Status

✔ Fully Functional
✔ Cloud Deployed
✔ Academic Ready
✔ Beginner Friendly
