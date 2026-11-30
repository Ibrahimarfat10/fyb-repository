<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION["admin"])) {
    header("Location: ../login.php");
    exit();
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST["title"];
    $student_name = $_POST["student_name"];
    $reg_no = $_POST["reg_no"];
    $department = $_POST["department"];
    $supervisor = $_POST["supervisor"];
    $year = $_POST["year"];
    $abstract = $_POST["abstract"];
    $keywords = $_POST["keywords"];

    $sql = "INSERT INTO projects
            (title, student_name, reg_no, department, supervisor, year, abstract, keywords)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssssss",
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
        $message = "Project added successfully!";
        $message_type = "success";
    } else {
        $message = "Error adding project.";
        $message_type = "error";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Project | FYP Repository</title>

    <link rel="stylesheet" href="../css/style.css">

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
            background-color: #10b981;
            color: white;
        }

        .alert.error .alert-icon {
            background-color: #ef4444;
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

            <h1>Add New Project</h1>


            <?php if ($message != ""): ?>

                <div class="alert <?php echo $message_type; ?>">

                    <span class="alert-icon">

                        <?php
                        echo $message_type == "success" ? "✓" : "!";
                        ?>

                    </span>

                    <span>
                        <?php echo htmlspecialchars($message); ?>
                    </span>

                </div>

            <?php endif; ?>


            <form method="POST">

                <label for="title">
                    Project Title
                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    required
                >


                <label for="student_name">
                    Student Name
                </label>

                <input
                    type="text"
                    id="student_name"
                    name="student_name"
                    required
                >


                <label for="reg_no">
                    Registration Number
                </label>

                <input
                    type="text"
                    id="reg_no"
                    name="reg_no"
                    required
                >


                <label for="department">
                    Department
                </label>

                <input
                    type="text"
                    id="department"
                    name="department"
                    required
                >


                <label for="supervisor">
                    Supervisor
                </label>

                <input
                    type="text"
                    id="supervisor"
                    name="supervisor"
                    required
                >


                <label for="year">
                    Year
                </label>

                <input
                    type="number"
                    id="year"
                    name="year"
                    required
                >


                <label for="abstract">
                    Abstract
                </label>

                <textarea
                    id="abstract"
                    name="abstract"
                    rows="6"
                    required
                ></textarea>


                <label for="keywords">
                    Keywords
                </label>

                <input
                    type="text"
                    id="keywords"
                    name="keywords"
                    required
                >


                <button type="submit" class="btn">
                    Add Project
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