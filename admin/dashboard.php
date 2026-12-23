
<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: ../login.php");
    exit();
}

$delete_message = "";

if (isset($_SESSION["delete_message"])) {
    $delete_message = $_SESSION["delete_message"];
    unset($_SESSION["delete_message"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | FYP Repository</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            color: #263238;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #0b3d2e;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
        }

        .sidebar h2 {
            font-size: 23px;
            margin-bottom: 45px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #e0eee9;
            padding: 14px 16px;
            margin-bottom: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #17634c;
            color: white;
        }

        .sidebar .logout {
            margin-top: auto;
            background: #8b2525;
        }

        .sidebar .logout:hover {
            background: #a83232;
        }

        /* Main content */
        .main-content {
            flex: 1;
            padding: 35px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 28px;
            color: #0b3d2e;
        }

        .admin-info {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .welcome-box {
            background: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 30px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .welcome-box h2 {
            color: #0b3d2e;
            margin-bottom: 12px;
        }

        .welcome-box p {
            color: #64748b;
            line-height: 1.7;
        }

        /* Dashboard cards */
        .section-title {
            margin-bottom: 20px;
            color: #263238;
            font-size: 21px;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
        }

        .dashboard-card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            border: 1px solid #e8eeeb;
            transition: 0.3s;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            background: #e4f2ec;
            color: #0b3d2e;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 12px;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .dashboard-card h3 {
            margin-bottom: 12px;
            color: #0b3d2e;
            font-size: 20px;
        }

        .dashboard-card p {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .btn {
            display: inline-block;
            background: #0b3d2e;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 7px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #17634c;
        }

        /* Success message */
        .alert {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
            padding: 15px 20px;
            border-radius: 9px;
            margin-bottom: 25px;
        }

        footer {
            margin-top: 45px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        /* Mobile responsive */
        @media (max-width: 1000px) {
            .dashboard-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {
            .admin-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 20px;
            }

            .sidebar h2 {
                margin-bottom: 20px;
            }

            .sidebar .logout {
                margin-top: 0;
            }

            .main-content {
                padding: 22px 16px;
            }

            .dashboard-cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">

        <h2>FYP Repository</h2>

        <a href="dashboard.php" class="active">▦ Dashboard</a>

        <a href="add-project.php">＋ Add Project</a>

        <a href="manage-projects.php">▤ Manage Projects</a>

        <a href="submissions.php">📥 Student Submissions</a>

        <a href="../index.php">⌂ View Website</a>

        <a href="../logout.php" class="logout">↪ Logout</a>

    </aside>

    <main class="main-content">

        <div class="topbar">
            <h1>Admin Dashboard</h1>

            <div class="admin-info">
                Admin: <strong>
                    <?php echo htmlspecialchars($_SESSION["admin"]); ?>
                </strong>
            </div>
        </div>

        <?php if ($delete_message !== ""): ?>
            <div class="alert">
                ✓ <?php echo htmlspecialchars($delete_message); ?>
            </div>
        <?php endif; ?>

        <section class="welcome-box">

            <h2>Welcome Back, <?php echo htmlspecialchars($_SESSION["admin"]); ?>!</h2>

            <p>
                Manage the Final Year Projects Repository from your dashboard.
                You can add new projects, manage existing records, review
                student submissions, and keep the repository organized.
            </p>

        </section>

        <h2 class="section-title">Quick Actions</h2>

        <div class="dashboard-cards">

            <!-- Add Project -->
            <div class="dashboard-card">

                <div class="card-icon">＋</div>

                <h3>Add New Project</h3>

                <p>
                    Add a new final year project to the repository
                    and make its information available to users.
                </p>

                <a href="add-project.php" class="btn">
                    Add Project →
                </a>

            </div>

            <!-- Manage Projects -->
            <div class="dashboard-card">

                <div class="card-icon">▤</div>

                <h3>Manage Projects</h3>

                <p>
                    View existing project records, update project
                    information, or delete unwanted records.
                </p>

                <a href="manage-projects.php" class="btn">
                    Manage Projects →
                </a>

            </div>

            <!-- Student Submissions -->
            <div class="dashboard-card">

                <div class="card-icon">📥</div>

                <h3>Student Submissions</h3>

                <p>
                    Review projects submitted by students.
                    Approve completed projects or reject submissions
                    that do not meet the requirements.
                </p>

                <a href="submissions.php" class="btn">
                    Review Submissions →
                </a>

            </div>

        </div>

        <footer>
            <p>
                &copy; 2026 Faculty of Computing,
                Bayero University Kano.
            </p>
        </footer>

    </main>

</div>

</body>
</html>
