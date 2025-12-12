<?php
// teacher_students.php
require '../auth.php';
require '../db.php';
include '../header.php';
include 'teacher_sidebar.php';

$teacher_ic = $_SESSION['ic'];

// Ambil semua pelajar yang enroll dalam classes_academic_session
// di mana homeroom_teacher_ic = teacher_ic (gunakan enrollment -> class_id points to classes_academic_session.id)
$sql = "
  SELECT s.ic, s.name, s.profile_pic, cas.id AS class_session_id, c.class_name, cas.form_number
  FROM classes_academic_session cas
  JOIN classes c ON cas.class_id = c.class_id
  JOIN enrollment e ON e.class_id = cas.id
  JOIN students s ON e.student_ic = s.ic
  WHERE cas.homeroom_teacher_ic = ?
  AND (e.left_at IS NULL OR e.left_at = '0000-00-00')
  GROUP BY s.ic, cas.id
  ORDER BY c.class_name, s.name
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $teacher_ic);
$stmt->execute();
$res = $stmt->get_result();
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-people"></i> My Homeroom Students</h3>
    <a href="teacher_weekly_report.php" class="btn btn-outline-secondary">
      <i class="bi bi-journal-text"></i> My Reports
    </a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th>Photo</th>
              <th>IC</th>
              <th>Name</th>
              <th>Class</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($res->num_rows > 0): ?>
              <?php while($r = $res->fetch_assoc()): ?>
                <tr>
                  <td>
                    <?php if (!empty($r['profile_pic'])): ?>
                      <img src="../uploads/<?= htmlspecialchars($r['profile_pic']) ?>" width="50" class="rounded-circle">
                    <?php else: ?>
                      <span class="text-muted">-</span>
                    <?php endif; ?>
                  </td>
                  <td><?= htmlspecialchars($r['ic']) ?></td>
                  <td><?= htmlspecialchars($r['name']) ?></td>
                  <td><?= htmlspecialchars($r['form_number'] . ' ' . $r['class_name']) ?></td>
                  <td>
                    <a href="teacher_view_reports_student.php?student_ic=<?= urlencode($r['ic']) ?>" class="btn btn-sm btn-primary">
                      <i class="bi bi-journal-text"></i> View Reports
                    </a>
                    <a href="add_weekly_report.php?student_ic=<?= urlencode($r['ic']) ?>&class_id=<?= urlencode($r['class_session_id']) ?>" class="btn btn-sm btn-success">
                      <i class="bi bi-journal-plus"></i> Add Report
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="5" class="text-muted">You don't have any homeroom students assigned.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include '../footer.php'; ?>
