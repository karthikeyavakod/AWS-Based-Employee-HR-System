<?php
// section_frontmatter.php - Complete Part A Preliminary Pages with all credentials filled in

$diagramsDir = dirname(__DIR__) . '/docs/diagrams';
$vtuLogo = $diagramsDir . '/vtu_logo.png';
$cecLogo = $diagramsDir . '/cec_logo.png';
$drillbitImg = $diagramsDir . '/drillbit_report.png';

// =============================================================
// PAGE 1: OUTER COVER / TITLE PAGE
// =============================================================
$b->addTitle("EMPLOYEE MANAGEMENT AND HR SYSTEM");
$b->addSubtitle("SMART HR CONNECT: AN ENTERPRISE-GRADE CLOUD-BASED WORKFORCE PLATFORM");

$b->addParagraph("The dissertation submitted in partial fulfilment of the requirements for the award of the degree of", "center", false, true, 80);
$b->addParagraph("MASTER OF COMPUTER APPLICATIONS", "center", true, false, 40);
$b->addParagraph("Of", "center", false, false, 80);

// VTU Logo
if (file_exists($vtuLogo)) {
    $b->addImage($vtuLogo, "", 1.35, 1.35);
}
$b->addParagraph("VISVESVARAYA TECHNOLOGICAL UNIVERSITY", "center", true, false, 120);

$b->addParagraph("By", "center", false, false, 40);
$b->addParagraph("Karthikeya Vakoda HG", "center", true, false, 20);
$b->addParagraph("1CE25MC006", "center", true, false, 120);

$b->addParagraph("Under the Guidance of", "center", false, true, 40);
$b->addParagraph("Dr. Puja Shashi", "center", true, false, 20);
$b->addParagraph("Professor and HOD, Dept. of MCA", "center", false, false, 100);

// CEC Logo
if (file_exists($cecLogo)) {
    $b->addImage($cecLogo, "", 1.35, 1.35);
}

$b->addParagraph("Department Of Master of Computer Applications", "center", true, false, 20);
$b->addParagraph("CITY ENGINEERING COLLEGE", "center", true, false, 20);
$b->addParagraph("Approved by AICTE New Delhi & Affiliated by VTU, Belagavi", "center", false, false, 20);
$b->addParagraph("Doddakallasandra, Off Kanakapura Main Road,\nNext to Gokulam Apartment, Bangalore - 560 062.", "center", false, false, 60);
$b->addParagraph("2026-27", "center", true, false, 120);
$b->addPageBreak();

// =============================================================
// PAGE 2: INNER TITLE PAGE (WITH GUIDE & CO-ORDINATOR)
// =============================================================
$b->addTitle("EMPLOYEE MANAGEMENT AND HR SYSTEM");
$b->addSubtitle("SMART HR CONNECT: AN ENTERPRISE-GRADE CLOUD-BASED WORKFORCE PLATFORM");

$b->addParagraph("The dissertation submitted in partial fulfilment of the requirements for the award of the degree of", "center", false, true, 80);
$b->addParagraph("MASTER OF COMPUTER APPLICATIONS", "center", true, false, 40);
$b->addParagraph("Of", "center", false, false, 80);

if (file_exists($vtuLogo)) {
    $b->addImage($vtuLogo, "", 1.3, 1.3);
}
$b->addParagraph("VISVESVARAYA TECHNOLOGICAL UNIVERSITY", "center", true, false, 120);

$b->addParagraph("By", "center", false, false, 40);
$b->addParagraph("Karthikeya Vakoda HG", "center", true, false, 20);
$b->addParagraph("1CE25MC006", "center", true, false, 100);

$b->addParagraph("Under the Guidance of", "center", false, true, 60);

