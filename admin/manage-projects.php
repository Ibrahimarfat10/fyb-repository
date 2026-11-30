
<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION["admin"])) {
    header("Location: ../login.php");
    exit();
}

/* Delete message */
$delete_message = "";

if (isset($_SESSION["delete_message"])) {
    $delete_message = $_SESSION["delete_message"];
    unset($_SESSION["delete_message"]);
}

/* Get all projects */
$sql = "SELECT * FROM projects ORDER BY year DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Projects | FYP Repository</title>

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
            margin-bottom: 30px;
        }

        .topbar h1 {
            color: #0b3d2e;
            font-size: 28px;
        }

        .admin-info {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        /* Page heading */
        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-heading p {
            color: #64748b;
            margin-top: 8px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .add-btn {
            background: #0b3d2e;
            color: white;
        }

        .add-btn:hover {
            background: #17634c;
        }

        /* Alert */
        .alert {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
            padding: 15px 20px;
            border-radius: 9px;
            margin-bottom: 25px;
        }

        /* Projects table */
        .table-container {
            background: white;
            border-radius: 13px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #eaf3ef;
            color: #0b3d2e;
            text-align: left;
            padding: 16px 12px;
            font-size: 14px;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #edf0ee;
            font-size: 14px;
        }

        tr:hover td {
            background: #f8fbf9;
        }

        .project-title {
            font-weight: bold;
            color: #263238;
            max-width: 250px;
        }

        .year-badge {
            display: inline-block;
            background: #e4f2ec;
            color: #0b3d2e;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        /* Action buttons */
        .actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .view-btn {
            background: #e0f2fe;
            color: #075985;
        }

        .edit-btn {
            background: #fef3c7;
            color: #92400e;
        }

        .delete-btn {
            background: #fee2e2;
            color: #991b1b;
        }

        .view-btn:hover,
        .edit-btn:hover,
        .delete-btn:hover {
            opacity: 0.75;
        }

        .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: #64748b;
        }

        .empty-state h3 {
            color: #0b3d2e;
            margin-bottom: 10px;
        }

        footer {
            margin-top: 35px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        /* Mobile */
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
                padding: 22px 15px;
            }

            .topbar,
            .page-heading {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

</head>

<body>

<div class="admin-layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <h2>FYP Repository</h2>

        <a href="dashboard.php">▦ Dashboard</a>

        <a href="add-project.php">＋ Add Project</a>

        <a href="manage-projects.php" class="active">
            ▤ Manage Projects
        </a>

        <a href="../index.php">⌂ View Website</a>

        <a href="../logout.php" class="logout">↪ Logout</a>

    </aside>


    <!-- Main Content -->
    <main class="main-content">

        <div class="topbar">

            <h1>Manage Projects</h1>

            <div class="admin-info">
                Admin:
                <strong>
                    <?php echo htmlspecialchars($_SESSION["admin"]); ?>
                </strong>
            </div>

        </div>


        <?php if ($delete_message !== ""): ?>

            <div class="alert">
                ✓ <?php echo htmlspecialchars($delete_message); ?>
            </div>

        <?php endif; ?>


        <div class="page-heading">

            <div>
                <h2>Project Records</h2>

                <p>
                    View, edit and manage all final year projects.
                </p>
            </div>

            <a href="add-project.php" class="btn add-btn">
                + Add New Project
            </a>

        </div>


        <?php if ($result && $result->num_rows > 0): ?>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Project Title</th>
                            <th>Student Name</th>
                            <th>Department</th>
                            <th>Year</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>

                                <td class="project-title">
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['student_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['department']); ?>
                                </td>

                                <td>
                                    <span class="year-badge">
                                        <?php echo htmlspecialchars($row['year']); ?>
                                    </span>
                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="../project-details.php?id=<?php echo (int)$row['id']; ?>"
                                            class="btn view-btn">
                                            View
                                        </a>

                                        <a
                                            href="edit-project.php?id=<?php echo (int)$row['id']; ?>"
                                            class="btn edit-btn">
                                            Edit
                                        </a>

                                        <a
                                            href="delete-project.php?id=<?php echo (int)$row['id']; ?>"
                                            class="btn delete-btn"
                                            onclick="return confirm('Are you sure you want to delete this project?');">
                                            Delete
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="table-container empty-state">

                <h3>No Projects Found</h3>

                <p>
                    There are currently no projects in the repository.
                </p>

                <br>

                <a href="add-project.php" class="btn add-btn">
                    Add Your First Project
                </a>

            </div>

        <?php endif; ?>


        <footer>
            &copy; 2026 Faculty of Computing,
            Bayero University Kano.
        </footer>

    </main>

</div>

</body>
</html>
