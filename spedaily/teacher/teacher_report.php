<?php
require '../auth.php';
require '../db.php';
include '../header.php';
include 'teacher_sidebar.php'; // ✅ sidebar dimasukkan

$teacher_ic = $_SESSION['ic'];
$teacher_name = $_SESSION['name'];

$stmt = $conn->prepare("
  SELECT c.class_name, s.ic, s.name
  FROM enrollment e
  JOIN students s ON e.student_ic = s.ic
  JOIN classes_academic_session cas ON e.class_id = cas.id
  JOIN classes c ON cas.class_id = c.class_id
  WHERE cas.homeroom_teacher = ?
");
$stmt->bind_param('s', $teacher_name);
$stmt->execute();
$res = $stmt->get_result();
?>

<h3><i class="bi bi-file-earmark-text"></i> My Class Students</h3>
<table class="table table-bordered mt-3">
  <thead class="table-dark">
    <tr>
      <th>No</th>
      <th>Student IC</th>
      <th>Student Name</th>
      <th>Class</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    $no=1; 
    while($row=$res->fetch_assoc()): ?>
      <tr>
        <td><?=$no++?></td>
        <td><?=$row['ic']?></td>
        <td><?=$row['name']?></td>
        <td><?=$row['class_name']?></td>
        <td>
          <a href="add_weekly_report.php?student_ic=<?=$row['ic']?>" class="btn btn-sm btn-primary">
  <i class="bi bi-calendar-plus"></i> Add Weekly Report
</a>

        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php include '../footer.php'; ?>
