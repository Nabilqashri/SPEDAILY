<?php
require 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Login check
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ic'], $_POST['password'])) {
    $ic = trim($_POST['ic']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM staff WHERE ic=? AND password=?");
    $stmt->bind_param("ss", $ic, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $_SESSION['ic'] = $row['ic'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['category'] = $row['category'];

        if ($row['category'] === 'admin') {
            header("Location: ../dashboard.php");
        } elseif ($row['category'] === 'teacher') {
            header("Location: teacher_dashboard.php");
        }
        exit;
    } else {
        $error = "⚠️ Invalid IC or password!";
    }
} elseif (!isset($_SESSION['ic'])) {
    header("Location: ../login.php");
    exit;
}
?>