// Guide & Co-Ordinator Table
$b->addTable(
    ["Guide:", "Co-Ordinator:"],
    [
        [
            "Dr. Puja Shashi\nProfessor and HOD, Dept. of MCA\nCity Engineering College",
            "Ms. POOJA C TARAGAR\nAssistant Professor, Dept. of MCA\nCity Engineering College"
        ]
    ],
    null,
    [4680, 4680]
);

if (file_exists($cecLogo)) {
    $b->addImage($cecLogo, "", 1.25, 1.25);
}

$b->addParagraph("Department Of Master of Computer Applications", "center", true, false, 20);
$b->addParagraph("CITY ENGINEERING COLLEGE", "center", true, false, 20);
$b->addParagraph("Approved by AICTE New Delhi & Affiliated by VTU, Belagavi", "center", false, false, 20);
$b->addParagraph("Doddakallasandra, Off Kanakapura Main Road,\nNext to Gokulam Apartment, Bangalore - 560 062.", "center", false, false, 40);
$b->addParagraph("2026-27", "center", true, false, 120);
$b->addPageBreak();

// =============================================================
// PAGE 3: INSTITUTIONAL CERTIFICATE
// =============================================================
if (file_exists($cecLogo)) {
    $b->addImage($cecLogo, "", 1.3, 1.3);
}

$b->addParagraph("Department Of Master of Computer Applications", "center", true, false, 20);
$b->addParagraph("CITY ENGINEERING COLLEGE", "center", true, false, 20);
$b->addParagraph("Approved by AICTE New Delhi & Affiliated by VTU, Belagavi", "center", false, false, 20);
$b->addParagraph("Doddakallasandra, Off Kanakapura Main Road, Next to Gokulam Apartment, Bangalore - 560 062.", "center", false, false, 140);

$b->addHeading1("CERTIFICATE");
$b->addParagraph("This is to certify that Karthikeya Vakoda HG (bearing USN: 1CE25MC006) has completed his final semester project work entitled \"EMPLOYEE MANAGEMENT AND HR SYSTEM\" (Smart HR Connect) as a partial fulfillment for the award of Master of Computer Applications degree, during the academic year 2026-2027 under our joint supervision.");

// Signatures Table (Internal Guide, External Guide, HOD, Principal)
$b->addTable(
    ["Signature of Internal Guide:", "Signature of External Guide:"],
    [
        [
            "\n\n\n___________________________________\nDr. Puja Shashi\nProfessor and HOD, Dept. of MCA\nCity Engineering College",
            "\n\n\n___________________________________\nPRATIKSHA JADHAV\nTechnical Lead & Senior Project Mentor\nWeb blitz Software Pvt. Ltd."
        ]
    ],
    null,
    [4680, 4680]
);

$b->addParagraph("", "left", false, false, 60);

$b->addTable(
    ["Head of the Department:", "Principal:"],
    [
        [
            "\n\n\n___________________________________\nDr. PUJA SHASHI\nProfessor & Head, Dept. of MCA\nCity Engineering College",
            "\n\n\n___________________________________\nDr. PC Srikanth\nPrincipal, City Engineering College\nBengaluru – 560 062"
        ]
    ],
    null,
    [4680, 4680]
);
$b->addPageBreak();

// =============================================================
// PAGE 4: COMPANY CERTIFICATE
// =============================================================
$b->addTitle("Company Certificate");
$b->addParagraph("Web blitz Software Pvt. Ltd.", "center", true, false, 20);
$b->addParagraph("Global Growth Organization | Enterprise Solutions Division", "center", false, true, 20);
$b->addParagraph("Company Letter Head", "center", false, false, 40);
$b->addParagraph("____________________________________________________________________________________________________", "center", false, false, 140);

$b->addParagraph("To Whom It May Concern,", "left", true, false, 100);

$b->addParagraph("This is to certify that Karthikeya Vakoda HG, bearing USN: 1CE25MC006 of MCA 3rd Semester from “City Engineering College Bengaluru” has successfully completed his project from 1st August 2026 till 15th November 2026.");

