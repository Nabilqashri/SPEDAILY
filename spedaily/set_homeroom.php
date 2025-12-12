<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

// Dapatkan ID class_session
$id = $_GET['id'] ?? '';
if (!$id) {
  echo "<div class='alert alert-danger'>Invalid class session ID.</div>";
  exit;
}

// Ambil maklumat kelas + sesi
$classInfo = $conn->query("
  SELECT cas.id, c.class_name, a.session_name, cas.form_number, cas.homeroom_teacher, cas.homeroom_teacher_ic
  FROM classes_academic_session cas
  JOIN classes c ON cas.class_id = c.class_id
  JOIN academic_session a ON cas.session_id = a.session_id
  WHERE cas.id = " . intval($id)
)->fetch_assoc();

if (!$classInfo) {
  echo "<div class='alert alert-danger'>Class session not found.</div>";
  exit;
}

// Ambil semua guru
$teachers = $conn->query("SELECT ic, name FROM staff WHERE category='teacher' ORDER BY name ASC");

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $teacher_ic = $_POST['teacher_ic'];

  // Semak guru lama
  $old = $conn->query("SELECT teacher_ic FROM class_homeroom_history WHERE class_session_id=$id AND status='active'")->fetch_assoc();

  // Nonaktifkan guru lama (jika ada)
  if ($old && $old['teacher_ic'] !== $teacher_ic) {
    $conn->query("UPDATE class_homeroom_history 
                  SET status='inactive', end_date=CURDATE() 
                  WHERE class_session_id=$id AND status='active'");
  }

  // Masukkan guru baru ke dalam sejarah
  $stmt = $conn->prepare("INSERT INTO class_homeroom_history (class_session_id, teacher_ic, start_date, status) VALUES (?, ?, CURDATE(), 'active')");
  $stmt->bind_param('is', $id, $teacher_ic);
  if ($stmt->execute()) {
    // Update info dalam jadual utama
    $teacher_name = $conn->query("SELECT name FROM staff WHERE ic='$teacher_ic'")->fetch_assoc()['name'];
    $update = $conn->prepare("UPDATE classes_academic_session SET homeroom_teacher=?, homeroom_teacher_ic=? WHERE id=?");
    $update->bind_param('ssi', $teacher_name, $teacher_ic, $id);
    $update->execute();

    $success = "✅ Homeroom teacher updated successfully!";
  } else {
    $error = "❌ Error updating homeroom: " . $conn->error;
  }
}
?>

<div class="container mt-4">
  <h3><i class="bi bi-person-check"></i> Set Homeroom Teacher</h3>

  <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

  <div class="card p-4 shadow-sm">
    <p><strong>Class:</strong> <?= htmlspecialchars($classInfo['form_number'] . ' ' . $classInfo['class_name']) ?><br>
    <strong>Session:</strong> <?= htmlspecialchars($classInfo['session_name']) ?></p>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Select Teacher</label>
        <select name="teacher_ic" class="form-select" required>
          <option value="">-- Select Teacher --</option>
          <?php while ($t = $teachers->fetch_assoc()): ?>
            <option value="<?= $t['ic'] ?>" <?= ($t['ic'] == $classInfo['homeroom_teacher_ic']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($t['name']) ?> (<?= htmlspecialchars($t['ic']) ?>)
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
      <a href="classes.php" class="btn btn-secondary">Back</a>
    </form>
  </div>

  <div class="mt-4">
    <h5><i class="bi bi-clock-history"></i> Homeroom History</h5>
    <div class="card p-3">
      <table class="table table-bordered text-center">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>Teacher</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $history = $conn->query("
            SELECT h.*, s.name 
            FROM class_homeroom_history h
            LEFT JOIN staff s ON h.teacher_ic = s.ic
            WHERE h.class_session_id = $id
            ORDER BY h.start_date DESC
          ");
          if ($history->num_rows > 0):
            $no=1;
            while($h=$history->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($h['name'] ?? '-') ?></td>
                <td><?= htmlspecialchars($h['start_date']) ?></td>
                <td><?= htmlspecialchars($h['end_date'] ?? '-') ?></td>
                <td>
                  <span class="badge bg-<?= $h['status']=='active'?'success':'secondary' ?>">
                    <?= ucfirst($h['status']) ?>
                  </span>
                </td>
              </tr>
          <?php endwhile; else: ?>
              <tr><td colspan="5" class="text-muted">No history found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
