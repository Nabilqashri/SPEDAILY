<?php
require '../auth.php';
require '../db.php';

$id = intval($_GET['id'] ?? 0);
$teacher_ic = $_SESSION['ic'];

if ($id > 0) {
  $stmt = $conn->prepare("DELETE FROM weekly_reports WHERE id = ? AND teacher_ic = ?");
  $stmt->bind_param("is", $id, $teacher_ic);
  $stmt->execute();
}

header("Location: teacher_weekly_report.php");
exit;
