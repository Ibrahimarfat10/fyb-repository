<?php
require_once "config.php";

/* Search */
$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}

/* Department */
$department = "";

if (isset($_GET["department"])) {
    $department = trim($_GET["department"]);
}

/* Year */
$year = "";

if (isset($_GET["year"])) {
    $year = trim($_GET["year"]);
}


/* Get departments */
$department_sql = "SELECT DISTINCT department
                   FROM projects
                   WHERE department != ''
                   ORDER BY department ASC";

$department_result = $conn->query($department_sql);


/* Get years */
$year_sql = "SELECT DISTINCT year
             FROM projects
             WHERE year != ''
             ORDER BY year DESC";

$year_result = $conn->query($year_sql);


/* Get projects */

if ($search !== "" && $department !== "" && $year !== "") {

    $sql = "SELECT * FROM projects
            WHERE (
                title LIKE ?
                OR student_name LIKE ?
                OR department LIKE ?
                OR keywords LIKE ?
            )
            AND department = ?
            AND year = ?
            ORDER BY year DESC";

    $stmt = $conn->prepare($sql);

    $search_term = "%" . $search . "%";

    $stmt->bind_param(
        "ssssss",
        $search_term,
        $search_term,
        $search_term,
        $search_term,
        $department,
        $year
    );

    $stmt->execute();
    $result = $stmt->get_result();


} elseif ($search !== "" && $department !== "") {

    $sql = "SELECT * FROM projects
            WHERE (
                title LIKE ?
                OR student_name LIKE ?
                OR department LIKE ?
                OR keywords LIKE ?
            )
            AND department = ?
            ORDER BY year DESC";

    $stmt = $conn->prepare($sql);

    $search_term = "%" . $search . "%";

    $stmt->bind_param(
        "sssss",
        $search_term,
        $search_term,
        $search_term,
        $search_term,
        $department
    );

    $stmt->execute();
    $result = $stmt->get_result();


} elseif ($search !== "" && $year !== "") {

    $sql = "SELECT * FROM projects
            WHERE (
                title LIKE ?
                OR student_name LIKE ?
                OR department LIKE ?
                OR keywords LIKE ?
            )
            AND year = ?
            ORDER BY year DESC";

    $stmt = $conn->prepare($sql);

    $search_term = "%" . $search . "%";

    $stmt->bind_param(
        "sssss",
        $search_term,
        $search_term,
        $search_term,
        $search_term,
        $year
    );

    $stmt->execute();
    $result = $stmt->get_result();


} elseif ($department !== "" && $year !== "") {

    $sql = "SELECT * FROM projects
            WHERE department = ?
            AND year = ?
            ORDER BY year DESC";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ss",
        $department,
        $year
    );

    $stmt->execute();
    $result = $stmt->get_result();


} elseif ($search !== "") {

    $sql = "SELECT * FROM projects
            WHERE title LIKE ?
            OR student_name LIKE ?
            OR department LIKE ?
            OR keywords LIKE ?
            ORDER BY year DESC";

    $stmt = $conn->prepare($sql);

    $search_term = "%" . $search . "%";

    $stmt->bind_param(
        "ssss",
        $search_term,
        $search_term,
        $search_term,
        $search_term
    );

    $stmt->execute();
    $result = $stmt->get_result();


} elseif ($department !== "") {

    $sql = "SELECT * FROM projects
            WHERE department = ?
            ORDER BY year DESC";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "s",
        $department
    );

    $stmt->execute();
    $result = $stmt->get_result();


} elseif ($year !== "") {

    $sql = "SELECT * FROM projects
            WHERE year = ?
            ORDER BY year DESC";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "s",
        $year
    );

    $stmt->execute();
    $result = $stmt->get_result();


} else {

    $sql = "SELECT * FROM projects ORDER BY year DESC";

    $result = $conn->query($sql);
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

    <title>Projects | FYP Repository</title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

    
</head>

<body>

    <!-- Navigation -->
    <header>

        <nav class="navbar">

            <div class="logo">
                FYP Repository
            </div>

            <ul class="nav-links">

                <li>
                    <a href="index.php">
                        Home
                    </a>
                </li>

                <li>
                    <a href="projects.php">
                        Projects
                    </a>
                </li>

                <li>
                    <a href="#">
                        About
                    </a>
                </li>

                <li>
                    <a href="login.php">
                        Admin Login
                    </a>
                </li>

            </ul>

        </nav>

    </header>


    <!-- Projects Section -->
    <main>

        <section class="projects-section">

            <h1>
                Final Year Projects
            </h1>

            <p>
                Browse final-year projects from the Faculty of Computing,
                Bayero University Kano.
            </p>


            <!-- Search and Filters -->

            <form
                class="project-search"
                method="GET"
                action="projects.php"
            >

                <input
                    type="text"
                    name="search"
                    placeholder="Search project title, student, department..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >


                <!-- Department -->

                <select name="department">

                    <option value="">
                        All Departments
                    </option>

                    <?php while ($dept = $department_result->fetch_assoc()): ?>

                        <option
                            value="<?php echo htmlspecialchars($dept['department']); ?>"
                            <?php
                            if ($department === $dept['department']) {
                                echo "selected";
                            }
                            ?>
                        >
                            <?php
                            echo htmlspecialchars($dept['department']);
                            ?>
                        </option>

                    <?php endwhile; ?>

                </select>


                <!-- Year -->

                <select name="year">

                    <option value="">
                        All Years
                    </option>

                    <?php while ($year_row = $year_result->fetch_assoc()): ?>

                        <option
                            value="<?php echo htmlspecialchars($year_row['year']); ?>"
                            <?php
                            if ($year === $year_row['year']) {
                                echo "selected";
                            }
                            ?>
                        >
                            <?php
                            echo htmlspecialchars($year_row['year']);
                            ?>
                        </option>

                    <?php endwhile; ?>

                </select>


                <div class="filter-buttons">

                    <button type="submit" class="btn">
                        Search
                    </button>

                    <a
                        href="projects.php"
                        class="clear-btn"
                    >
                        Clear Filters
                    </a>

                </div>

            </form>


            <!-- Search Information -->

            <?php if (
                $search !== "" ||
                $department !== "" ||
                $year !== ""
            ): ?>

                <p>

                    <?php if ($search !== ""): ?>

                        Search:
                        <strong>
                            <?php echo htmlspecialchars($search); ?>
                        </strong>

                    <?php endif; ?>


                    <?php if ($department !== ""): ?>

                        | Department:
                        <strong>
                            <?php echo htmlspecialchars($department); ?>
                        </strong>

                    <?php endif; ?>


                    <?php if ($year !== ""): ?>

                        | Year:
                        <strong>
                            <?php echo htmlspecialchars($year); ?>
                        </strong>

                    <?php endif; ?>

                </p>

            <?php endif; ?>


            <!-- Project Cards -->

            <?php if ($result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <div class="project-card">

                        <h3>
                            <?php
                            echo htmlspecialchars($row['title']);
                            ?>
                        </h3>


                        <p>
                            <strong>Student:</strong>
                            <?php
                            echo htmlspecialchars($row['student_name']);
                            ?>
                        </p>


                        <p>
                            <strong>Department:</strong>
                            <?php
                            echo htmlspecialchars($row['department']);
                            ?>
                        </p>


                        <p>
                            <strong>Year:</strong>
                            <?php
                            echo htmlspecialchars($row['year']);
                            ?>
                        </p>


                        <a
                            href="project-details.php?id=<?php echo $row['id']; ?>"
                            class="btn"
                        >
                            View Project
                        </a>

                    </div>

                <?php endwhile; ?>


            <?php else: ?>

                <p>
                    No projects found.
                </p>

            <?php endif; ?>


        </section>

    </main>


    <!-- Footer -->
    <footer>

        <p>
            &copy; 2026 Faculty of Computing, Bayero University Kano.
        </p>

    </footer>

</body>

</html>