<?php
session_start();
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin["password"])) {

            $_SESSION["admin"] = $admin["username"];

            header("Location: admin/dashboard.php");
            exit();

        } else {
            $message = "Invalid password.";
        }

    } else {
        $message = "Invalid username.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | FYP Repository</title>

    <link rel="stylesheet" href="css/style.css?v=4">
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

        <section class="login-section">

            <h1>Admin Login</h1>

            <?php if ($message != ""): ?>
                <p><?php echo $message; ?></p>
            <?php endif; ?>

            <form method="POST">

                <label>Username</label>
                <input type="text" name="username" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <button type="submit" class="btn">
                    Login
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