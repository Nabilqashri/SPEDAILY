<?php
require '../auth.php';
require '../db.php';
include '../header.php';
include 'teacher_sidebar.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
  echo "<div class='alert alert-danger'>Invalid report ID.</div>";
  exit;
}

// Dapatkan laporan penuh
$stmt = $conn->prepare("
  SELECT w.*, 
         s.name AS student_name, 
         c.class_name, 
         sub.subject_name,
         t.name AS teacher_name
  FROM weekly_reports w
  JOIN students s ON w.student_ic = s.ic
  JOIN classes_academic_session cas ON w.class_id = cas.id
  JOIN classes c ON cas.class_id = c.class_id
  JOIN subjects sub ON w.subject_id = sub.subject_id
  LEFT JOIN staff t ON w.teacher_ic = t.ic
  WHERE w.id = ?
  LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
  echo "<div class='alert alert-warning'>Report not found.</div>";
  exit;
}
$report = $res->fetch_assoc();
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-eye"></i> View Weekly Report</h3>
    <a href="teacher_weekly_report.php" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Back
    </a>
  </div>

  <div class="card shadow-lg border-0">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0"><i class="bi bi-person-badge"></i> <?= htmlspecialchars($report['student_name']) ?></h5>
    </div>

    <div class="card-body p-4" style="line-height:1.7;">
      <div class="row mb-3">
        <div class="col-md-6"><strong>Class:</strong> <?= htmlspecialchars($report['class_name']) ?></div>
        <div class="col-md-6"><strong>Subject:</strong> <?= htmlspecialchars($report['subject_name']) ?></div>
      </div>
      <div class="row mb-3">
        <div class="col-md-6"><strong>Week Date:</strong> <?= htmlspecialchars($report['week_date']) ?></div>
        <div class="col-md-6"><strong>Teacher:</strong> <?= htmlspecialchars($report['teacher_name'] ?? '-') ?></div>
      </div>
      <div class="row mb-3">
        <div class="col-md-6"><strong>TP Level:</strong> 
          <span class="badge bg-info text-dark"><?= htmlspecialchars($report['tp_level'] ?? '-') ?></span>
        </div>
        <div class="col-md-6"><strong>Status:</strong> 
          <?php
            $badge = 'secondary';
            if ($report['report_status'] == 'submitted') $badge = 'primary';
            elseif ($report['report_status'] == 'reviewed_homeroom') $badge = 'success';
            elseif ($report['report_status'] == 'reviewed_parent') $badge = 'info';
          ?>
          <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars(ucfirst($report['report_status'])) ?></span>
        </div>
      </div>

      <hr>

      <div class="mb-4">
        <h5 class="text-primary"><i class="bi bi-journal-text"></i> Activity Summary</h5>
        <p class="bg-light p-3 rounded" style="white-space: pre-wrap;">
          <?= nl2br(htmlspecialchars($report['activity_summary'])) ?>
        </p>
      </div>

      <div class="mb-4">
        <h5 class="text-success"><i class="bi bi-stars"></i> Highlights / Achievements</h5>
        <p class="bg-light p-3 rounded" style="white-space: pre-wrap;">
          <?= nl2br(htmlspecialchars($report['highlight'] ?: '-')) ?>
        </p>
      </div>

      <div class="mb-4">
        <h5 class="text-warning"><i class="bi bi-chat-left-quote"></i> Teacher’s Note</h5>
        <p class="bg-light p-3 rounded" style="white-space: pre-wrap;">
          <?= nl2br(htmlspecialchars($report['teacher_note'] ?: '-')) ?>
        </p>
      </div>

      <div class="mb-4">
        <h5 class="text-secondary"><i class="bi bi-paperclip"></i> Attached Media</h5>
        <?php if (!empty($report['media_file'])): ?>
          <div class="border rounded p-3 bg-light text-center">
            <?php 
              $fileExt = pathinfo($report['media_file'], PATHINFO_EXTENSION);
              if (in_array(strtolower($fileExt), ['jpg','jpeg','png','gif'])): ?>
                <img src="../uploads/<?= htmlspecialchars($report['media_file']) ?>" 
                     alt="Media" class="img-fluid rounded shadow-sm" style="max-height:300px;">
              <?php elseif (in_array(strtolower($fileExt), ['mp4','webm','ogg'])): ?>
                <video controls class="img-fluid rounded shadow-sm" style="max-height:300px;">
                  <source src="../uploads/<?= htmlspecialchars($report['media_file']) ?>" type="video/<?= $fileExt ?>">
                  Your browser does not support video playback.
                </video>
              <?php else: ?>
                <a href="../uploads/<?= htmlspecialchars($report['media_file']) ?>" target="_blank" class="btn btn-outline-primary">
                  <i class="bi bi-file-earmark"></i> View File
                </a>
              <?php endif; ?>
          </div>
        <?php else: ?>
          <p class="text-muted">No media attached.</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="card-footer text-end text-muted small">
      Created at: <?= htmlspecialchars($report['created_at']) ?>
    </div>
  </div>
</div>

<?php include '../footer.php'; ?>
