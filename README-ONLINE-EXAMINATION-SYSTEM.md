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

## Generated PNG Diagrams

| Diagram | Asset |
|---|---|
| System architecture | [oes_system_architecture.png](docs/diagrams/oes/oes_system_architecture.png) |
| Data flow | [oes_dfd.png](docs/diagrams/oes/oes_dfd.png) |
| Use case | [oes_usecase.png](docs/diagrams/oes/oes_usecase.png) |
| Exam submission sequence | [oes_sequence.png](docs/diagrams/oes/oes_sequence.png) |
| Exam lifecycle activity | [oes_activity.png](docs/diagrams/oes/oes_activity.png) |
| Database ERD | [oes_erd.png](docs/diagrams/oes/oes_erd.png) |
| AWS deployment | [oes_aws_deployment.png](docs/diagrams/oes/oes_aws_deployment.png) |

## System Architecture

```mermaid
flowchart TD
    Users["Students, faculty, HOD"]
    Apache["Apache 2.4"]
    PHP["PHP 8 application"]
    Logic["Exam, grading and certificate logic"]
    DB[("MariaDB / MySQL")]
    Files["Uploads and certificates"]
    S3[("Private S3 backups")]

    Users -->|HTTPS| Apache --> PHP --> Logic
    Logic --> DB
    Logic --> Files
    Logic -. mysqldump .-> S3
```

Keep MariaDB on localhost or a private network, use HTTPS in production, and use an IAM role for S3. Do not store AWS access keys in application files.

## Data Flow Diagram

```mermaid
flowchart TD
    Student["Student"]
    Faculty["Faculty"]
    HOD["HOD"]
    UI["Browser UI"]
    App["PHP application"]
    DB[("MariaDB / MySQL")]
    Output["Results and certificates"]

    Student -->|Enroll, answer, view| UI
    Faculty -->|Create, grade| UI
    HOD -->|Approve, publish| UI
    UI --> App --> DB
    DB --> Output --> UI
```

## Use Case Diagram

```mermaid
flowchart TD
    Student["Student"]
    Faculty["Faculty"]
    HOD["HOD"]
    StudentUC["Enroll, take exam,<br/>view result, download certificate"]
    FacultyUC["Create questions and exams,<br/>grade coding answers"]
    HODUC["Approve exams, publish results,<br/>manage users and audit logs"]

    Student --> StudentUC
    Faculty --> FacultyUC
    HOD --> HODUC
    StudentUC --> FacultyUC
    FacultyUC --> HODUC
```

## Exam and Grading Sequence

```mermaid
sequenceDiagram
    actor Student
    participant App as OES App
    participant DB as Database
    actor Staff as Faculty / HOD

    Staff->>App: Create and approve exam
    Student->>App: Start exam
    App->>DB: Load exam
    Student->>App: Autosave and submit answers
    App->>DB: Save answers and score
    Staff->>App: Grade coding and publish result
    App->>DB: Store published result
    App-->>Student: Show result and eligible certificate
```

## Activity Diagram

```mermaid
flowchart TD
    Start(["Start"])
    Create["Faculty creates exam"]
    Approve["HOD approves exam"]
    Take["Student takes timed exam"]
    Submit["Answers autosaved and submitted"]
    Grade["Auto-grade and review coding"]
    Publish["HOD publishes result"]
    Certificate["Issue certificate if score is at least 35%"]
    End(["End"])

    Start --> Create --> Approve --> Take --> Submit --> Grade --> Publish --> Certificate --> End
```

## Core Database ERD

```mermaid
flowchart TD
    Users["Users"]
    Departments["Departments"]
    Courses["Courses"]
    Exams["Exams and questions"]
    Attempts["Exam attempts and answers"]
    Results["Results"]
    Certificates["Certificates"]
    Operations["Attendance and timetable"]

    Users --> Departments
    Departments --> Courses
    Courses --> Exams
    Exams --> Attempts
    Attempts --> Results
    Results --> Certificates
    Users --> Operations
    Courses --> Operations
```

## AWS Deployment Diagram

```mermaid
flowchart TD
    Internet["Student, faculty, and HOD browsers"]
    DNS["Domain and HTTPS/TLS"]
    SG["EC2 security group<br/>SSH, HTTP, and HTTPS"]
    EC2["Amazon EC2<br/>Amazon Linux 2023"]
    Apache["Apache 2.4"]
    PHP["PHP 8 application"]
    DB[("MariaDB on EC2")]
    IAM["EC2 IAM instance profile"]
    S3[("Private Amazon S3 bucket")]
    Cron["Daily mysqldump cron"]

    Internet --> DNS --> SG --> EC2
    EC2 --> Apache --> PHP
    PHP <--> DB
    Cron --> DB
    Cron --> IAM --> S3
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
