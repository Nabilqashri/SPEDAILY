<?php
require '../auth.php';
require '../db.php';
include '../header.php';
include 'teacher_sidebar.php';

$teacher_ic = $_SESSION['ic'];

// Semak sama ada teacher ini homeroom untuk mana-mana kelas
$homeroomCheck = $conn->prepare("SELECT id FROM classes_academic_session WHERE homeroom_teacher_ic = ?");
$homeroomCheck->bind_param("s", $teacher_ic);
$homeroomCheck->execute();
$homeroomResult = $homeroomCheck->get_result();
$isHomeroom = $homeroomResult->num_rows > 0;

// Jika homeroom, tunjuk semua report pelajar bawah kelasnya
if ($isHomeroom) {
  $sql = "
    SELECT w.*, s.name AS student_name, c.class_name, sub.subject_name, t.name AS teacher_name
    FROM weekly_reports w
    JOIN students s ON w.student_ic = s.ic
    JOIN classes_academic_session cas ON w.class_id = cas.id
    JOIN classes c ON cas.class_id = c.class_id
    JOIN subjects sub ON w.subject_id = sub.subject_id
    LEFT JOIN staff t ON w.teacher_ic = t.ic
    WHERE cas.homeroom_teacher_ic = ?
    ORDER BY w.week_date DESC
  ";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $teacher_ic);
} 
// Jika bukan homeroom, tunjuk report yang dia sendiri buat
else {
  $sql = "
    SELECT w.*, s.name AS student_name, c.class_name, sub.subject_name, t.name AS teacher_name
    FROM weekly_reports w
    JOIN students s ON w.student_ic = s.ic
    JOIN classes_academic_session cas ON w.class_id = cas.id
    JOIN classes c ON cas.class_id = c.class_id
    JOIN subjects sub ON w.subject_id = sub.subject_id
    LEFT JOIN staff t ON w.teacher_ic = t.ic
    WHERE w.teacher_ic = ?
    ORDER BY w.week_date DESC
  ";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $teacher_ic);
}

$stmt->execute();
$res = $stmt->get_result();
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-journal-text"></i> Weekly Reports</h3>
    <a href="add_weekly_report.php" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Add New Report
    </a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover text-center align-middle">
          <thead class="table-dark">
            <tr>
              <th>No</th>
              <th>Student</th>
              <th>Class</th>
              <th>Subject</th>
              <th>Week Date</th>
              <th>Teacher</th>
              <th>TP Level</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($res->num_rows > 0): $no=1; ?>
              <?php while($row = $res->fetch_assoc()): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($row['student_name']) ?></td>
                  <td><?= htmlspecialchars($row['class_name']) ?></td>
                  <td><?= htmlspecialchars($row['subject_name']) ?></td>
                  <td>
                    <?= ($row['week_date'] && $row['week_date'] != '0000-00-00') 
                          ? htmlspecialchars(date('d M Y', strtotime($row['week_date']))) 
                          : '-' ?>
                  </td>
                  <td><?= htmlspecialchars($row['teacher_name'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($row['tp_level'] ?? '-') ?></td>
                  <td>
                    <?php
                      $badge = 'secondary';
                      if ($row['report_status'] == 'submitted') $badge = 'primary';
                      elseif ($row['report_status'] == 'reviewed_homeroom') $badge = 'success';
                      elseif ($row['report_status'] == 'reviewed_parent') $badge = 'info';
                    ?>
                    <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars(ucfirst($row['report_status'])) ?></span>
                  </td>
                  <td>
                    <a href="edit_weekly_report.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <a href="view_weekly_report.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info text-white">
                      <i class="bi bi-eye"></i> View
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="9" class="text-muted">No reports found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include '../footer.php'; ?>
