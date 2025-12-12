<?php
require 'auth.php'; require 'db.php';
$ic = $_GET['ic'] ?? '';
if ($ic) {
  $r = $conn->query("SELECT profile_pic FROM students WHERE ic='".$conn->real_escape_string($ic)."'")->fetch_assoc();
  if ($r && !empty($r['profile_pic']) && file_exists($r['profile_pic'])) unlink($r['profile_pic']);
  $stmt = $conn->prepare('DELETE FROM students WHERE ic=?'); $stmt->bind_param('s',$ic); $stmt->execute();
}
header('Location: student.php'); exit();
?>