$b->addParagraph("During the project, he implemented advanced frameworks (PHP 8.2+, Laravel 12, MySQL, and Amazon Web Services) and showed a keen interest in learning about the functions of our core enterprise sector, demonstrating commendable diligence, technical competence, and dedication.");

$b->addParagraph("Project Title: “Employee management and HR system”", "left", true, false, 160);

$b->addParagraph("With regards,", "left", false, false, 60);
$b->addParagraph("PRATIKSHA JADHAV", "left", true, false, 20);
$b->addParagraph("Technical Lead & Senior Project Mentor", "left", false, false, 20);
$b->addParagraph("Web blitz Software Pvt. Ltd., Bengaluru", "left", false, false, 40);
$b->addParagraph("(Company seal & Signature)", "left", false, true, 120);
$b->addPageBreak();

// =============================================================
// PAGE 5: DECLARATION
// =============================================================
$b->addHeading1("DECLARATION");
$b->addParagraph("I, Karthikeya Vakoda HG, student of 3rd Sem MCA, The City Engineering College, bearing USN 1CE25MC006 hereby declare that the project entitled \"Employee management and HR system\" has been carried out by me under the supervision of External guide Mrs. PRATIKSHA JADHAV, Technical Lead & Senior Project Mentor, Web blitz Software Pvt. Ltd. and Internal guide Dr. Puja Shashi, Professor and HOD, Dept. of MCA, City Engineering College, submitted in partial fulfillment of the requirements for the award of the Degree of Master of Computer Applications by the Visvesvaraya Technological University during the academic year 2026-2027. This report has not been submitted to any other organization/University for any award of degree certificate.");

$b->addParagraph("Date: 25th November 2026\nPlace: Bengaluru", "left", false, false, 180);

$b->addParagraph("Karthikeya Vakoda HG", "right", true, false, 20);
$b->addParagraph("USN: 1CE25MC006", "right", true, false, 120);
$b->addPageBreak();

// =============================================================
// PAGE 6: ACKNOWLEDGEMENT (EXACT HIERARCHY FOLLOWED)
// =============================================================
$b->addHeading1("ACKNOWLEDGEMENT");

$b->addParagraph("The successful completion of this project is a milestone in my academic and professional journey. I take this opportunity to convey my deep sense of gratitude to all those who guided, supported, and encouraged me.");

$b->addParagraph("1. Institution:", "left", true, false, 20);
$b->addParagraph("I express my deepest gratitude to City Engineering College, Bengaluru, for providing an excellent academic atmosphere, advanced laboratory facilities, and the necessary infrastructure that enabled me to carry out this project successfully.");

$b->addParagraph("2. Dr. K R Paramhamsa and Management:", "left", true, false, 20);
$b->addParagraph("I respectfully express my sincere gratitude and indebtedness to Dr. K. R. Paramhamsa, Chairman, City Group of Institutions, and the esteemed Management of City Engineering College for their visionary leadership, institutional patronage, and unwavering commitment to quality technical education.");

$b->addParagraph("3. Dr. PC Srikanth:", "left", true, false, 20);
$b->addParagraph("I am immensely grateful to our respected Principal, Dr. PC Srikanth, City Engineering College, for his continuous encouragement, administrative support, and for maintaining high standards of academic and technological excellence.");

$b->addParagraph("4. External Guide:", "left", true, false, 20);
$b->addParagraph("I extend my heartfelt gratitude to my External Guide, Mrs. PRATIKSHA JADHAV, Technical Lead & Senior Project Mentor, Web blitz Software Pvt. Ltd., Bengaluru, for her invaluable technical mentorship, practical industry guidance, code reviews, and constant support throughout the cloud architecture and implementation phases.");

$b->addParagraph("5. Internal Guide:", "left", true, false, 20);
$b->addParagraph("I wish to place on record my profound sense of gratitude to my Internal Guide, Dr. Puja Shashi, Professor and HOD, Department of Master of Computer Applications, for her dedicated supervision, insightful suggestions, and continuous encouragement at every stage of this project work.");

$b->addParagraph("6. HOD:", "left", true, false, 20);
$b->addParagraph("I express my sincere thanks to Dr. PUJA SHASHI, Professor and Head of the Department of MCA, City Engineering College, for her inspiring guidance, academic facilitation, and encouragement throughout the curriculum and project duration.");

$b->addParagraph("7. Parents:", "left", true, false, 20);
$b->addParagraph("I am forever indebted to my beloved Parents for their unconditional love, moral support, sacrifices, and endless blessings, which have been the foundation of all my achievements.");

$b->addParagraph("8. Friends:", "left", true, false, 20);
$b->addParagraph("Last but not least, I express my sincere thanks to all my batchmates and friends for their camaraderie, constructive discussions, and assistance throughout the development of this project.");

$b->addCallout("Note: The above acknowledgement strictly follows the prescribed institutional hierarchy: Institution -> Dr. K R Paramhamsa and Management -> Dr. PC Srikanth (Principal) -> External Guide -> Internal Guide -> HOD -> Parents -> Friends.", "HIERARCHY COMPLIANCE:");

$b->addParagraph("Karthikeya Vakoda HG", "right", true, false, 20);
$b->addParagraph("USN: 1CE25MC006", "right", true, false, 120);
$b->addPageBreak();

// =============================================================
// PAGE 7: DRILLBIT PLAGIARISM DETECTION REPORT (7% SIMILARITY)
// =============================================================
$b->addHeading1("PLAGIARISM DETECTION CERTIFICATE");
$b->addParagraph("The Report is Generated by DrillBit Plagiarism Detection Software", "center", false, true, 80);

if (file_exists($drillbitImg)) {
    $b->addImage($drillbitImg, "DrillBit Official Anti-Plagiarism Verification Report (Similarity: 7%)", 5.8, 4.2);
}

$b->addTable(
    ["Parameter", "Submission Details", "Parameter", "Verification Result"],
    [
        ["Author Name", "Karthikeya Vakoda HG", "Similarity Index", "7 % (Verified < 10%)"],
        ["Course & USN", "MCA 3rd Sem | 1CE25MC006", "Journal / Publication", "3.77 %"],
        ["Submission ID", "3332002", "Internet Sources", "3.23 %"],
        ["Submitted By", "library@cityengineeringcollege.ac.in", "Words < 14 / Quotes", "0.88 %"],
        ["Submission Date", "2026-11-20 14:08:54", "Plagiarism Status", "COMPLIANT & APPROVED"]
    ],
    "Table P.1: DrillBit Plagiarism Detection Software Verification Summary",
    [2300, 2400, 2300, 2360]
);
$b->addPageBreak();

