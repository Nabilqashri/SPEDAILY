<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$src_session_id = intval($_GET['src_session_id'] ?? 0);
$src_class_id   = intval($_GET['src_class_id'] ?? 0);
$target_session_id = intval($_GET['target_session_id'] ?? 0);

$sessions = $conn->query("SELECT * FROM academic_session ORDER BY session_id DESC");

// jika form POST untuk do manual promote
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    if ($action === 'promote_selected') {
        $selected = $_POST['students'] ?? [];
        $target_cas = intval($_POST['target_cas_id'] ?? 0);
        if ($target_cas <= 0 || !is_array($selected) || count($selected) == 0) {
            $error = "Please choose a target class and at least one student.";
        } else {
            $conn->begin_transaction();
            try {
                // mark left_at for existing enrollments in source class for those students
                $updLeft = $conn->prepare("UPDATE enrollment SET left_at = CURDATE() WHERE student_ic = ? AND class_id = ?");
                $chkTarget = $conn->prepare("SELECT enroll_id FROM enrollment WHERE student_ic=? AND class_id=? LIMIT 1");
                $insNew = $conn->prepare("INSERT INTO enrollment (student_ic, class_id, enroll_at) VALUES (?, ?, CURDATE())");

                $count = 0;
                foreach ($selected as $ic) {
                    $ic = trim($ic);
                    $updLeft->bind_param("si", $ic, $src_class_id);
                    $updLeft->execute();

                    $chkTarget->bind_param("si", $ic, $target_cas);
                    $chkTarget->execute();
                    if ($chkTarget->get_result()->num_rows == 0) {
                        $insNew->bind_param("si", $ic, $target_cas);
                        $insNew->execute();
                        $count++;
                    }
                }
                $conn->commit();
                $success = "Promoted {$count} students.";
            } catch (Exception $e) {
                $conn->rollback();
                $error = "Error: " . $e->getMessage();
            }
        }
    }
}

// ambil source class info & student list
$srcRow = null;
if ($src_class_id) {
    $q = $conn->prepare("SELECT cas.id, cas.form_number, c.class_name, a.session_name FROM classes_academic_session cas JOIN classes c ON cas.class_id=c.class_id JOIN academic_session a ON cas.session_id=a.session_id WHERE cas.id=? LIMIT 1");
    $q->bind_param("i",$src_class_id);
    $q->execute();
    $srcRow = $q->get_result()->fetch_assoc();
}

// target classes list (for chosen target_session_id)
$target_classes = [];
if ($target_session_id) {
    $tq = $conn->prepare("SELECT cas.id, cas.form_number, c.class_name FROM classes_academic_session cas JOIN classes c ON cas.class_id=c.class_id WHERE cas.session_id=? ORDER BY cas.form_number, c.class_name");
    $tq->bind_param("i",$target_session_id);
    $tq->execute();
    $target_classes = $tq->get_result();
}

// students in source class
$students = [];
if ($src_class_id) {
    $sq = $conn->prepare("SELECT s.ic, s.name, s.oku_no FROM enrollment e JOIN students s ON e.student_ic=s.ic WHERE e.class_id = ? ORDER BY s.name");
    $sq->bind_param("i",$src_class_id);
    $sq->execute();
    $students = $sq->get_result();
}

?>

<h3>Manual Promote (per student)</h3>

<?php if(!empty($error)): ?><div class="alert alert-danger"><?=$error?></div><?php endif;?>
<?php if(!empty($success)): ?><div class="alert alert-success"><?=$success?></div><?php endif;?>

<div class="card p-3">
  <form method="get" class="row g-2 align-items-end mb-3">
    <div class="col-auto">
      <label>Source Session</label>
      <select name="src_session_id" class="form-select" onchange="this.form.submit()">
        <option value="">-- Select --</option>
        <?php $sessions->data_seek(0); while($s=$sessions->fetch_assoc()): ?>
          <option value="<?=$s['session_id']?>" <?= $src_session_id==$s['session_id'] ? 'selected' : '' ?>><?=htmlspecialchars($s['session_name'])?></option>
        <?php endwhile;?>
      </select>
    </div>

    <?php if ($src_session_id): 
      $cq = $conn->prepare("SELECT cas.id, cas.form_number, c.class_name FROM classes_academic_session cas JOIN classes c ON cas.class_id=c.class_id WHERE cas.session_id=? ORDER BY cas.form_number, c.class_name");
      $cq->bind_param("i", $src_session_id);
      $cq->execute();
      $classList = $cq->get_result();
    ?>
      <div class="col-auto">
        <label>Source Class</label>
        <select name="src_class_id" class="form-select" onchange="this.form.submit()">
          <option value="">-- Select Class --</option>
          <?php while($cc = $classList->fetch_assoc()): ?>
            <option value="<?=$cc['id']?>" <?= $src_class_id==$cc['id'] ? 'selected' : '' ?>><?=htmlspecialchars($cc['form_number'].' '.$cc['class_name'])?></option>
          <?php endwhile;?>
        </select>
      </div>
    <?php endif; ?>

    <div class="col-auto">
      <label>Target Session</label>
      <select name="target_session_id" class="form-select" onchange="this.form.submit()">
        <option value="">-- Select --</option>
        <?php $sessions->data_seek(0); while($s=$sessions->fetch_assoc()): ?>
          <option value="<?=$s['session_id']?>" <?= $target_session_id==$s['session_id'] ? 'selected' : '' ?>><?=htmlspecialchars($s['session_name'])?></option>
        <?php endwhile;?>
      </select>
    </div>
  </form>

  <?php if ($srcRow): ?>
    <div class="mb-3"><b>Source:</b> <?=htmlspecialchars($srcRow['form_number'].' '.$srcRow['class_name'])?> (<?=htmlspecialchars($srcRow['session_name'])?>)</div>
  <?php endif; ?>

  <?php if ($src_class_id && $target_session_id): ?>
    <?php if ($target_classes->num_rows==0): ?>
      <div class="alert alert-warning">No classes found in target session. Please generate classes first.</div>
    <?php else: ?>
      <form method="post">
        <input type="hidden" name="action" value="promote_selected">
        <div class="mb-3">
          <label>Choose Target Class</label>
          <select name="target_cas_id" class="form-select" required>
            <option value="">-- Select target class --</option>
            <?php while($tc = $target_classes->fetch_assoc()): ?>
              <option value="<?=$tc['id']?>"><?=htmlspecialchars($tc['form_number'].' '.$tc['class_name'])?></option>
            <?php endwhile;?>
          </select>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered">
            <thead class="table-dark"><tr><th>No</th><th>IC</th><th>Name</th><th>Select</th></tr></thead>
            <tbody>
              <?php $i=1; if ($students->num_rows==0): ?>
                <tr><td colspan="4" class="text-center text-muted">No students in source class.</td></tr>
              <?php else: while($st=$students->fetch_assoc()): ?>
                <tr>
                  <td><?=$i++?></td>
                  <td><?=htmlspecialchars($st['ic'])?></td>
                  <td><?=htmlspecialchars($st['name'])?></td>
                  <td><input type="checkbox" name="students[]" value="<?=htmlspecialchars($st['ic'])?>"></td>
                </tr>
              <?php endwhile; endif; ?>
            </tbody>
          </table>
        </div>

        <div class="mt-2">
          <button class="btn btn-primary" onclick="return confirm('Promote selected students?')">Promote Selected</button>
          <a href="enrollment_senior.php" class="btn btn-secondary">Back</a>
        </div>
      </form>
    <?php endif; ?>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
