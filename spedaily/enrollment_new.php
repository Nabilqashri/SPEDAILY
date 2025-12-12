<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$error = '';
$success = '';

// Ambil semua sesi akademik
$sessions = $conn->query("SELECT * FROM academic_session ORDER BY session_id DESC");

// Dapatkan nilai GET
$selected_session = isset($_GET['session_id']) ? intval($_GET['session_id']) : 0;
$selected_class   = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;

// === HANDLE POST: enroll selected students ===
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['students']) && isset($_POST['class_id'])) {
    $class_id = intval($_POST['class_id']);
    $students = $_POST['students'];

    $ins = $conn->prepare("INSERT INTO enrollment (student_ic, class_id, enroll_at) VALUES (?, ?, CURDATE())");
    foreach ($students as $ic) {
        $ic = trim($ic);
        if ($ic === '') continue;
        // Elak duplicate
        $chk = $conn->prepare("SELECT 1 FROM enrollment WHERE student_ic=? AND class_id=? LIMIT 1");
        $chk->bind_param("si", $ic, $class_id);
        $chk->execute();
        if ($chk->get_result()->num_rows == 0) {
            $ins->bind_param("si", $ic, $class_id);
            $ins->execute();
        }
        $chk->close();
    }
    $ins->close();
    $success = "✅ Selected students successfully enrolled!";
    $selected_class = $class_id;
}

// === HANDLE REMOVE (un-enroll) ===
if (isset($_GET['remove_ic']) && isset($_GET['class_id'])) {
    $remove_ic = trim($_GET['remove_ic']);
    $remove_class = intval($_GET['class_id']);
    $del = $conn->prepare("DELETE FROM enrollment WHERE student_ic=? AND class_id=?");
    $del->bind_param("si", $remove_ic, $remove_class);
    if ($del->execute()) {
        $success = "✅ Student removed from class.";
        $selected_class = $remove_class;
    } else {
        $error = "Error removing student.";
    }
    $del->close();
}
?>

<h3 class="text-danger text-center mb-4">PLEASE SELECT A STUDENT AND CLICK THE SAVE BUTTON</h3>

