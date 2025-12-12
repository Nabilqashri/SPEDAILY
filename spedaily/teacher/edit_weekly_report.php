<?php
require '../auth.php';
require '../db.php';
include '../header.php';
include 'teacher_sidebar.php';

$id = intval($_GET['id'] ?? 0);
$teacher_ic = $_SESSION['ic'];

if ($id <= 0) {
  echo "<div style='margin-left:260px;padding:24px'><div class='alert alert-danger'>Invalid report ID.</div></div>";
  include '../footer.php';
  exit;
}

// Ambil data report asal
$stmt = $conn->prepare("SELECT * FROM weekly_reports WHERE id = ? AND teacher_ic = ?");
$stmt->bind_param("is", $id, $teacher_ic);
$stmt->execute();
$report = $stmt->get_result()->fetch_assoc();

if (!$report) {
  echo "<div style='margin-left:260px;padding:24px'><div class='alert alert-danger'>Report not found or you don't have permission.</div></div>";
  include '../footer.php';
  exit;
}

$success = $error = '';

// ✅ Bila form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $week_date_raw = $_POST['week_date'] ?? '';
  $activity_summary = trim($_POST['activity_summary'] ?? '');
  $highlight = trim($_POST['highlight'] ?? '');
  $teacher_note = trim($_POST['teacher_note'] ?? '');
  $tp_level = $_POST['tp_level'] ?? null;

  // ✅ Validasi tarikh
  $week_date = null;
  if (!empty($week_date_raw)) {
    $timestamp = strtotime($week_date_raw);
    if ($timestamp !== false && date('Y', $timestamp) > 1970) {
      $week_date = date('Y-m-d', $timestamp);
    } else {
      $error = "Invalid date selected. Please choose a valid date.";
    }
  } else {
    $error = "Please select a week date before saving.";
  }

  // ✅ Jika semua input betul
  if (empty($error)) {
    $media_file = $report['media_file'];
    if (!empty($_FILES['media_file']['name'])) {
      $target_dir = "../uploads/";
      if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);
      $media_file = time() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '_', basename($_FILES['media_file']['name']));
      move_uploaded_file($_FILES['media_file']['tmp_name'], $target_dir . $media_file);
    }

    // ✅ Update data
    $upd = $conn->prepare("
      UPDATE weekly_reports 
      SET week_date=?, activity_summary=?, highlight=?, teacher_note=?, tp_level=?, media_file=? 
      WHERE id=? AND teacher_ic=?
    ");
    $upd->bind_param("ssssssis", 
      $week_date, 
      $activity_summary, 
      $highlight, 
      $teacher_note, 
      $tp_level, 
      $media_file, 
      $id, 
      $teacher_ic
    );

    if ($upd->execute()) {
      $success = "✅ Weekly report updated successfully.";
      // Refresh data
      $stmt = $conn->prepare("SELECT * FROM weekly_reports WHERE id=?");
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $report = $stmt->get_result()->fetch_assoc();
    } else {
      $error = "⚠️ Error updating: " . $conn->error;
    }
    $upd->close();
  }
}
?>

<!-- 🧱 Content Wrapper -->
<div style="margin-left:260px; padding:24px;">
  <div class="container-fluid">
    <h3 class="mb-4"><i class="bi bi-pencil-square"></i> Edit Weekly Report</h3>

    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <div class="card shadow-sm p-4">
      <form method="post" enctype="multipart/form-data">

        <div class="mb-3">
          <label class="form-label">Student IC</label>
          <input type="text" class="form-control" value="<?= htmlspecialchars($report['student_ic']) ?>" readonly>
        </div>

        <?php 
        // ✅ Pastikan tarikh tak jadi 0000-00-00
        $week_date_value = (!empty($report['week_date']) && $report['week_date'] != '0000-00-00')
          ? htmlspecialchars($report['week_date'])
          : '';
        ?>
        <div class="mb-3">
          <label class="form-label">Week Date</label>
          <input type="date" name="week_date" class="form-control" value="<?= $week_date_value ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Activity Summary</label>
          <textarea name="activity_summary" class="form-control" rows="3" required><?= htmlspecialchars($report['activity_summary']) ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Highlight</label>
          <textarea name="highlight" class="form-control" rows="2"><?= htmlspecialchars($report['highlight']) ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Tahap Penguasaan (TP)</label>
          <select name="tp_level" class="form-select">
            <option value="">-- Not selected --</option>
            <?php foreach (['TP1','TP2','TP3','TP4','TP5','TP6'] as $tp): ?>
              <option value="<?= $tp ?>" <?= ($report['tp_level'] == $tp) ? 'selected' : '' ?>><?= $tp ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Teacher Note</label>
          <textarea name="teacher_note" class="form-control" rows="3"><?= htmlspecialchars($report['teacher_note']) ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Media (Image/Video)</label><br>
          <?php if ($report['media_file']): ?>
            <small>Current: 
              <a href="../uploads/<?= htmlspecialchars($report['media_file']) ?>" target="_blank">
                <?= htmlspecialchars($report['media_file']) ?>
              </a>
            </small><br><br>
          <?php endif; ?>
          <input type="file" name="media_file" class="form-control">
        </div>

        <div class="d-flex justify-content-between">
          <a href="teacher_weekly_report.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
          </a>
          <button class="btn btn-primary">
            <i class="bi bi-save"></i> Update Report
          </button>
        </div>

      </form>
    </div>
  </div>
</div>

<?php include '../footer.php'; ?>
