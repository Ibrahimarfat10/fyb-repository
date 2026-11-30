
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

/* Delete project */
$sql = "DELETE FROM projects WHERE id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {
        $_SESSION["delete_message"] = "Project deleted successfully!";
    } else {
        $_SESSION["delete_message"] = "Project not found.";
    }

} else {

    $_SESSION["delete_message"] = "Error deleting project: " . $stmt->error;
}

$stmt->close();

/* Redirect to dashboard */
header("Location: dashboard.php");
exit();
?>