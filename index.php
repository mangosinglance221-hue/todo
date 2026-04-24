<?php
session_start();

// Basic session protection
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$first_name = $_SESSION['first_name'] ?? 'Student';
$last_name = $_SESSION['last_name'] ?? '';
$role = $_SESSION['role'] ?? 'student';
$full_name = trim($first_name . ' ' . $last_name);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Student Information and Enrollment Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-green: #198754;
            --dark-green: #146c43;
            --light-green: #eaf7f0;
            --soft-green: #dff3e8;
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --white: #ffffff;
            --border-color: #d9e7de;
            --shadow-soft: 0 12px 35px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 16px 40px rgba(25, 135, 84, 0.18);
            --sidebar-width: 270px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background:
                linear-gradient(135deg, rgba(25, 135, 84, 0.05), rgba(255, 255, 255, 0.96)),
                linear-gradient(45deg, #f7fbf8, #eef8f2);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .site-header {
            background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
            color: var(--white);
            padding: 16px 0;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .brand-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.3px;
        }

        .brand-subtitle {
            font-size: 0.90rem;
            margin: 2px 0 0;
            opacity: 0.92;
        }

        .dashboard-shell {
            flex: 1;
            display: flex;
            min-height: calc(100vh - 132px);
        }

        .sidebar {
            width: var(--sidebar-width);
            background: #ffffff;
            border-right: 1px solid #e6efe9;
            padding: 24px 18px;
            box-shadow: 4px 0 18px rgba(0, 0, 0, 0.03);
        }

        .sidebar-card {
            background: linear-gradient(160deg, var(--primary-green), var(--dark-green));
            color: white;
            border-radius: 20px;
            padding: 20px 18px;
            margin-bottom: 22px;
            box-shadow: var(--shadow-soft);
        }

        .sidebar-card h5 {
            margin: 0 0 6px;
            font-size: 1.05rem;
            font-weight: 700;
        }

        .sidebar-card p {
            margin: 0;
            font-size: 0.90rem;
            opacity: 0.95;
        }

        .sidebar-section-title {
            font-size: 0.78rem;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin: 18px 0 10px;
            padding-left: 10px;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-nav li {
            margin-bottom: 8px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #374151;
            padding: 12px 14px;
            border-radius: 14px;
            font-weight: 500;
            transition: all 0.25s ease;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: var(--light-green);
            color: var(--primary-green);
        }

        .sidebar-nav .nav-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: #f3faf6;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            color: var(--primary-green);
            font-weight: 700;
        }

        .main-content {
            flex: 1;
            padding: 28px;
        }

        .welcome-banner {
            background: linear-gradient(135deg, rgba(25, 135, 84, 0.08), rgba(25, 135, 84, 0.03));
            border: 1px solid #dcefe3;
            border-radius: 24px;
            padding: 28px;
            box-shadow: var(--shadow-soft);
            margin-bottom: 24px;
        }

        .welcome-banner h2 {
            font-size: 1.9rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .welcome-banner p {
            margin-bottom: 0;
            color: var(--text-muted);
            font-size: 1rem;
            line-height: 1.7;
        }

        .dashboard-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 22px;
            border: 1px solid #e8f1eb;
            box-shadow: var(--shadow-soft);
            height: 100%;
            transition: all 0.25s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }

        .card-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: var(--light-green);
            color: var(--primary-green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .dashboard-card h5 {
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .dashboard-card p {
            margin: 0;
            color: var(--text-muted);
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .section-box {
            background: #ffffff;
            border-radius: 22px;
            padding: 24px;
            border: 1px solid #e8f1eb;
            box-shadow: var(--shadow-soft);
            margin-top: 24px;
        }

        .section-title {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .info-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .info-list li {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid #edf4ef;
            font-size: 0.96rem;
        }

        .info-list li:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .info-value {
            color: var(--text-dark);
            font-weight: 600;
            text-align: right;
        }

        .announcement-item,
        .notification-item {
            padding: 14px 16px;
            border: 1px solid #e7f0ea;
            border-radius: 16px;
            background: #fcfefd;
            margin-bottom: 12px;
        }

        .announcement-item:last-child,
        .notification-item:last-child {
            margin-bottom: 0;
        }

        .announcement-item h6,
        .notification-item h6 {
            margin-bottom: 6px;
            font-weight: 700;
            font-size: 0.98rem;
        }

        .announcement-item p,
        .notification-item p {
            margin: 0;
            color: var(--text-muted);
            font-size: 0.93rem;
            line-height: 1.6;
        }

        .quick-btn {
            display: inline-block;
            text-decoration: none;
            background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
            color: white;
            padding: 11px 18px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.25s ease;
            box-shadow: 0 8px 18px rgba(25, 135, 84, 0.18);
        }

        .quick-btn:hover {
            background: linear-gradient(135deg, #1b945d, #125b38);
            transform: translateY(-1px);
            color: white;
        }

        .top-user-badge {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.18);
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 0.88rem;
            font-weight: 500;
        }

        .mobile-sidebar-toggle {
            display: none;
        }

        .site-footer {
            background: #ffffff;
            border-top: 1px solid #e5efe9;
            padding: 16px 0;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.92rem;
        }

        @media (max-width: 991.98px) {
            .dashboard-shell {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #e6efe9;
                padding: 18px 15px;
            }

            .main-content {
                padding: 18px 15px 24px;
            }

            .welcome-banner h2 {
                font-size: 1.55rem;
            }

            .mobile-sidebar-toggle {
                display: inline-block;
            }
        }

        @media (max-width: 575.98px) {
            .brand-title {
                font-size: 1.05rem;
            }

            .brand-subtitle {
                font-size: 0.82rem;
            }

            .welcome-banner {
                padding: 20px;
            }

            .section-box,
            .dashboard-card {
                padding: 18px;
            }

            .info-list li {
                flex-direction: column;
                align-items: flex-start;
            }

            .info-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>

    <header class="site-header">
        <div class="container-fluid px-3 px-md-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h1 class="brand-title">Student Information and Enrollment Management System</h1>
                    <p class="brand-subtitle">Clean, modern, and organized student dashboard</p>
                </div>
                <div class="top-user-badge">
                    Welcome, <?php echo htmlspecialchars($full_name); ?>
                </div>
            </div>
        </div>
    </header>

    <div class="dashboard-shell">
        <aside class="sidebar">
            <div class="sidebar-card">
                <h5><?php echo htmlspecialchars($full_name); ?></h5>
                <p><?php echo ucfirst(htmlspecialchars($role)); ?> Account</p>
            </div>

            <div class="sidebar-section-title">Main Menu</div>
            <ul class="sidebar-nav">
                <li><a href="index.php" class="active"><span class="nav-icon">D</span> Dashboard / Home</a></li>
                <li><a href="../student_profile.php"><span class="nav-icon">P</span> Student Profile</a></li>
                <li><a href="#"><span class="nav-icon">E</span> Enrollment Information</a></li>
                <li><a href="#"><span class="nav-icon">S</span> Subjects / Courses</a></li>
                <li><a href="#"><span class="nav-icon">A</span> Announcements</a></li>
                <li><a href="#"><span class="nav-icon">N</span> Notifications</a></li>
                <li><a href="#"><span class="nav-icon">R</span> Records</a></li>
                <li><a href="#"><span class="nav-icon">T</span> Schedule</a></li>
                <li><a href="#"><span class="nav-icon">G</span> Grades</a></li>
                <li><a href="#"><span class="nav-icon">C</span> Settings</a></li>
                <li><a href="logout.php"><span class="nav-icon">L</span> Logout</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="welcome-banner">
                <h2>Welcome, <?php echo htmlspecialchars($first_name); ?>!</h2>
                <p>
                    Welcome to the Student Information and Enrollment Management System.
                    This dashboard gives you quick access to your profile, enrollment details,
                    subjects, announcements, notifications, and other important student services.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="dashboard-card">
                        <div class="card-icon">PR</div>
                        <h5>Student Profile</h5>
                        <p>View and manage your personal information and account details.</p>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="dashboard-card">
                        <div class="card-icon">EN</div>
                        <h5>Enrollment Status</h5>
                        <p>Check your current enrollment records and student registration updates.</p>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="dashboard-card">
                        <div class="card-icon">SB</div>
                        <h5>Subjects</h5>
                        <p>See your enrolled subjects, course list, and academic schedule.</p>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="dashboard-card">
                        <div class="card-icon">NT</div>
                        <h5>Notifications</h5>
                        <p>Stay updated with reminders, notices, and system-generated alerts.</p>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-1">
                <div class="col-lg-5">
                    <div class="section-box">
                        <h4 class="section-title">Student Information</h4>
                        <ul class="info-list">
                            <li>
                                <span class="info-label">Full Name</span>
                                <span class="info-value"><?php echo htmlspecialchars($full_name); ?></span>
                            </li>
                            <li>
                                <span class="info-label">Role</span>
                                <span class="info-value"><?php echo ucfirst(htmlspecialchars($role)); ?></span>
                            </li>
                            <li>
                                <span class="info-label">User ID</span>
                                <span class="info-value"><?php echo htmlspecialchars($_SESSION['user_id']); ?></span>
                            </li>
                            <li>
                                <span class="info-label">Email</span>
                                <span class="info-value"><?php echo htmlspecialchars($_SESSION['email'] ?? 'Not available'); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="section-box">
                        <h4 class="section-title">Quick Actions</h4>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="../student_profile.php" class="quick-btn">View Profile</a>
                            <a href="#" class="quick-btn">Check Enrollment</a>
                            <a href="#" class="quick-btn">View Subjects</a>
                            <a href="#" class="quick-btn">Open Notifications</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="section-box">
                        <h4 class="section-title">Latest Announcements</h4>

                        <div class="announcement-item">
                            <h6>Enrollment Schedule Update</h6>
                            <p>Please check the enrollment information page for updated schedules and submission requirements.</p>
                        </div>

                        <div class="announcement-item">
                            <h6>Student Portal Reminder</h6>
                            <p>Keep your profile and contact details updated to receive important academic notices on time.</p>
                        </div>

                        <div class="announcement-item">
                            <h6>System Access Notice</h6>
                            <p>Use your registered account credentials only and make sure to logout after each session for security.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="section-box">
                        <h4 class="section-title">Recent Notifications</h4>

                        <div class="notification-item">
                            <h6>Account Login Successful</h6>
                            <p>Your account has successfully logged into the system.</p>
                        </div>

                        <div class="notification-item">
                            <h6>Profile Setup Reminder</h6>
                            <p>Complete your profile information for a better and more organized student record.</p>
                        </div>

                        <div class="notification-item">
                            <h6>Enrollment Status</h6>
                            <p>Your enrollment-related notices and updates will appear in this section.</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <footer class="site-footer">
        <div class="container">
            <span>&copy; <?php echo date('Y'); ?> Student Information and Enrollment Management System. All rights reserved.</span>
        </div>
    </footer>

</body>
</html>