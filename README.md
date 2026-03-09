# 📷 QR Code Based Attendance Management System

A web-based attendance system that uses QR codes to record student attendance automatically.  
Teachers generate a QR code for each class session and students scan the QR code using their mobile devices to mark attendance.

---

# 🚀 Features

- Student signup and login
- Teacher login
- QR code generation for class sessions
- QR code scanning for attendance
- Attendance history tracking
- Attendance percentage calculation
- Admin dashboard
- Manage students and teachers
- Secure password hashing

---

# 🛠 Technologies Used

### Frontend
- HTML
- CSS
- JavaScript

### Backend
- PHP

### Database
- MySQL

### Server
- XAMPP (Apache Server)

### Libraries
- html5-qrcode (QR code scanner)
- QRCode.js (QR code generator)

---

# 🧩 System Modules

## 👨‍🎓 Student Module
- Student registration
- Student login
- Scan QR code
- View attendance records
- View attendance percentage

## 👩‍🏫 Teacher Module
- Teacher login
- Generate QR codes for sessions
- View student attendance

## 🛠 Admin Module
- Admin login
- Manage students
- Manage teachers
- Reset passwords
- View system statistics

---

# 🗄 Database Structure

The system uses the following tables:

- students
- teachers
- sessions
- attendance
- admins
- classes 

These tables store user data, class sessions, and attendance records.

---

# ⚙ How the System Works

1. Teacher logs into the system.
2. Teacher generates a QR code for the class session.
3. A unique token is created and stored in the database.
4. Students scan the QR code using their mobile devices.
5. The system verifies the token.
6. Attendance is recorded in the database.

---

# 📊 System Architecture

The system follows a three-layer architecture: