Add-Type -AssemblyName System.Drawing

$diagramsDir = Join-Path $PSScriptRoot "docs\diagrams\oes"
if (!(Test-Path $diagramsDir)) {
    New-Item -ItemType Directory -Force -Path $diagramsDir | Out-Null
}

function New-Canvas([int]$w, [int]$h) {
    $bmp = New-Object System.Drawing.Bitmap $w, $h
    $g = [System.Drawing.Graphics]::FromImage($bmp)
    $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
    $g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::ClearTypeGridFit
    $g.Clear([System.Drawing.Color]::White)
    return @{ Bmp = $bmp; G = $g }
}

function Draw-Box($g, [int]$x, [int]$y, [int]$w, [int]$h, [string]$title, [string]$body, [string]$bgHex, [string]$borderHex) {
    $bg = [System.Drawing.ColorTranslator]::FromHtml($bgHex)
    $border = [System.Drawing.ColorTranslator]::FromHtml($borderHex)
    $g.FillRectangle((New-Object System.Drawing.SolidBrush($bg)), $x, $y, $w, $h)
    $g.DrawRectangle((New-Object System.Drawing.Pen($border, 2)), $x, $y, $w, $h)
    $g.FillRectangle((New-Object System.Drawing.SolidBrush($border)), $x, $y, $w, 26)

    $titleFont = New-Object System.Drawing.Font("Arial", 9.5, [System.Drawing.FontStyle]::Bold)
    $bodyFont = New-Object System.Drawing.Font("Arial", 8.5)
    $white = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::White)
    $ink = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(40, 40, 40))
    $headerRect = New-Object System.Drawing.RectangleF($x, $y, $w, 26)
    $bodyRect = New-Object System.Drawing.RectangleF(($x + 6), ($y + 32), ($w - 12), ($h - 38))
    $headerFormat = New-Object System.Drawing.StringFormat
    $headerFormat.Alignment = [System.Drawing.StringAlignment]::Center
    $headerFormat.LineAlignment = [System.Drawing.StringAlignment]::Center
    $bodyFormat = New-Object System.Drawing.StringFormat
    $bodyFormat.Alignment = [System.Drawing.StringAlignment]::Center
    $bodyFormat.LineAlignment = [System.Drawing.StringAlignment]::Center
    $g.DrawString($title, $titleFont, $white, $headerRect, $headerFormat)
    if ($body) { $g.DrawString($body, $bodyFont, $ink, $bodyRect, $bodyFormat) }
}

function Draw-Arrow($g, [int]$x1, [int]$y1, [int]$x2, [int]$y2, [string]$hexColor, [string]$label = "") {
    $color = [System.Drawing.ColorTranslator]::FromHtml($hexColor)
    $pen = New-Object System.Drawing.Pen($color, 2)
    $pen.CustomEndCap = New-Object System.Drawing.Drawing2D.AdjustableArrowCap(4, 4, $true)
    $g.DrawLine($pen, $x1, $y1, $x2, $y2)
    if ($label) {
        $font = New-Object System.Drawing.Font("Arial", 8, [System.Drawing.FontStyle]::Bold)
        $brush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(40, 40, 40))
        $labelBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(240, 245, 255))
        $mx = ($x1 + $x2) / 2
        $my = ($y1 + $y2) / 2
        $size = $g.MeasureString($label, $font)
        $g.FillRectangle($labelBrush, ($mx - $size.Width / 2), ($my - $size.Height / 2), $size.Width, $size.Height)
        $g.DrawString($label, $font, $brush, $mx, $my)
    }
}

function Save-Canvas($canvas, [string]$name) {
    $canvas.Bmp.Save((Join-Path $diagramsDir $name), [System.Drawing.Imaging.ImageFormat]::Png)
    $canvas.G.Dispose()
    $canvas.Bmp.Dispose()
}

$titleFont = New-Object System.Drawing.Font("Arial", 13, [System.Drawing.FontStyle]::Bold)
$titleBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::Navy)

# System architecture
$c = New-Canvas 920 520
$c.G.DrawString("Fig 1: Online Examination System Architecture", $titleFont, $titleBrush, 20, 15)
Draw-Box $c.G 25 120 160 90 "Users" "Student`nFaculty`nHOD / Administrator" "#E8F0FE" "#1A73E8"
Draw-Box $c.G 220 120 170 90 "Apache HTTP Server" "HTTPS entry`n2.4 web server" "#FCE8E6" "#D93025"
Draw-Box $c.G 425 120 180 90 "PHP Application" "PDO sessions`nCSRF validation`nRole routing" "#FEF7E0" "#F9AB00"
Draw-Box $c.G 640 120 230 90 "Application Resources" "HTML / CSS / JavaScript`nUploads and certificates`nChart.js" "#E6F4EA" "#1E8E3E"
Draw-Box $c.G 425 310 180 100 "MySQL / MariaDB" "Users and roles`nExams and answers`nGrades and audit logs" "#F1F3F4" "#5F6368"
Draw-Box $c.G 220 310 170 100 "EC2 IAM Role" "Temporary credentials`nLeast-privilege access" "#F3E8FD" "#9334E6"
Draw-Box $c.G 640 310 230 100 "Amazon S3" "Private encrypted backups`nmysqldump archives" "#FEF7E0" "#F9AB00"
Draw-Arrow $c.G 185 165 220 165 "#1A73E8" "HTTPS"
Draw-Arrow $c.G 390 165 425 165 "#D93025" "Request"
Draw-Arrow $c.G 605 165 640 165 "#F9AB00" "Render"
Draw-Arrow $c.G 515 210 515 310 "#1E8E3E" "SQL through PDO"
Draw-Arrow $c.G 425 360 390 360 "#9334E6" "mysqldump"
Draw-Arrow $c.G 390 340 640 340 "#9334E6" "Encrypted backup"
Save-Canvas $c "oes_system_architecture.png"

# Data flow
$c = New-Canvas 920 540
$c.G.DrawString("Fig 2: Online Examination System Data Flow Diagram", $titleFont, $titleBrush, 20, 15)
$bubbleBrush = New-Object System.Drawing.SolidBrush([System.Drawing.ColorTranslator]::FromHtml("#E8F0FE"))
$bubblePen = New-Object System.Drawing.Pen([System.Drawing.ColorTranslator]::FromHtml("#1A73E8"), 3)
$c.G.FillEllipse($bubbleBrush, 340, 180, 240, 160)
$c.G.DrawEllipse($bubblePen, 340, 180, 240, 160)
$bubbleFont = New-Object System.Drawing.Font("Arial", 11, [System.Drawing.FontStyle]::Bold)
$bubbleBrushText = New-Object System.Drawing.SolidBrush([System.Drawing.ColorTranslator]::FromHtml("#1B365D"))
$sf = New-Object System.Drawing.StringFormat
$sf.Alignment = [System.Drawing.StringAlignment]::Center
$sf.LineAlignment = [System.Drawing.StringAlignment]::Center
$c.G.DrawString("0.0`nOnline Examination`nSystem", $bubbleFont, $bubbleBrushText, 460, 260, $sf)
Draw-Box $c.G 30 85 170 75 "Student" "Enroll`nTake exam`nView result" "#E8F0FE" "#1A73E8"
Draw-Box $c.G 30 360 170 75 "Faculty" "Create questions`nGrade coding`nManage attendance" "#FEF7E0" "#F9AB00"
Draw-Box $c.G 720 85 170 75 "HOD / Admin" "Approve exam`nPublish result`nManage users" "#FCE8E6" "#D93025"
Draw-Box $c.G 720 360 170 75 "Certificate System" "Score certificate`nQR verification" "#E6F4EA" "#1E8E3E"
Draw-Box $c.G 360 420 200 65 "D1: MySQL / MariaDB" "Core application data" "#F1F3F4" "#5F6368"
Draw-Arrow $c.G 200 120 360 200 "#1A73E8" "Answers and requests"
Draw-Arrow $c.G 360 230 200 140 "#1A73E8" "Results and certificates"
Draw-Arrow $c.G 200 390 360 300 "#F9AB00" "Exam and grade data"
Draw-Arrow $c.G 360 320 200 410 "#F9AB00" "Reports"
Draw-Arrow $c.G 720 120 580 200 "#D93025" "Approval and publication"
Draw-Arrow $c.G 580 300 720 390 "#1E8E3E" "Certificate records"
Draw-Arrow $c.G 440 340 440 420 "#5F6368" "Write"
Draw-Arrow $c.G 480 420 480 340 "#5F6368" "Read"
Save-Canvas $c "oes_dfd.png"

