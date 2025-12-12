<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$activeSession = $conn->query("SELECT session_id, session_name FROM academic_session WHERE session_status = 1 LIMIT 1")->fetch_assoc();
$activeID = $activeSession ? $activeSession['session_id'] : null;
$activeName = $activeSession ? $activeSession['session_name'] : 'No Active Session';

$sessions = $conn->query("SELECT * FROM academic_session ORDER BY session_id DESC");

if (!empty($_GET['session_id'])) {
  $selectedSession = intval($_GET['session_id']);
} elseif ($activeID) {
  $selectedSession = $activeID;
} else {
  $selectedSession = null;
}

$where = $selectedSession ? "WHERE s.session_id = $selectedSession" : "";

$res = $conn->query("
  SELECT s.ic, s.name, s.oku_no, s.kategori_oku, s.profile_pic, a.session_name
  FROM students s
  LEFT JOIN academic_session a ON s.session_id = a.session_id
  $where
  ORDER BY s.name ASC
");
?>

<h3 class="mb-4"><i class="bi bi-people"></i> Students List</h3>

<div class="alert alert-info">
  🟢 <strong>Current Active Session:</strong> <?= htmlspecialchars($activeName) ?>
</div>

<form method="get" class="mb-3">
  <label class="form-label">Filter Session:</label>
  <select name="session_id" onchange="this.form.submit()" class="form-select w-auto d-inline">
    <?php if (!$activeID): ?>
      <option value="">-- All Sessions --</option>
    <?php endif; ?>
    <?php while($s = $sessions->fetch_assoc()): ?>
      <option value="<?= $s['session_id'] ?>" <?= ($selectedSession == $s['session_id']) ? 'selected' : '' ?>>
        <?= htmlspecialchars($s['session_name']) ?>
        <?= $s['session_status'] == 1 ? '(Active)' : '' ?>
      </option>
    <?php endwhile; ?>
  </select>
</form>

<a href="add_student.php" class="btn btn-success mb-3">
  <i class="bi bi-person-plus"></i> Register Student
</a>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>Photo</th>
            <th>IC</th>
            <th>Name</th>
            <th>No. OKU</th>
            <th>Categories</th>
            <th>Session</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($res->num_rows > 0): ?>
            <?php while($r = $res->fetch_assoc()): ?>
              <tr>
                <!-- Photo -->
                <td>
                  <?php if ($r['profile_pic'] && file_exists('uploads/'.$r['profile_pic'])): ?>
                    <img src="uploads/<?= htmlspecialchars($r['profile_pic']) ?>" width="50" class="rounded-circle">
                  <?php else: ?>
                    <img src="default-avatar.png" width="50" class="rounded-circle">
                  <?php endif; ?>
                </td>

                <!-- IC (auto format 12 digit) -->
                <td>
                  <?php
                  $ic = $r['ic'];
                  if (strlen($ic) == 12) {
                    echo substr($ic, 0, 6) . '-' . substr($ic, 6, 2) . '-' . substr($ic, 8);
                  } else {
                    echo htmlspecialchars($ic);
                  }
                  ?>
                </td>

                <!-- Name -->
                <td><?= htmlspecialchars($r['name']) ?></td>

                <!-- OKU No -->
                <td><?= htmlspecialchars($r['oku_no']) ?></td>

                <!-- Category -->
                <td><?= htmlspecialchars($r['kategori_oku']) ?></td>

                <!-- Session -->
                <td><?= htmlspecialchars($r['session_name'] ?? 'N/A') ?></td>

                <!-- Action -->
                <td>
                  <a href="edit_student.php?ic=<?= urlencode($r['ic']) ?>" class="btn btn-sm btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <a href="delete_student.php?ic=<?= urlencode($r['ic']) ?>" class="btn btn-sm btn-danger"
                     onclick="return confirm('Delete this student?')">
                    <i class="bi bi-trash"></i> Delete
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7" class="text-muted">No students found for this session.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