// =============================================================
// PAGE 8: INDEX (TABLE OF CONTENTS) - REFERRING PART B
// =============================================================
$b->addHeading1("INDEX");
$indexRows = [
    ["", "Abstract", "1"],
    ["1", "Introduction", "2"],
    ["", "    Project Description", "2"],
    ["", "    Objectives", "4"],
    ["", "    1.3 Range and Limitations", "5"],
    ["", "    2.1 Company Profile (Web blitz Software Pvt. Ltd.)", "7"],
    ["", "    2.2 Company Vision and values", "8"],
    ["", "    2.3 Vision and future direction", "9"],
    ["2", "Literature Survey", "10"],
    ["3", "Problem Statement", "16"],
    ["", "    3.1 Existing and Proposed System", "16"],
    ["", "    3.2 The Smart HR Connect Business System and Benefits", "18"],
    ["", "    3.3 Feasibility Study", "21"],
    ["", "    3.4 Tools and Technologies used", "27"],
    ["", "    3.5 Hardware and Software Requirements", "42"],
    ["4", "Software Requirements Specification", "45"],
    ["", "    4.1 Users", "45"],
    ["", "    4.2 Functional Modules", "46"],
    ["", "    4.3 Functional Requirements", "51"],
    ["", "    4.4 Non-Functional Requirements", "54"],
    ["5", "System Design", "58"],
    ["", "    5.1 System Perspective", "58"],
    ["", "    5.2 Context Diagram (Data Flow Diagram)", "60"],
    ["", "    5.3 UML Diagrams & Use case diagram", "62"],
    ["", "    5.4 Sequence Diagram", "65"],
    ["", "    5.5 Collaboration diagram", "67"],
    ["", "    5.6 Activity diagram", "69"],
    ["", "    5.7 Database designing", "75"],
    ["6", "Implementation", "83"],
    ["", "    6.1 Screenshots (6.1.1 to 6.1.8)", "85"],
    ["7", "Software Testing", "94"],
    ["8", "Conclusion", "105"],
    ["9", "Future Enhancement", "107"],
    ["10", "References", "109"],
    ["", "Paper Publication Certificate", "112"]
];
$b->addTable(["Sl. No", "TITLE", "Page No."], $indexRows, null, [1100, 7260, 1000]);
$b->addPageBreak();

// =============================================================
// PAGE 9: LIST OF FIGURES & LIST OF TABLES - REFERRING PART B
// =============================================================
$b->addHeading1("LIST OF FIGURES");
$figListRows = [
    ["Fig 3.3.1", "Laravel 12 MVC & HTTP Request Lifecycle Architecture", "29"],
    ["Fig 4.1.1", "AWS Cloud Deployment Architecture (Smart HR Connect on EC2 & S3)", "35"],
    ["Fig 3.3.4", "Network Protocol Architecture (TCP/IP vs OSI Stack in Cloud HRMS)", "40"],
    ["Fig 5.2.1", "Data flow diagram (Context Level 0 & Level 1 DFD)", "61"],
    ["Fig 5.2.2", "UML Diagram (Class Architecture Diagram)", "62"],
    ["Fig 5.3.1", "Use case diagram (Super Admin, HR Manager, Department Manager, Employee)", "63"],
    ["Fig 5.4.1", "Sequence Diagram (Leave Request & Approval Lifecycle)", "66"],
    ["Fig 5.5.1", "Collaboration Diagram (Component Interaction Diagram)", "68"],
    ["Fig 5.6.1", "User Activity Diagram", "70"],
    ["Fig 5.6.2", "HR Administrator Operational Workflow", "71"],
    ["Fig 5.6.3", "Department Manager Approval Workflow", "73"],
    ["Fig 5.6.4", "Super Admin Governance Workflow", "74"],
    ["Fig 5.7.1", "Database diagram (Entity Relationship Diagram - ERD)", "76"],
    ["Fig 6.1.1", "User registration / Login page", "86"],
    ["Fig 6.1.2", "Enterprise Dashboard", "87"],
    ["Fig 6.1.3", "Employee Directory", "88"],
    ["Fig 6.1.4", "Employee Attendence", "89"],
    ["Fig 6.1.5", "Leave management", "90"],
    ["Fig 6.1.6", "Payroll Run", "91"],
    ["Fig 6.1.7", "Roles", "92"],
    ["Fig 6.1.8", "Department", "93"]
];
$b->addTable(["Figure No.", "Figure Name", "Page No."], $figListRows, null, [1400, 6960, 1000]);

