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
flowchart LR
    Users["Student, faculty,<br/>HOD or administrator"]
    Security["Apache security and<br/>HTTPS entry"]
    Apache["Apache HTTP Server 2.4"]
    PHP["PHP 8 application"]
    Boundary["Sessions, CSRF validation,<br/>role routing"]
    Logic["Question, exam, grading,<br/>certificate logic"]
    DB[("MariaDB or MySQL")]
    Files["Uploads and<br/>generated certificates"]
    IAM["EC2 IAM instance profile"]
    S3[("Private Amazon S3 backups")]

    Users -->|HTTPS| Security --> Apache --> PHP
    PHP --> Boundary --> Logic
    Logic <-->|Prepared PDO queries| DB
    Logic <-->|Read/write| Files
    Logic -. mysqldump backup .-> IAM --> S3
```

Keep MariaDB on localhost or a private network, use HTTPS in production, and use an IAM role for S3. Do not store AWS access keys in application files.

## Data Flow Diagram

```mermaid
flowchart LR
    Student["Student"]
    Faculty["Faculty"]
    HOD["HOD / administrator"]
    UI["Browser UI"]
    Auth["Session and role routing"]
    App["PHP application"]
    DB[("MariaDB / MySQL")]
    Cert["Certificate and QR service"]

    Student -->|Enrollment, answers, requests| UI
    Faculty -->|Questions, exams, grades| UI
    HOD -->|Approvals and publication| UI
    UI -->|HTTPS request| Auth --> App
    App <-->|Prepared PDO operations| DB
    App -->|Scores and student data| Cert
    Cert -->|Certificate ID and QR| App
    App -->|Result, feedback, or document| UI
```

## Use Case Diagram

```mermaid
flowchart LR
    Student["Student"]
    Faculty["Faculty"]
    HOD["HOD / administrator"]

    subgraph "Exam portal"
        Login(("Register and sign in"))
        Enroll(("Enroll in course"))
        Exam(("Take timed exam"))
        Result(("View result and rank"))
        Certificate(("Download certificate"))
    end

    subgraph "Faculty operations"
        Questions(("Create question bank"))
        Schedule(("Create scheduled exam"))
        Attendance(("Manage attendance"))
        Timetable(("Manage timetable"))
        Grade(("Evaluate coding answers"))
        Reports(("View assigned-student reports"))
    end

    subgraph "Administration"
        Approval(("Approve or reject exam"))
        Publish(("Publish result"))
        Users(("Manage users and departments"))
        Audit(("Review audit logs"))
        Backup(("Maintain S3 backups"))
    end

    Student --> Login
    Student --> Enroll
    Student --> Exam
    Student --> Result
    Student --> Certificate

    Faculty --> Login
    Faculty --> Questions
    Faculty --> Schedule
    Faculty --> Attendance
    Faculty --> Timetable
    Faculty --> Grade
    Faculty --> Reports

    HOD --> Login
    HOD --> Approval
    HOD --> Publish
    HOD --> Users
    HOD --> Audit
    HOD --> Backup
```

## Exam and Grading Sequence

```mermaid
sequenceDiagram
    actor Student
    actor Faculty
    actor HOD
    participant UI as Browser UI
    participant App as PHP Application
    participant DB as MariaDB or MySQL
    participant Cert as Certificate Service

    Faculty->>UI: Create exam and questions
    UI->>App: Submit exam
    App->>DB: Save draft exam
    DB-->>App: Exam saved
    Faculty->>UI: Submit for approval
    UI->>App: Approval request
    App->>DB: Set pending approval
    HOD->>UI: Review exam
    HOD->>UI: Approve exam
    UI->>App: Approved exam
    App->>DB: Publish approved exam

    Student->>UI: Open exam
    UI->>App: Validate role and time window
    App->>DB: Load exam and questions
    DB-->>App: Exam data
    App-->>UI: Start timer

    loop Answer autosave
        Student->>UI: Answer question
        UI->>App: Autosave answer
        App->>DB: Save answer
    end

    Student->>UI: Submit exam
    UI->>App: Final submission
    App->>DB: Save submission and objective scores
    App-->>Student: Submission confirmation
    Faculty->>UI: Review coding answers
    UI->>App: Manual grade
    App->>DB: Save manual score
    HOD->>UI: Publish result
    UI->>App: Publish result
    App->>DB: Update and publish result
    App->>Cert: Issue eligible certificate
    Cert-->>App: Certificate ID and QR
    App-->>Student: Result and certificate
```

## Activity Diagram

```mermaid
flowchart TD
    Start(["Start"])
    Login["Sign in"]
    Role{"Role?"}
    Student["Take timed exam"]
    Faculty["Create questions and exam"]
    HOD["Approve or reject exam"]
    Answers["Submit or autosave answers"]
    Objective{"Coding questions?"}
    Manual["Faculty grades coding answers"]
    Submit["Calculate and save score"]
    Publish["HOD publishes result"]
    Eligible{"Score at least 35%?"}
    Certificate["Generate Silver, Gold, or Platinum certificate"]
    Verify["Create SHA-256 token and QR code"]
    End(["End"])

    Start --> Login --> Role
    Role -->|Student| Student --> Answers
    Role -->|Faculty| Faculty --> HOD
    Role -->|HOD| HOD
    HOD -->|Approved| Student
    HOD -->|Rejected| End
    Answers -->|Time expires or submitted| Objective
    Objective -->|Yes| Manual --> Submit
    Objective -->|No| Submit
    Submit --> Publish --> Eligible
    Eligible -->|Yes| Certificate --> Verify --> End
    Eligible -->|No| End
```

## Core Database ERD

```mermaid
erDiagram
    USERS }o--o{ DEPARTMENTS : "belongs_to"
    USERS }o--o{ FACULTY_STUDENT : "faculty_or_student"
    DEPARTMENTS ||--o{ COURSES : "offers"
    COURSES ||--o{ EXAMS : "scheduled_for"
    USERS ||--o{ EXAMS : "created_by_faculty"
    EXAMS ||--o{ QUESTIONS : "contains"
    EXAMS ||--o{ EXAM_ATTEMPTS : "attempted_by"
    USERS ||--o{ EXAM_ATTEMPTS : "student_attempt"
    EXAM_ATTEMPTS ||--o{ ANSWERS : "contains"
    QUESTIONS ||--o{ ANSWERS : "answered_as"
    USERS ||--o{ ATTENDANCE : "student_or_faculty"
    COURSES ||--o{ TIMETABLE : "has_events"
    FACULTY_STUDENT }o--|| USERS : "assignments"
    EXAM_ATTEMPTS ||--o| RESULTS : "graded_as"
    USERS ||--o{ CERTIFICATES : "receives"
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