# Use case
$c = New-Canvas 920 600
$c.G.DrawString("Fig 3: Online Examination System Use Case Diagram", $titleFont, $titleBrush, 20, 15)
$systemPen = New-Object System.Drawing.Pen([System.Drawing.ColorTranslator]::FromHtml("#1B365D"), 2)
$c.G.DrawRectangle($systemPen, 260, 50, 420, 530)
Draw-Box $c.G 40 130 160 80 "Student" "Exam participant`nCertificate viewer" "#E8F0FE" "#1A73E8"
Draw-Box $c.G 40 340 160 80 "Faculty" "Question author`nExam grader" "#FEF7E0" "#F9AB00"
Draw-Box $c.G 720 220 170 80 "HOD / Admin" "Approver`nSystem administrator" "#FCE8E6" "#D93025"
$useCases = @(
    @(310, 80, "Register / Sign In"),
    @(310, 130, "Enroll in Course"),
    @(310, 180, "Take Timed Exam"),
    @(310, 230, "View Result / Rank"),
    @(310, 280, "Download Certificate"),
    @(310, 330, "Create Questions / Exam"),
    @(310, 380, "Manage Attendance"),
    @(310, 430, "Evaluate Coding Answer"),
    @(310, 480, "Approve / Publish Exam"),
    @(310, 530, "Manage Users / Audit Logs")
)
foreach ($uc in $useCases) {
    $bg = New-Object System.Drawing.SolidBrush([System.Drawing.ColorTranslator]::FromHtml("#FAFAFA"))
    $border = New-Object System.Drawing.Pen([System.Drawing.ColorTranslator]::FromHtml("#1A73E8"), 1.5)
    $c.G.FillEllipse($bg, $uc[0], $uc[1], 300, 38)
    $c.G.DrawEllipse($border, $uc[0], $uc[1], 300, 38)
    $font = New-Object System.Drawing.Font("Arial", 8.5, [System.Drawing.FontStyle]::Bold)
    $ink = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(40, 40, 40))
    $c.G.DrawString($uc[2], $font, $ink, ($uc[0] + 150), ($uc[1] + 19), $sf)
}
$linkPen = New-Object System.Drawing.Pen([System.Drawing.Color]::Gray, 1.2)
$linkPen.DashStyle = [System.Drawing.Drawing2D.DashStyle]::Dash
$c.G.DrawLine($linkPen, 200, 160, 310, 99)
$c.G.DrawLine($linkPen, 200, 170, 310, 199)
$c.G.DrawLine($linkPen, 200, 180, 310, 249)
$c.G.DrawLine($linkPen, 200, 190, 310, 299)
$c.G.DrawLine($linkPen, 200, 360, 310, 349)
$c.G.DrawLine($linkPen, 200, 380, 310, 449)
$c.G.DrawLine($linkPen, 720, 260, 610, 499)
$c.G.DrawLine($linkPen, 720, 280, 610, 549)
Save-Canvas $c "oes_usecase.png"

