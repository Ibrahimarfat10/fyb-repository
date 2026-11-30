```php
<?php
require_once "config.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM projects WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Project not found.");
}

$project = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Project Details | FYP Repository</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <nav class="navbar">

            <div class="logo">
                FYP Repository
            </div>

            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="projects.php">Projects</a></li>
                <li><a href="#">About</a></li>
                <li><a href="login.php">Admin Login</a></li>
            </ul>

        </nav>
    </header>


    <main>

        <section class="project-details">

            <h1>
                <?php echo htmlspecialchars($project['title']); ?>
            </h1>

            <div class="project-information">

                <p>
                    <strong>Student Name:</strong>
                    <?php echo htmlspecialchars($project['student_name']); ?>
                </p>

                <p>
                    <strong>Registration Number:</strong>
                    <?php echo htmlspecialchars($project['reg_no']); ?>
                </p>

                <p>
                    <strong>Department:</strong>
                    <?php echo htmlspecialchars($project['department']); ?>
                </p>

                <p>
                    <strong>Supervisor:</strong>
                    <?php echo htmlspecialchars($project['supervisor']); ?>
                </p>

                <p>
                    <strong>Year:</strong>
                    <?php echo htmlspecialchars($project['year']); ?>
                </p>

            </div>


            <div class="abstract">

                <h2>Abstract</h2>

                <p>
                    <?php echo htmlspecialchars($project['abstract']); ?>
                </p>

            </div>


            <div class="keywords">

                <h2>Keywords</h2>

                <p>
                    <?php echo htmlspecialchars($project['keywords']); ?>
                </p>

            </div>


            <a href="projects.php" class="btn">
                Back to Projects
            </a>

        </section>

    </main>


    <footer>

        <p>
            &copy; 2026 Faculty of Computing, Bayero University Kano.
        </p>

    </footer>

</body>
</html>
```
