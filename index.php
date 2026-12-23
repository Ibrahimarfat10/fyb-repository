
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FYP Repository | Faculty of Computing BUK</title>

    <link rel="stylesheet" href="css/style.css?v=5">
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
                <li><a href="submit_project.php">Submit Project</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="login.php">Admin Login</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <section class="hero">

            <div class="hero-content">

                <h1>
                    Final Year Project Repository
                </h1>

                <p>
                    Faculty of Computing, Bayero University Kano
                </p>

                <p class="hero-description">
                    Explore, search and access final-year project information
                    from the Faculty of Computing.
                </p>

                <a href="projects.php" class="btn">
                    Browse Projects
                </a>

                <a href="submit_project.php" class="btn">
                    Submit Your Project
                </a>

            </div>

        </section>

        <section class="search-section">

            <h2>Search Final Year Projects</h2>

            <p>
                Find projects by title, student, department or year.
            </p>

            <form action="projects.php" method="GET">

                <input
                    type="text"
                    name="search"
                    placeholder="Search for a project..."
                >

                <button type="submit">
                    Search
                </button>

            </form>

        </section>

        <section class="features">

            <h2>Repository Features</h2>

            <div class="feature-container">

                <div class="feature-card">
                    <h3>Search Projects</h3>
                    <p>
                        Easily search and find relevant final-year projects.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Organized Records</h3>
                    <p>
                        Projects are organized by department, year and other
                        relevant information.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Easy Access</h3>
                    <p>
                        Access project information through a simple web-based
                        platform.
                    </p>
                </div>

            </div>

        </section>

    </main>

    <footer>

        <p>
            &copy; 2026 Faculty of Computing, Bayero University Kano.
        </p>

    </footer>

</body>
</html>
