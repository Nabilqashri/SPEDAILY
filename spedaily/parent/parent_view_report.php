<?php
require '../auth.php';
require '../db.php';
include '../header.php';
include 'parent_sidebar.php';

$parent_ic = $_SESSION['ic'] ?? '';

if (empty($parent_ic)) {
  header("Location: ../login.php");
  exit;
}

// Ambil semua laporan anak-anak parent
$stmt = $conn->prepare("
  SELECT wr.id, s.name AS student_name, sub.subject_name,
         wr.week_date, wr.tp_level, wr.teacher_note,
         t.name AS teacher_name
  FROM parents p
  JOIN students s ON p.student_ic = s.ic
  LEFT JOIN weekly_reports wr ON wr.student_ic = s.ic
  LEFT JOIN subjects sub ON wr.subject_id = sub.subject_id
  LEFT JOIN staff t ON wr.teacher_ic = t.ic
  WHERE p.parent_ic = ?
  ORDER BY wr.week_date DESC
");
$stmt->bind_param("s", $parent_ic);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container mt-4">
  <h3><i class="bi bi-journal-text"></i> My Child’s Reports</h3>
  <div class="table-responsive mt-3">
    <table class="table table-bordered table-striped align-middle text-center">
      <thead class="table-light">
        <tr>
          <th>No</th>
          <th>Student</th>
          <th>Date</th>
          <th>Subject</th>
          <th>Teacher</th>
          <th>TP Level</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): $no = 1; ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['student_name']) ?></td>
              <td><?= htmlspecialchars($row['week_date']) ?></td>
              <td><?= htmlspecialchars($row['subject_name'] ?? '-') ?></td>
              <td><?= htmlspecialchars($row['teacher_name'] ?? '-') ?></td>
              <td><strong><?= htmlspecialchars($row['tp_level'] ?? '-') ?></strong></td>
              <td>
                <?php if (!empty($row['id'])): ?>
                  <a href="parent_view_single_report.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info text-white">
                    <i class="bi bi-eye"></i> View
                  </a>
                <?php else: ?>
                  <span class="text-muted">No Data</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7" class="text-center text-muted">No reports available.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../footer.php'; ?>
