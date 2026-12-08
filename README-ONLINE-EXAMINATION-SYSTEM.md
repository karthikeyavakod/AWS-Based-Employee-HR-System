# Online Examination System (OES)

**Online Examination System** is a role-based PHP and MySQL application for conducting secure college examinations. It supports student enrollment, faculty question banks and exam creation, HOD approvals, timed exams, automated and manual grading, attendance, academic timetables, analytics, and verifiable PDF certificates.

## Main Features

| Area | Features |
|---|---|
| Students | Register and sign in, view the course catalog, take scheduled exams, autosave answers, view results, rank on the leaderboard, and download certificates |
| Faculty | Create questions and exams, assign students, manage attendance and timetable events, evaluate coding answers, and view assigned-student reports |
| HOD / Administrator | Approve or reject exams, publish results, manage users and departments, review audit logs, and oversee system activity |
| Examinations | MCQ, fill-in-the-blanks, true/false, matching, and coding questions; strict time windows and live answer autosave |
| Certificates | Silver, Gold, or Platinum awards with a unique certificate ID, SHA-256 verification token, QR code, and downloadable PDF |

A student can be assigned to multiple faculty members independently. Attendance and timetable records are isolated using unique faculty, student, and date constraints.

## Technology Stack

| Component | Technology |
|---|---|
| Frontend | HTML5, CSS3, JavaScript, Bootstrap 5.3, Bootstrap Icons, Chart.js |
| Backend | PHP 8.0+ with PDO, sessions, CSRF protection, and strict input validation |
| Database | MySQL 8.0+ or MariaDB 10.5+, InnoDB and `utf8mb4_unicode_ci` |
| Documents | Dompdf and BaconQrCode |
| Server | Apache HTTP Server 2.4 on Amazon Linux 2023 or local XAMPP |
| Cloud | Amazon EC2, private Amazon S3, and IAM Instance Profile |

## System Architecture

```mermaid
flowchart LR
    User[Student, Faculty or HOD browser]
    Apache[Apache 2.4]
    PHP[PHP 8 Application]
    DB[(MariaDB / MySQL)]
    Assets[Uploads and certificate files]
    IAM[EC2 IAM Instance Profile]
    S3[(Private Amazon S3 backups)]

    User -->|HTTPS| Apache --> PHP
    PHP <--> DB
    PHP <--> Assets
    PHP -. mysqldump and AWS CLI .-> IAM --> S3
```

Keep MariaDB on localhost or a private network, use HTTPS in production, and use an IAM role for S3. Do not store AWS access keys in application files.

## Activity Diagram

```mermaid
flowchart TD
    Start([Start]) --> Login{Sign in or register}
    Login -->|Invalid credentials| AuthError[Show error and retry] --> Login
    Login -->|Valid credentials| Role{Check user role}

    Role -->|Student| Student[Open student dashboard]
    Role -->|Faculty| Faculty[Open faculty workspace]
    Role -->|HOD| HOD[Open HOD console]

    Student --> ExamAssigned{Exam assigned and active?}
    ExamAssigned -->|No| Student
    ExamAssigned -->|Yes| StartExam[Start timed exam]
    StartExam --> Answer[Answer questions]
    Answer --> Autosave[Autosave answers]
    Autosave --> Submit{Submit exam?}
    Submit -->|No, time remaining| Answer
    Submit -->|Yes or time expired| Grade[Auto-grade objective answers]
    Grade --> SaveAttempt[Save attempt and score]
    SaveAttempt --> WaitCoding{Coding answers need review?}
    WaitCoding -->|Yes| FacultyReview[Faculty manually evaluates code]
    WaitCoding -->|No| HODPublish
    FacultyReview --> HODPublish{HOD publishes result?}
    HODPublish -->|No| End([End])
    HODPublish -->|Yes| Certificate{Score meets 35%?}
    Certificate -->|No| ResultPublished[Publish result] --> StudentResult[Student views result] --> End
    Certificate -->|Yes| Issue[Issue Silver, Gold, or Platinum certificate] --> Verify[Generate signed PDF and QR] --> ResultPublished

    Faculty --> FacultyTask{Choose faculty task}
    FacultyTask -->|Author exam| FacultyExam[Create questions and submit exam] --> End
    FacultyTask -->|Manage roster| Assignment[Assign or remove students] --> End
    FacultyTask -->|Attendance| Attendance[Mark attendance and schedule timetable] --> End
    FacultyTask -->|Evaluate| FacultyReview

    HOD --> HODTask{Choose HOD task}
    HODTask -->|Review exam| Approve[Approve, reject, or publish exam] --> End
    HODTask -->|Publish result| HODPublish
    HODTask -->|Manage users| Manage[Manage faculty and student accounts] --> End
```

## Exam and Grading Flow

1. Faculty authors questions and creates a scheduled exam.
2. Faculty submits the exam for HOD approval.
3. HOD approves, rejects, or returns the exam.
4. The student opens the exam within the approved time window.
5. The system autosaves answers and submits automatically when the time expires.
6. Objective answers are graded automatically; coding answers are evaluated manually by faculty.
7. HOD publishes the result.
8. Eligible students receive a Silver, Gold, or Platinum certificate and may verify it through its QR code or public verification page.

### Certificate Thresholds

| Percentage | Certificate |
|---:|---|
| 35.00% to 49.99% | Silver |
| 50.00% to 79.99% | Gold |
| 80.00% to 100% | Platinum |

## Local Setup

```bash
# XAMPP: place the project under C:\xampp\htdocs\
# Create and configure the database
mysql -u root -p
```

1. Copy the project into `C:\xampp\htdocs\`.
2. Create a MySQL or MariaDB database.
3. Import the supplied database schema and seed data.
4. Configure database credentials in `config/config.local.php`.
5. Start Apache and MySQL in XAMPP.
6. Open `http://localhost/online-exam-system/`.
7. Remove or protect the installer after setup.

Install PHP dependencies with Composer:

```bash
composer install
```

## AWS Deployment Summary

1. Create a private S3 bucket and an EC2 IAM role limited to backup writes.
2. Create an EC2 security group allowing SSH, HTTP, and HTTPS only.
3. Launch Amazon Linux 2023 on EC2.
4. Install Apache, PHP 8, and MariaDB.
5. Deploy the application to `/var/www/html/`.
6. Import the database and configure production credentials locally.
7. Set secure file and directory permissions.
8. Add a daily `mysqldump` cron job that uploads encrypted backups to S3.
9. Configure a domain and TLS certificate with Let's Encrypt.

For testing, verify registration and login, the complete exam lifecycle, HOD approval, manual coding evaluation, certificate thresholds, QR verification, multiple-faculty assignments, attendance isolation, and S3 backups.

## Security

- Prepared PDO statements for database operations
- Password hashing and strict role-based session routing
- CSRF validation for state-changing requests
- HTML escaping to prevent XSS
- Local-only database binding
- HTTPS and secure session cookies in production
- Least-privilege IAM access without stored AWS secrets