# Exam sequence
$c = New-Canvas 920 520
$c.G.DrawString("Fig 4: UML Sequence Diagram - Exam Submission and Grading", $titleFont, $titleBrush, 20, 15)
$actors = @(
    @(30, "Student"),
    @(190, "Exam Controller"),
    @(350, "PHP Services"),
    @(510, "Database"),
    @(670, "Faculty / HOD")
)
foreach ($actor in $actors) {
    Draw-Box $c.G $actor[0] 55 150 40 $actor[1] "" "#E8F0FE" "#1A73E8"
}
$lifePen = New-Object System.Drawing.Pen([System.Drawing.Color]::LightGray, 1.5)
$lifePen.DashStyle = [System.Drawing.Drawing2D.DashStyle]::Dash
foreach ($x in @(105,265,425,585,745)) { $c.G.DrawLine($lifePen, $x, 95, $x, 480) }
Draw-Arrow $c.G 105 120 265 120 "#1A73E8" "1: Open approved exam"
Draw-Arrow $c.G 265 150 425 150 "#F9AB00" "2: Validate time window"
Draw-Arrow $c.G 425 180 585 180 "#1E8E3E" "3: Load questions"
Draw-Arrow $c.G 585 210 425 210 "#5F6368" "4: Exam data"
Draw-Arrow $c.G 105 250 265 250 "#1A73E8" "5: Submit or autosave answers"
Draw-Arrow $c.G 265 280 425 280 "#F9AB00" "6: Grade objective answers"
Draw-Arrow $c.G 425 310 585 310 "#1E8E3E" "7: Save answers and result"
Draw-Arrow $c.G 745 350 425 350 "#D93025" "8: Evaluate coding answers"
Draw-Arrow $c.G 745 390 425 390 "#D93025" "9: Publish approved result"
Draw-Arrow $c.G 425 420 585 420 "#1E8E3E" "10: Issue certificate when eligible"
Draw-Arrow $c.G 585 450 105 450 "#1E8E3E" "11: Certificate ID and verification QR"
Save-Canvas $c "oes_sequence.png"

# Activity diagram
$c = New-Canvas 920 520
$c.G.DrawString("Fig 5: Exam Lifecycle Activity Diagram", $titleFont, $titleBrush, 20, 15)
$steps = @(
    "Sign in",
    "Faculty creates exam",
    "HOD approves exam",
    "Student starts exam",
    "Submit or time expires",
    "Auto-grade objective items",
    "Faculty grades coding",
    "HOD publishes result",
    "Generate certificate"
)
for ($i = 0; $i -lt $steps.Length; $i++) {
    $row = [Math]::Floor($i / 3)
    $col = $i % 3
    $x = 100 + $col * 250
    $y = 70 + $row * 120
    Draw-Box $c.G $x $y 210 60 ("Step " + ($i + 1)) $steps[$i] "#E8F0FE" "#1A73E8"
    if ($i -gt 0) {
        $prevRow = [Math]::Floor(($i - 1) / 3)
        $prevCol = ($i - 1) % 3
        $px = 100 + $prevCol * 250 + 210
        $py = 70 + $prevRow * 120 + 30
        if ($prevRow -eq $row) {
            Draw-Arrow $c.G $px $py $x $($y + 30) "#1A73E8"
        } else {
            Draw-Arrow $c.G ($x + 105) $($y - 60) ($x + 105) $y "#1A73E8"
        }
    }
}
Save-Canvas $c "oes_activity.png"

