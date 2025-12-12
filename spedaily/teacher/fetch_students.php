<?php
// teacher/fetch_students.php
require '../auth.php';
require '../db.php';
header('Content-Type: application/json; charset=utf-8');

$class_id = intval($_GET['class_id'] ?? 0);
$output = [];

if ($class_id <= 0) {
  echo json_encode($output);
  exit;
}

try {
  // Dapatkan semua pelajar yang masih aktif dalam kelas dipilih
  $stmt = $conn->prepare("
    SELECT s.ic, s.name
    FROM enrollment e
    JOIN students s ON e.student_ic = s.ic
    WHERE e.class_id = ?
      AND (e.left_at IS NULL OR e.left_at = '0000-00-00')
    ORDER BY s.name
  ");
  $stmt->bind_param("i", $class_id);
  $stmt->execute();
  $result = $stmt->get_result();

  while ($row = $result->fetch_assoc()) {
    $output[] = [
      'ic' => $row['ic'],
      'name' => $row['name']
    ];
  }

  echo json_encode($output);
} catch (Exception $e) {
  echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>
