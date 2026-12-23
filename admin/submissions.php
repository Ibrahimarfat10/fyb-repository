
<?php
session_start();
require_once "../config.php";

// Protect page
if (!isset($_SESSION["admin"])) {
    header("Location: ../login.php");
    exit;
}

$message = "";
$messageType = "";

// Handle approval or rejection
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = intval($_POST["id"] ?? 0);
    $action = $_POST["action"] ?? "";

    if ($id <= 0) {

        $message = "Invalid submission.";
        $messageType = "error";

    } elseif ($action === "approve") {

        $conn->begin_transaction();

        try {

            // Get pending submission
            $stmt = $conn->prepare(
                "SELECT * FROM project_submissions
                 WHERE id = ? AND status = 'Pending'"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();

            $submission = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$submission) {
                throw new Exception("Submission not found or already reviewed.");
            }

            // Add project to the main repository
            $stmt = $conn->prepare(
                "INSERT INTO projects
                (title, student_name, reg_no, department,
                 supervisor, year, abstract, keywords)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssssiss",
                $submission["title"],
                $submission["student_name"],
                $submission["reg_no"],
                $submission["department"],
                $submission["supervisor"],
                $submission["year"],
                $submission["abstract"],
                $submission["keywords"]
            );

            $stmt->execute();
            $stmt->close();

            // Update submission status
            $stmt = $conn->prepare(
                "UPDATE project_submissions
                 SET status = 'Approved'
                 WHERE id = ? AND status = 'Pending'"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();

            if ($stmt->affected_rows !== 1) {
                throw new Exception("Could not update submission status.");
            }

            $stmt->close();

            $conn->commit();

            $message = "Project approved successfully and added to the repository!";
            $messageType = "success";

        } catch (Exception $e) {

            $conn->rollback();

            $message = "Project approval failed. Please try again.";
            $messageType = "error";
        }

    } elseif ($action === "reject") {

        $stmt = $conn->prepare(
            "UPDATE project_submissions
             SET status = 'Rejected'
             WHERE id = ? AND status = 'Pending'"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows === 1) {
            $message = "Project submission rejected successfully!";
            $messageType = "success";
        } else {
            $message = "Submission not found or already reviewed.";
            $messageType = "error";
        }

        $stmt->close();

    } else {

        $message = "Invalid action.";
        $messageType = "error";
    }
}

// Get all submissions
$result = $conn->query(
    "SELECT * FROM project_submissions
     ORDER BY submitted_at DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Project Submissions | Admin</title>

    <link rel="stylesheet" href="../css/style.css?v=5">
</head>

<body>

<header>
    <nav class="navbar">
        <div class="logo">FYP Repository Admin</div>

        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="submissions.php">Submissions</a></li>
        </ul>
    </nav>
</header>

<main class="project-details">

    <h1>Student Project Submissions</h1>

    <p>Review submitted projects and decide whether to approve or reject them.</p>

    <?php if ($message !== ""): ?>
        <div class="alert <?php echo $messageType; ?>" role="alert">

            <span class="alert-icon">
                <?php echo $messageType === "success" ? "✓" : "!"; ?>
            </span>

            <span class="alert-text">
                <?php echo htmlspecialchars($message); ?>
            </span>

        </div>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($submission = $result->fetch_assoc()): ?>

            <div class="project-card">

                <h2>
                    <?php echo htmlspecialchars($submission["title"]); ?>
                </h2>

                <p><strong>Student:</strong>
                    <?php echo htmlspecialchars($submission["student_name"]); ?>
                </p>

                <p><strong>Registration Number:</strong>
                    <?php echo htmlspecialchars($submission["reg_no"]); ?>
                </p>

                <p><strong>Department:</strong>
                    <?php echo htmlspecialchars($submission["department"]); ?>
                </p>

                <p><strong>Supervisor:</strong>
                    <?php echo htmlspecialchars($submission["supervisor"]); ?>
                </p>

                <p><strong>Year:</strong>
                    <?php echo htmlspecialchars($submission["year"]); ?>
                </p>

                <p><strong>Abstract:</strong><br>
                    <?php echo nl2br(htmlspecialchars($submission["abstract"])); ?>
                </p>

                <p><strong>Keywords:</strong>
                    <?php echo htmlspecialchars($submission["keywords"]); ?>
                </p>

                <p><strong>Status:</strong>
                    <?php echo htmlspecialchars($submission["status"]); ?>
                </p>

                <?php if ($submission["status"] === "Pending"): ?>

                    <form method="POST" action="">

                        <input type="hidden" name="id"
                               value="<?php echo $submission["id"]; ?>">

                        <button type="submit" name="action"
                                value="approve" class="btn">
                            Approve
                        </button>

                        <button type="submit" name="action"
                                value="reject" class="btn">
                            Reject
                        </button>

                    </form>

                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No project submissions found.</p>

    <?php endif; ?>

</main>

<footer>
    <p>&copy; 2026 Faculty of Computing, Bayero University Kano.</p>
</footer>

</body>
</html>
