```php
<?php
session_start();
require_once "../config.php";

/* Check admin login */
if (!isset($_SESSION["admin"])) {
    header("Location: ../login.php");
    exit();
}

/* Get project ID */
$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

if ($id <= 0) {
    die("Invalid project ID.");
}

/* =========================
   GET PROJECT INFORMATION
   ========================= */

$sql = "SELECT * FROM projects WHERE id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Project not found.");
}

$project = $result->fetch_assoc();

$stmt->close();

$message = "";
$message_type = "";


/* =========================
   UPDATE PROJECT
   ========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $student_name = trim($_POST["student_name"] ?? "");
    $reg_no = trim($_POST["reg_no"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $supervisor = trim($_POST["supervisor"] ?? "");
    $year = trim($_POST["year"] ?? "");
    $abstract = trim($_POST["abstract"] ?? "");
    $keywords = trim($_POST["keywords"] ?? "");

    /* Check empty fields */
    if (
        $title === "" ||
        $student_name === "" ||
        $reg_no === "" ||
        $department === "" ||
        $supervisor === "" ||
        $year === "" ||
        $abstract === "" ||
        $keywords === ""
    ) {

        $message = "Please fill in all fields.";
        $message_type = "error";

    } else {

        $sql = "UPDATE projects SET
                    title = ?,
                    student_name = ?,
                    reg_no = ?,
                    department = ?,
                    supervisor = ?,
                    year = ?,
                    abstract = ?,
                    keywords = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {

            $message = "Database error: " . $conn->error;
            $message_type = "error";

        } else {

            $stmt->bind_param(
                "ssssssssi",
                $title,
                $student_name,
                $reg_no,
                $department,
                $supervisor,
                $year,
                $abstract,
                $keywords,
                $id
            );

            if ($stmt->execute()) {

                $message = "Project updated successfully!";
                $message_type = "success";

                /* Get updated project */
                $sql = "SELECT * FROM projects WHERE id = ?";

                $stmt->close();
                $stmt = $conn->prepare($sql);

                if (!$stmt) {
                    die("Database error: " . $conn->error);
                }

                $stmt->bind_param("i", $id);
                $stmt->execute();

                $result = $stmt->get_result();
                $project = $result->fetch_assoc();

            } else {

                $message = "Error updating project: " . $stmt->error;
                $message_type = "error";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Project | FYP Repository</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

    <!-- Alert styling for this page -->
    <style>

        .alert {
            width: 100%;
            box-sizing: border-box;
            padding: 18px 20px;
            margin: 20px 0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 17px;
            font-weight: 600;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .alert.success {
            background-color: #d1fae5;
            color: #065f46;
            border: 2px solid #10b981;
        }

        .alert.error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 2px solid #ef4444;
        }

        .alert-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .alert.success .alert-icon {
            background-color: #10b981;
            color: white;
        }

        .alert.error .alert-icon {
            background-color: #ef4444;
            color: white;
        }

    </style>

</head>

<body>

<header>

    <nav class="navbar">

        <div class="logo">
            FYP Repository
        </div>

        <ul class="nav-links">

            <li>
                <a href="../index.php">Home</a>
            </li>

            <li>
                <a href="../projects.php">Projects</a>
            </li>

            <li>
                <a href="dashboard.php">Dashboard</a>
            </li>

            <li>
                <a href="../logout.php">Logout</a>
            </li>

        </ul>

    </nav>

</header>


<main>

    <section class="login-section">

        <h1>Edit Project</h1>


        <?php if ($message !== ""): ?>

            <div class="alert <?php echo $message_type; ?>">

                <span class="alert-icon">

                    <?php
                    echo $message_type === "success" ? "✓" : "!";
                    ?>

                </span>

                <span>
                    <?php echo htmlspecialchars($message); ?>
                </span>

            </div>

        <?php endif; ?>


        <form method="POST">

            <!-- Project Title -->

            <label for="title">
                Project Title
            </label>

            <input
                type="text"
                id="title"
                name="title"
                value="<?php echo htmlspecialchars($project["title"] ?? ""); ?>"
                required
            >


            <!-- Student Name -->

            <label for="student_name">
                Student Name
            </label>

            <input
                type="text"
                id="student_name"
                name="student_name"
                value="<?php echo htmlspecialchars($project["student_name"] ?? ""); ?>"
                required
            >


            <!-- Registration Number -->

            <label for="reg_no">
                Registration Number
            </label>

            <input
                type="text"
                id="reg_no"
                name="reg_no"
                value="<?php echo htmlspecialchars($project["reg_no"] ?? ""); ?>"
                required
            >


            <!-- Department -->

            <label for="department">
                Department
            </label>

            <input
                type="text"
                id="department"
                name="department"
                value="<?php echo htmlspecialchars($project["department"] ?? ""); ?>"
                required
            >


            <!-- Supervisor -->

            <label for="supervisor">
                Supervisor
            </label>

            <input
                type="text"
                id="supervisor"
                name="supervisor"
                value="<?php echo htmlspecialchars($project["supervisor"] ?? ""); ?>"
                required
            >


            <!-- Year -->

            <label for="year">
                Year
            </label>

            <input
                type="number"
                id="year"
                name="year"
                value="<?php echo htmlspecialchars($project["year"] ?? ""); ?>"
                required
            >


            <!-- Abstract -->

            <label for="abstract">
                Abstract
            </label>

            <textarea
                id="abstract"
                name="abstract"
                rows="6"
                required
            ><?php echo htmlspecialchars($project["abstract"] ?? ""); ?></textarea>


            <!-- Keywords -->

            <label for="keywords">
                Keywords
            </label>

            <input
                type="text"
                id="keywords"
                name="keywords"
                value="<?php echo htmlspecialchars($project["keywords"] ?? ""); ?>"
                required
            >


            <!-- Update Button -->

            <button
                type="submit"
                class="btn"
            >
                Update Project
            </button>

        </form>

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
