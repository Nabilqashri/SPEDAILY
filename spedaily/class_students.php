<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
  echo "<div class='alert alert-warning'>No class selected.</div>";
  include 'footer.php'; exit;
}

// ambil maklumat class
$stmt = $conn->prepare("
  SELECT cas.id, cas.form_number, c.class_name, a.session_name, cas.homeroom_teacher
  FROM classes_academic_session cas
  JOIN classes c ON cas.class_id = c.class_id
  JOIN academic_session a ON cas.session_id = a.session_id
  WHERE cas.id = ? LIMIT 1
");
$stmt->bind_param("i",$id);
$stmt->execute();
$ci = $stmt->get_result()->fetch_assoc();
if (!$ci) {
  echo "<div class='alert alert-danger'>Class not found.</div>";
  include 'footer.php'; exit;
}

// ambil pelajar enroll utk class ni
$st = $conn->prepare("
  SELECT s.ic, s.name, s.oku_no, s.kategori_oku, e.enroll_at
  FROM enrollment e
  JOIN students s ON e.student_ic = s.ic
  WHERE e.class_id = ?
  ORDER BY s.name ASC
");
$st->bind_param("i",$id);
$st->execute();
$students = $st->get_result();
?>

<h3>Students in <?=htmlspecialchars($ci['form_number'].' '.$ci['class_name'])?> — <?=htmlspecialchars($ci['session_name'])?></h3>
<div class="card p-3">
  <div class="mb-2"><b>Homeroom:</b> <?=htmlspecialchars($ci['homeroom_teacher'] ?? '-')?></div>
  <div class="table-responsive">
    <table class="table table-bordered">
      <thead class="table-dark"><tr><th>No</th><th>IC</th><th>Name</th><th>OKU No</th><th>Enrolled At</th></tr></thead>
      <tbody>
        <?php $i=1; if ($students->num_rows==0): ?>
          <tr><td colspan="5" class="text-center text-muted">No students in this class.</td></tr>
        <?php else: while($r=$students->fetch_assoc()): ?>
          <tr>
            <td><?=$i++?></td>
            <td><?=htmlspecialchars($r['ic'])?></td>
            <td><?=htmlspecialchars($r['name'])?></td>
            <td><?=htmlspecialchars($r['oku_no'])?></td>
            <td><?=htmlspecialchars($r['enroll_at'])?></td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
  <a href="enrollment_new.php?session_id=<?=intval($_GET['session_id'] ?? 0)?>" class="btn btn-secondary">Back</a>
</div>

<?php include 'footer.php'; ?>
