
<?php
require_once "config.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $student_name = trim($_POST["student_name"] ?? "");
    $reg_no = trim($_POST["reg_no"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $supervisor = trim($_POST["supervisor"] ?? "");
    $year = intval($_POST["year"] ?? 0);
    $abstract = trim($_POST["abstract"] ?? "");
    $keywords = trim($_POST["keywords"] ?? "");

    if (
        $title && $student_name && $reg_no &&
        $department && $supervisor && $year &&
        $abstract
    ) {

        $stmt = $conn->prepare(
            "INSERT INTO project_submissions
            (title, student_name, reg_no, department,
            supervisor, year, abstract, keywords)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {

            $stmt->bind_param(
                "sssssiss",
                $title,
                $student_name,
                $reg_no,
                $department,
                $supervisor,
                $year,
                $abstract,
                $keywords
            );

            if ($stmt->execute()) {
                $message = "Your project has been submitted successfully. It is waiting for admin approval.";
                $messageType = "success";
            } else {
                $message = "Submission failed. Please try again.";
                $messageType = "error";
            }

            $stmt->close();

        } else {
            $message = "Something went wrong. Please try again.";
            $messageType = "error";
        }

    } else {
        $message = "Please complete all required fields.";
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Submit Project | FYP Repository</title>

    <link rel="stylesheet" href="css/style.css?v=5">
</head>

<body>

<header>
    <nav class="navbar">

        <div class="logo">FYP Repository</div>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="projects.php">Projects</a></li>
            <li><a href="submit_project.php">Submit Project</a></li>
        </ul>

    </nav>
</header>

<main>

    <section class="project-details">

        <h1>Submit Your Final Year Project</h1>

        <p>
            Fill in the information below to submit
            your previously completed project for review.
        </p>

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

        <form method="POST" action="" class="submission-form">

            <label>Project Title</label>
            <input type="text" name="title" required>

            <label>Student Name</label>
            <input type="text" name="student_name" required>

            <label>Registration Number</label>
            <input type="text" name="reg_no" required>

            <label>Department</label>

            <select name="department" required>
                <option value="">Select Department</option>

                <option value="Information Technology">
                    Information Technology
                </option>

                <option value="Computer Science">
                    Computer Science
                </option>

                <option value="Software Engineering">
                    Software Engineering
                </option>

            </select>

            <label>Supervisor</label>
            <input type="text" name="supervisor" required>

            <label>Project Year</label>
            <input type="number" name="year"
                   min="2000" max="2099" required>

            <label>Abstract</label>
            <textarea name="abstract" rows="6" required></textarea>

            <label>Keywords</label>
            <textarea name="keywords" rows="3"></textarea>

            <button type="submit" class="btn">
                Submit Project
            </button>

        </form>

    </section>

</main>

<footer>
    <p>
        &copy; 2026 Faculty of Computing,
        Bayero University Kano.
    </p>
</footer>

</body>
</html>
