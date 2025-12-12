<?php
require 'auth.php'; 
require 'db.php'; 

// proses form MESTI diletak sebelum include header/sidebar
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $session_id = intval($_POST['session_id']); 
  $form_number = intval($_POST['form_number']);
  
  if (!empty($_POST['class_id'])) {
    foreach($_POST['class_id'] as $cid) {
      $stmt = $conn->prepare("
        INSERT IGNORE INTO classes_academic_session (session_id, class_id, form_number, homeroom_teacher, created_at) 
        VALUES (?,?,?,NULL,NOW())
      ");
      $stmt->bind_param('iii',$session_id,$cid,$form_number); 
      $stmt->execute();
    }
  }

  // header() MESTI sebelum output HTML (jadi letak di sini)
  header("Location: classes.php"); 
  exit();
}

// selepas header, baru load HTML
include 'header.php'; 
include 'sidebar.php';

$sessions = $conn->query("SELECT * FROM academic_session ORDER BY session_id DESC");
$classes = $conn->query("SELECT * FROM classes ORDER BY class_id");
?>

<h3><i class="bi bi-journal-plus"></i> Generate Classes</h3>
<div class="card p-3 shadow-sm">
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Choose Session</label>
      <select name="session_id" class="form-select" required>
        <?php while($s = $sessions->fetch_assoc()): ?>
          <option value="<?=$s['session_id']?>"><?=htmlspecialchars($s['session_name'])?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Form Number</label>
      <input type="number" name="form_number" class="form-control" value="1" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Pick Classes</label><br>
      <?php while($c = $classes->fetch_assoc()): ?>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="class_id[]" value="<?=$c['class_id']?>"> 
          <label class="form-check-label"><?=htmlspecialchars($c['class_name'])?></label>
        </div>
      <?php endwhile; ?>
    </div>

    <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Generate</button> 
    <a href="classes.php" class="btn btn-secondary">Back</a>
  </form>
</div>

<?php include 'footer.php'; ?>