# ERD
$c = New-Canvas 980 680
$c.G.DrawString("Fig 6: Online Examination System ERD", $titleFont, $titleBrush, 20, 15)
function Draw-ERTable($g, [int]$x, [int]$y, [int]$w, [string]$name, [string[]]$cols) {
    $headerH = 24
    $rowH = 16
    $h = $headerH + ($cols.Length * $rowH) + 6
    $g.FillRectangle((New-Object System.Drawing.SolidBrush([System.Drawing.ColorTranslator]::FromHtml("#FAFAFA"))), $x, $y, $w, $h)
    $g.DrawRectangle((New-Object System.Drawing.Pen([System.Drawing.ColorTranslator]::FromHtml("#1B365D"), 1.5)), $x, $y, $w, $h)
    $g.FillRectangle((New-Object System.Drawing.SolidBrush([System.Drawing.ColorTranslator]::FromHtml("#1B365D"))), $x, $y, $w, $headerH)
    $font = New-Object System.Drawing.Font("Arial", 9, [System.Drawing.FontStyle]::Bold)
    $white = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::White)
    $g.DrawString($name, $font, $white, ($x + 8), ($y + 5))
    $colFont = New-Object System.Drawing.Font("Consolas", 7.5)
    $ink = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(40, 40, 40))
    $cy = $y + $headerH + 4
    foreach ($col in $cols) {
        $g.DrawString($col, $colFont, $ink, ($x + 6), $cy)
        $cy += $rowH
    }
}
Draw-ERTable $c.G 30 55 180 "USERS" @("PK id","name","email","password","role","status")
Draw-ERTable $c.G 260 55 180 "DEPARTMENTS" @("PK id","name","code","status")
Draw-ERTable $c.G 490 55 180 "COURSES" @("PK id","name","department_id FK","status")
Draw-ERTable $c.G 720 55 230 "FACULTY_STUDENT" @("PK id","faculty_id FK","student_id FK","unique pair")
Draw-ERTable $c.G 30 240 180 "EXAMS" @("PK id","faculty_id FK","course_id FK","status","start_time","end_time")
Draw-ERTable $c.G 260 240 180 "QUESTIONS" @("PK id","exam_id FK","type","marks","answer")
Draw-ERTable $c.G 490 240 180 "EXAM_ATTEMPTS" @("PK id","exam_id FK","student_id FK","score","submitted_at")
Draw-ERTable $c.G 720 240 230 "ANSWERS" @("PK id","attempt_id FK","question_id FK","answer_text","grading_status")
Draw-ERTable $c.G 30 430 180 "ATTENDANCE" @("PK id","faculty_id FK","student_id FK","date","status")
Draw-ERTable $c.G 260 430 180 "TIMETABLE" @("PK id","faculty_id FK","course_id FK","date","time_slot")
Draw-ERTable $c.G 490 430 180 "RESULTS" @("PK id","attempt_id FK","percentage","rank","published")
Draw-ERTable $c.G 720 430 230 "CERTIFICATES" @("PK id","student_id FK","certificate_id","type","sha256_token")
$linePen = New-Object System.Drawing.Pen([System.Drawing.Color]::Gray, 1.5)
$relationships = @(
    @(210,120,260,120),@(440,120,490,120),@(670,120,720,120),
    @(210,280,260,280),@(440,280,490,280),@(670,280,720,280),
    @(210,470,260,470),@(440,470,490,470),@(670,470,720,470)
)
foreach ($r in $relationships) { $c.G.DrawLine($linePen, $r[0], $r[1], $r[2], $r[3]) }
Save-Canvas $c "oes_erd.png"

# AWS deployment
$c = New-Canvas 920 520
$c.G.DrawString("Fig 7: AWS EC2 Deployment Architecture", $titleFont, $titleBrush, 20, 15)
$vpcPen = New-Object System.Drawing.Pen([System.Drawing.ColorTranslator]::FromHtml("#FF9900"), 2)
$vpcPen.DashStyle = [System.Drawing.Drawing2D.DashStyle]::Dash
$c.G.DrawRectangle($vpcPen, 200, 55, 690, 445)
Draw-Box $c.G 20 120 140 70 "Internet Users" "Student`nFaculty / HOD" "#E8F0FE" "#1A73E8"
Draw-Box $c.G 225 180 150 180 "Security Group" "SSH: My IP`nHTTP: 80`nHTTPS: 443" "#F1F3F4" "#5F6368"
Draw-Box $c.G 410 100 260 380 "Amazon EC2" "Amazon Linux 2023`nApache 2.4`nPHP 8 + MariaDB`nPHP application" "#E8F0FE" "#1A73E8"
Draw-Box $c.G 705 140 165 95 "IAM Instance Profile" "Temporary credentials`nS3 backup access" "#F3E8FD" "#9334E6"
Draw-Box $c.G 705 280 165 140 "Amazon S3" "Private bucket`nEncrypted backups`nPublic access blocked" "#FEF7E0" "#F9AB00"
Draw-Arrow $c.G 160 155 225 210 "#1A73E8" "HTTPS"
Draw-Arrow $c.G 375 270 410 170 "#D93025" "Forward"
Draw-Arrow $c.G 670 320 705 340 "#F9AB00" "Daily backup"
Draw-Arrow $c.G 705 185 670 300 "#9334E6" "Credentials"
Save-Canvas $c "oes_aws_deployment.png"

Write-Host "Generated 7 OES PNG diagrams in $diagramsDir"
