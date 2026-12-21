
<?php
require_once "config.php";

/* Get search filters */
$search = trim($_GET["search"] ?? "");
$department = trim($_GET["department"] ?? "");
$year = trim($_GET["year"] ?? "");

/* Available departments */
$departments = [
    "Computer Science",
    "Information Technology",
    "Software Engineering"
];

/* Get available years */
$year_sql = "SELECT DISTINCT year FROM projects
             WHERE year != ''
             ORDER BY year DESC";
$year_result = $conn->query($year_sql);

/* Build search query */
$conditions = [];
$params = [];
$types = "";

if ($search !== "") {
    $conditions[] = "(
        title LIKE ?
        OR student_name LIKE ?
        OR reg_no LIKE ?
        OR department LIKE ?
        OR supervisor LIKE ?
        OR abstract LIKE ?
        OR keywords LIKE ?
    )";

    $search_term = "%" . $search . "%";

    for ($i = 0; $i < 7; $i++) {
        $params[] = $search_term;
        $types .= "s";
    }
}

if ($department !== "") {
    $conditions[] = "department = ?";
    $params[] = $department;
    $types .= "s";
}

if ($year !== "") {
    $conditions[] = "year = ?";
    $params[] = $year;
    $types .= "s";
}

$sql = "SELECT * FROM projects";

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY year DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $bind_params = [$types];

    foreach ($params as $key => $value) {
        $bind_params[] = &$params[$key];
    }

    call_user_func_array(
        [$stmt, "bind_param"],
        $bind_params
    );
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Projects | FYP Repository</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Navigation -->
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

    <!-- Projects Section -->
    <main>
        <section class="projects-section">

            <h1>Final Year Projects</h1>

            <p>
                Browse final-year projects from the Faculty of Computing,
                Bayero University Kano.
            </p>

            <!-- Search and Filters -->
            <form class="project-search" method="GET" action="projects.php">

                <input
                    type="text"
                    name="search"
                    placeholder="Search project, student, supervisor, keywords..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >

                <!-- Department Filter -->
                <select name="department">

                    <option value="">All Departments</option>

                    <?php foreach ($departments as $dept): ?>
                        <option
                            value="<?php echo htmlspecialchars($dept); ?>"
                            <?php echo ($department === $dept) ? "selected" : ""; ?>
                        >
                            <?php echo htmlspecialchars($dept); ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <!-- Year Filter -->
                <select name="year">

                    <option value="">All Years</option>

                    <?php while ($year_row = $year_result->fetch_assoc()): ?>
                        <option
                            value="<?php echo htmlspecialchars($year_row['year']); ?>"
                            <?php echo ($year === $year_row['year']) ? "selected" : ""; ?>
                        >
                            <?php echo htmlspecialchars($year_row['year']); ?>
                        </option>
                    <?php endwhile; ?>

                </select>

                <div class="filter-buttons">

                    <button type="submit" class="btn">
                        Search
                    </button>

                    <a href="projects.php" class="clear-btn">
                        Clear Filters
                    </a>

                </div>

            </form>

            <!-- Search Information -->
            <?php if ($search !== "" || $department !== "" || $year !== ""): ?>

                <p>

                    <?php if ($search !== ""): ?>
                        Search:
                        <strong><?php echo htmlspecialchars($search); ?></strong>
                    <?php endif; ?>

                    <?php if ($department !== ""): ?>
                        | Department:
                        <strong><?php echo htmlspecialchars($department); ?></strong>
                    <?php endif; ?>

                    <?php if ($year !== ""): ?>
                        | Year:
                        <strong><?php echo htmlspecialchars($year); ?></strong>
                    <?php endif; ?>

                </p>

            <?php endif; ?>

            <!-- Project Cards -->
            <?php if ($result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <div class="project-card">

                        <h3>
                            <?php echo htmlspecialchars($row['title']); ?>
                        </h3>

                        <p>
                            <strong>Student:</strong>
                            <?php echo htmlspecialchars($row['student_name']); ?>
                        </p>

                        <p>
                            <strong>Department:</strong>
                            <?php echo htmlspecialchars($row['department']); ?>
                        </p>

                        <p>
                            <strong>Year:</strong>
                            <?php echo htmlspecialchars($row['year']); ?>
                        </p>

                        <a
                            href="project-details.php?id=<?php echo (int)$row['id']; ?>"
                            class="btn"
                        >
                            View Project
                        </a>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No projects found.</p>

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
