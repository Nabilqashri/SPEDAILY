<?php
require 'auth.php'; require 'db.php'; include 'header.php'; include 'sidebar.php';
$ic = $_GET['ic'] ?? ''; if (!$ic) header('Location: student.php');
$stmt = $conn->prepare('SELECT * FROM students WHERE ic=?'); $stmt->bind_param('s',$ic); $stmt->execute(); $student = $stmt->get_result()->fetch_assoc();
if (!$student) header('Location: student.php');
?>
<div class="card p-3" style="max-width:720px;">
  <div class="text-center"><?php if($student['profile_pic']): ?><img src="<?=htmlspecialchars($student['profile_pic'])?>" width="140" class="rounded-circle mb-2"><?php else: ?><div class="text-muted">No Photo</div><?php endif; ?></div>
  <ul class="list-group">
    <li class="list-group-item"><b>IC:</b> <?=htmlspecialchars($student['ic'])?></li>
    <li class="list-group-item"><b>Name:</b> <?=htmlspecialchars($student['name'])?></li>
    <li class="list-group-item"><b>No. OKU:</b> <?=htmlspecialchars($student['oku_no'])?></li>
    <li class="list-group-item"><b>Kategori OKU:</b> <?=htmlspecialchars($student['kategori_oku'])?></li>
    <li class="list-group-item"><b>Sesi:</b> <?=htmlspecialchars($student['sesi'])?></li>
  </ul>
  <div class="mt-3"><a href="edit_student.php?ic=<?=urlencode($student['ic'])?>" class="btn btn-warning">Edit</a> <a href="student.php" class="btn btn-secondary">Back</a></div>
</div>
<?php include 'footer.php'; ?>
