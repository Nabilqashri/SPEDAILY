<?php
require '../auth.php';
require '../db.php';
include '../header.php';
include 'teacher_sidebar.php'; // ✅ sidebar dimasukkan

$teacher_ic = $_SESSION['ic'];
$teacher_name = $_SESSION['name'];

$error = '';
$success = '';

$student_ic = $_GET['student_ic'] ?? '';
$student = null;

if ($student_ic) {
  $stmt = $conn->prepare("SELECT name FROM students WHERE ic=?");
  $stmt->bind_param('s', $student_ic);
  $stmt->execute();
  $student = $stmt->get_result()->fetch_assoc();
}

// Simpan laporan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $student_ic = trim($_POST['student_ic']);
  $title = trim($_POST['title']);
  $content = trim($_POST['content']);

  if ($student_ic == '' || $title == '' || $content == '') {
    $error = "⚠️ Please fill in all fields.";
  } else {
    $ins = $conn->prepare("INSERT INTO reports (title, content, created_at) VALUES (?, ?, NOW())");
    $ins->bind_param('ss', $title, $content);
    if ($ins->execute()) $success = "✅ Report saved successfully for student $student_ic";
    else $error = "Error: " . $conn->error;
  }
}
?>

<h3><i class="bi bi-journal-plus"></i> Add Student Report</h3>
<?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>

<div class="card p-4 mt-3">
  <form method="post">
    <div class="mb-3">
      <label>Student IC</label>
      <input type="text" name="student_ic" class="form-control" value="<?=htmlspecialchars($student_ic)?>" readonly>
    </div>
    <?php if ($student): ?>
    <div class="mb-3">
      <label>Student Name</label>
      <input type="text" class="form-control" value="<?=htmlspecialchars($student['name'])?>" readonly>
    </div>
    <?php endif; ?>
    <div class="mb-3">
      <label>Report Title</label>
      <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Content</label>
      <textarea name="content" class="form-control" rows="5" required></textarea>
    </div>
    <button class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
    <a href="teacher_report.php" class="btn btn-secondary">Back</a>
  </form>
</div>

<?php include '../footer.php'; ?>
