<?php
require 'auth.php'; 
require 'db.php'; 
include 'header.php'; 
include 'sidebar.php';

// get classes (Form 1 example)
$classes = $conn->query("
  SELECT cas.id, c.class_name, s.session_name 
  FROM classes_academic_session cas
  JOIN classes c ON cas.class_id = c.class_id
  JOIN academic_session s ON cas.session_id = s.session_id
  WHERE cas.form_number = 1
  ORDER BY s.session_id DESC
");

$students = $conn->query("SELECT * FROM students ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $class_id = intval($_POST['class_id']);
  if (!empty($_POST['student_ic'])) {
    foreach($_POST['student_ic'] as $stu) {
      $stmt = $conn->prepare("INSERT INTO enrollment (student_ic,class_id) VALUES (?,?)");
      $stmt->bind_param('si',$stu,$class_id); 
      $stmt->execute();
    }
  }
  header("Location: enrollment.php"); 
  exit();
}
?>
<h3>Enroll Students (Form 1)</h3>
<div class="card p-3">
<form method="post">
  <div class="mb-3">
    <label>Choose Class</label>
    <select name="class_id" class="form-select" required>
      <?php while($c=$classes->fetch_assoc()): ?>
        <option value="<?=$c['id']?>"><?=htmlspecialchars($c['session_name'].' - '.$c['class_name'])?></option>
      <?php endwhile;?>
    </select>
  </div>
  <div class="mb-3">
    <label>Select Students</label><br>
    <?php while($s=$students->fetch_assoc()): ?>
      <input type="checkbox" name="student_ic[]" value="<?=htmlspecialchars($s['ic'])?>"> 
      <?=htmlspecialchars($s['name'].' ('.$s['ic'].')')?><br>
    <?php endwhile;?>
  </div>
  <button class="btn btn-primary">Enroll Selected</button>
</form>
</div>
<?php include 'footer.php'; ?>
