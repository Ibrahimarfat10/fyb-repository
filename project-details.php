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


            <div class="download-buttons">

                <a href="projects.php" class="btn">
                    Back to Projects
                </a>

                <button type="button" class="btn" onclick="downloadPDF()">
                   Download Project Details (PDF)
                </button>

            </div>

        </section>

    </main>


    <footer>

        <p>
            &copy; 2026 Faculty of Computing, Bayero University Kano.
        </p>

    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        function downloadPDF() {

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            const project = {
                title: <?php echo json_encode($project['title']); ?>,
                student: <?php echo json_encode($project['student_name']); ?>,
                reg: <?php echo json_encode($project['reg_no']); ?>,
                department: <?php echo json_encode($project['department']); ?>,
                supervisor: <?php echo json_encode($project['supervisor']); ?>,
                year: <?php echo json_encode($project['year']); ?>,
                abstract: <?php echo json_encode($project['abstract']); ?>,
                keywords: <?php echo json_encode($project['keywords']); ?>
            };

            let y = 20;

            doc.setFont("helvetica", "bold");
            doc.setFontSize(16);
            doc.text("FACULTY OF COMPUTING", 105, y, {
                align: "center"
            });

            y += 9;

            doc.setFontSize(12);
            doc.text("Bayero University Kano", 105, y, {
                align: "center"
            });

            y += 12;

            doc.setFontSize(15);
            doc.text("FINAL YEAR PROJECT DETAILS", 105, y, {
                align: "center"
            });

            y += 12;

            doc.setFontSize(11);

            function addField(label, value) {
                doc.setFont("helvetica", "bold");
                doc.text(label, 15, y);

                doc.setFont("helvetica", "normal");

                const lines = doc.splitTextToSize(
                    String(value || "Not provided"), 120
                );

                doc.text(lines, 65, y);

                y += Math.max(lines.length * 6, 8);
            }

            addField("Project Title:", project.title);
            addField("Student Name:", project.student);
            addField("Registration Number:", project.reg);
            addField("Department:", project.department);
            addField("Supervisor:", project.supervisor);
            addField("Year:", project.year);

            y += 5;

            doc.setFont("helvetica", "bold");
            doc.text("ABSTRACT", 15, y);

            y += 8;

            doc.setFont("helvetica", "normal");

            const abstractLines = doc.splitTextToSize(
                project.abstract || "Not provided", 180
            );

            abstractLines.forEach(line => {
                if (y > 275) {
                    doc.addPage();
                    y = 20;
                }

                doc.text(line, 15, y);
                y += 6;
            });

            y += 7;

            if (y > 270) {
                doc.addPage();
                y = 20;
            }

            doc.setFont("helvetica", "bold");
            doc.text("KEYWORDS", 15, y);

            y += 8;

            doc.setFont("helvetica", "normal");

            const keywordLines = doc.splitTextToSize(
                project.keywords || "Not provided", 180
            );

            doc.text(keywordLines, 15, y);

            doc.save("project-details-" + <?php echo (int)$project['id']; ?> + ".pdf");
        }
    </script>
    

</body>
</html>
```