<?php if($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php endif; ?>

<div class="card shadow p-4">
  <!-- STEP 1: Pilih sesi -->
  <h5 class="text-primary mb-3"><i class="bi bi-calendar-event"></i> Step 1: Select Academic Session</h5>
  <form method="get" class="mb-4">
    <select name="session_id" onchange="this.form.submit()" class="form-select w-auto d-inline">
      <option value="">-- Select Session --</option>
      <?php while($s = $sessions->fetch_assoc()): ?>
        <option value="<?=$s['session_id']?>" <?=($selected_session == $s['session_id'])?'selected':''?>>
          <?=htmlspecialchars($s['session_name'])?> <?=$s['session_status']==1?'(Active)':''?>
        </option>
      <?php endwhile; ?>
    </select>
  </form>

  <?php if ($selected_session): ?>
    <!-- STEP 2: Pilih kelas -->
    <h5 class="text-success mb-3"><i class="bi bi-door-open"></i> Step 2: Select Class</h5>
    <div class="table-responsive mb-4">
      <table class="table table-hover align-middle">
        <thead class="table-dark text-center">
          <tr>
            <th style="width:80px;">No</th>
            <th>Class (Number of students)</th>
            <th style="width:150px;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $stmt = $conn->prepare("
              SELECT cas.id, cas.form_number, c.class_name,
                (SELECT COUNT(*) FROM enrollment e WHERE e.class_id = cas.id) AS total_students
              FROM classes_academic_session cas
              JOIN classes c ON cas.class_id = c.class_id
              WHERE cas.session_id = ?
              ORDER BY cas.form_number ASC, c.class_name ASC
            ");
            $stmt->bind_param("i", $selected_session);
            $stmt->execute();
            $classes = $stmt->get_result();
            $num = 1;
            while ($c = $classes->fetch_assoc()):
          ?>
            <tr>
              <td class="text-center"><?=$num++?></td>
              <td>
                <a href="enrollment_new.php?session_id=<?=$selected_session?>&class_id=<?=$c['id']?>"
                   class="text-decoration-none fw-bold text-primary">
                  <?=htmlspecialchars($c['form_number'].' '.$c['class_name'])?> (<?=intval($c['total_students'])?>)
                </a>
              </td>
              <td class="text-center">
                <a href="delete_class.php?id=<?=$c['id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this class?')">
                  <i class="bi bi-trash"></i> Delete
                </a>
              </td>
            </tr>
          <?php endwhile; $stmt->close(); ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <?php if ($selected_class): ?>
    <!-- STEP 3: Papar student ikut session dipilih -->
    <h5 class="text-info mb-3"><i class="bi bi-list-check"></i> Step 3: Select Students (Session <?=htmlspecialchars($selected_session)?>)</h5>

    <?php
      // Hanya ambil pelajar dari session dipilih yang belum ada dalam enrollment
      $q = "
        SELECT s.ic, s.name, s.oku_no, a.session_name
        FROM students s
        LEFT JOIN academic_session a ON s.session_id = a.session_id
        WHERE s.session_id = ? 
        AND s.ic NOT IN (SELECT student_ic FROM enrollment)
        ORDER BY s.name ASC
      ";
      $stmt = $conn->prepare($q);
      $stmt->bind_param("i", $selected_session);
      $stmt->execute();
      $students = $stmt->get_result();
    ?>

    <form method="post">
      <input type="hidden" name="session_id" value="<?=$selected_session?>">
      <input type="hidden" name="class_id" value="<?=$selected_class?>">
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
          <thead class="table-primary">
            <tr>
              <th>NO</th>
              <th>IC</th>
              <th>NAME</th>
              <th>NO. OKU</th>
              <th>SESSION</th>
              <th>CHOOSE</th>
              <th>CANCEL</th>
            </tr>
          </thead>
          <tbody>
            <?php $bil=1; while($s=$students->fetch_assoc()): ?>
              <tr>
                <td><?=$bil++?></td>
                <td><?=htmlspecialchars($s['ic'])?></td>
                <td><?=htmlspecialchars($s['name'])?></td>
                <td><?=htmlspecialchars($s['oku_no'])?></td>
                <td><?=htmlspecialchars($s['session_name'])?></td>
                <td><input type="checkbox" name="students[]" value="<?=htmlspecialchars($s['ic'])?>"></td>
                <td><input type="checkbox" disabled></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <button class="btn btn-primary mt-3"><i class="bi bi-upload"></i> Update Class Enrollment</button>
    </form>

    <!-- Senarai pelajar semasa dalam kelas -->
    <hr>
    <h5 class="text-secondary mt-4"><i class="bi bi-people"></i> Current Students in Class</h5>
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>NO</th>
            <th>IC</th>
            <th>NAME</th>
            <th>NO. OKU</th>
            <th>SESSION</th>
            <th>ACTION</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $list_q = "
              SELECT s.ic, s.name, s.oku_no, a.session_name
              FROM enrollment e
              JOIN students s ON e.student_ic = s.ic
              LEFT JOIN academic_session a ON s.session_id = a.session_id
              WHERE e.class_id = ?
              ORDER BY s.name ASC
            ";
            $lt = $conn->prepare($list_q);
            $lt->bind_param("i", $selected_class);
            $lt->execute();
            $list = $lt->get_result();
            $no=1;
            while($r=$list->fetch_assoc()):
          ?>
            <tr>
              <td><?=$no++?></td>
              <td><?=htmlspecialchars($r['ic'])?></td>
              <td><?=htmlspecialchars($r['name'])?></td>
              <td><?=htmlspecialchars($r['oku_no'])?></td>
              <td><?=htmlspecialchars($r['session_name'])?></td>
              <td>
                <a href="enrollment_new.php?session_id=<?=$selected_session?>&class_id=<?=$selected_class?>&remove_ic=<?=urlencode($r['ic'])?>"
                   class="btn btn-sm btn-danger" onclick="return confirm('Remove this student from class?')">❌ Remove</a>
              </td>
            </tr>
          <?php endwhile; $lt->close(); ?>
        </tbody>
      </table>
    </div>

  <?php endif; ?>

</div>

<?php include 'footer.php'; ?>
