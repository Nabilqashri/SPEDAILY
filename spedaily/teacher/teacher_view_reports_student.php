<?php
require '../auth.php';
require '../db.php';
include '../header.php';
include 'teacher_sidebar.php';

$teacher_ic = $_SESSION['ic'];
$student_ic = $_GET['student_ic'] ?? '';

if (empty($student_ic)) {
  echo "<div class='alert alert-danger m-4'>Invalid student IC.</div>";
  include '../footer.php';
  exit;
}

// Dapatkan maklumat pelajar
$student_q = $conn->prepare("SELECT name, profile_pic FROM students WHERE ic=?");
$student_q->bind_param("s", $student_ic);
$student_q->execute();
$student = $student_q->get_result()->fetch_assoc();

if (!$student) {
  echo "<div class='alert alert-danger m-4'>Student not found.</div>";
  include '../footer.php';
  exit;
}

// Dapatkan laporan pelajar
$sql = "
  SELECT w.*, s.subject_name, c.class_name, a.session_name
  FROM weekly_reports w
  JOIN subjects s ON w.subject_id = s.subject_id
  JOIN classes_academic_session cas ON w.class_id = cas.id
  JOIN classes c ON cas.class_id = c.class_id
  JOIN academic_session a ON cas.session_id = a.session_id
  WHERE w.student_ic = ?
  ORDER BY w.week_date DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_ic);
$stmt->execute();
$res = $stmt->get_result();
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-journal-text"></i> Weekly Reports for <?= htmlspecialchars($student['name']) ?></h3>
    <a href="teacher_students.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
  </div>

  <div class="card shadow-sm mb-4 p-3">
    <div class="d-flex align-items-center">
      <?php if ($student['profile_pic']): ?>
        <img src="../uploads/<?= htmlspecialchars($student['profile_pic']) ?>" width="80" class="rounded-circle me-3">
      <?php else: ?>
        <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center" style="width:80px;height:80px;">N/A</div>
      <?php endif; ?>
      <div>
        <h5 class="mb-0"><?= htmlspecialchars($student['name']) ?></h5>
        <small>IC: <?= htmlspecialchars($student_ic) ?></small>
      </div>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-body table-responsive">
      <table class="table table-hover text-center align-middle">
        <thead class="table-dark">
          <tr>
            <th>Date</th>
            <th>Subject</th>
            <th>Activity</th>
            <th>TP Level</th>
            <th>Media</th>
            <th>Note</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($res->num_rows > 0): ?>
            <?php while ($r = $res->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($r['week_date']) ?></td>
                <td><?= htmlspecialchars($r['subject_name']) ?></td>
                <td><?= nl2br(htmlspecialchars($r['activity_summary'])) ?></td>
                <td><strong><?= htmlspecialchars($r['tp_level'] ?? '-') ?></strong></td>
                <td>
                  <?php if ($r['media_file']): ?>
                    <a href="../uploads/<?= htmlspecialchars($r['media_file']) ?>" target="_blank">View</a>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td><?= nl2br(htmlspecialchars($r['teacher_note'])) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="6" class="text-muted">No reports found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include '../footer.php'; ?>