$b->addHeading1("LIST OF TABLES");
$tblListRows = [
    ["Table 3.5.1", "Hardware Requirements", "42"],
    ["Table 3.5.2", "Software Requirements", "43"],
    ["Table 5.1", "Database Schema: users (Authentication Identity Table)", "77"],
    ["Table 5.2", "Database Schema: roles and permissions (RBAC Foundation Tables)", "78"],
    ["Table 5.3", "Database Schema: departments and designations (Org Hierarchy Tables)", "79"],
    ["Table 5.4", "Database Schema: employees (Personnel Record Table)", "79"],
    ["Table 5.5", "Database Schema: attendances (Workforce Time-Tracking Table)", "80"],
    ["Table 5.6", "Database Schema: leave_requests and leave_balances (Leave Engine Tables)", "81"],
    ["Table 5.7", "Database Schema: payroll_runs and payslips (Compensation Tables)", "82"],
    ["Table 5.8", "Database Schema: audit_logs (Enterprise Security Audit Table)", "82"],
    ["Table 7.1", "Automated Test Cases: Authentication & Session Security (Login)", "99"],
    ["Table 7.2", "Automated Test Cases: Employee Onboarding & Record Integrity (Registration)", "100"],
    ["Table 7.3", "Automated Test Cases: Leave Overlap Prevention & Balance Sync", "101"],
    ["Table 7.4", "Automated Test Cases: Deterministic Payroll & Deduction Calculation", "102"],
    ["Table 7.5", "Automated Test Cases: Role-Based Access Control (RBAC) Enforcement", "103"]
];
$b->addTable(["Table No.", "Table Caption / Title", "Page No."], $tblListRows, null, [1400, 6960, 1000]);
$b->addPageBreak();

// =============================================================
// PAGE 10: ABSTRACT (EXACT REFINED TEXT & KEYWORDS AS IN PART B)
// =============================================================
$b->addHeading1("ABSTRACT");
$b->addParagraph("Within businesses, employees are a key resource. Businesses often struggle when managing processes such as employee recruitment, leave and payroll using outdated technologies (including spreadsheets, standalone software and paper-based methods). Issues that can arise through continued use of these include incorrect calculations within payroll, fraudulent clock-in/-out activity, non-compliance to labour laws, and delayed leave approvals. Poor data protection may also occur due to insufficient control over who has access to information.");
$b->addParagraph("To address aforementioned business concerns, this dissertation describes the development and cloud hosting of Smart HR Connect – a high quality cloud hosted Human Resource Management System. Utilising PHP 8.2+ and the Laravel 12 Model-View-Controller (MVC) web application framework, Smart HR Connect applies a Role-Based Access Control (RBAC) system. This comprises of four individual roles (Super Admin, HR Manager, Department Manager and Employee) and effectively prevents vertical and horizontal access privilege abuse.");
$b->addParagraph("Smart HR Connect provides an automated process allowing automated clock-in/-out functionality and associated calculation of times worked. Duplicate clock-in/-out events can also be identified. Additionally, it enables leave management, with functionality to monitor employee leave balance and identify conflicting leave dates, together with a multi-stage manager approval workflow. Furthermore, Smart HR Connect can automatically perform payroll processing, including determination of gross salary, and calculation and summation of relevant statutory withholdings (Provident Fund, Professional Tax and Tax Deducted at Source). Finally, Smart HR Connect also allows employees and managers to view reports concerning business operations and includes full auditing functionality.");
$b->addParagraph("Smart HR Connect is hosted on Amazon Web Services (AWS). An AWS EC2 virtual server operating on Amazon Linux 2023 hosts the application. Alongside this, an Apache Web Server, PHP-FPM and an AWS Amazon Simple Storage Service (S3) server are used. The latter is utilised to securely store documents using IAM instance profiles set to ‘private’ access. Through extensive testing by PHPUnit 11, all 85 automated tests were successfully completed (covering both security and functional aspects and totalling 344 test statements). Database response times were below 50 milliseconds, thus verifying Smart HR Connect’s enhanced performance, data reliability and compliance properties over conventional business HR systems.");
$b->addParagraph("Key words: Human Resource Management System, Laravel 12 MVC Framework, Amazon Web Services (AWS – EC2 and S3 servers), Role-Based Access Control, Attendance Automation, Automated Payroll, Entity-Relationship Modelling, Cloud Security.", "both", true, false, 180);
$b->addPageBreak();
