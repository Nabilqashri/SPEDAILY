<?php
require '../auth.php';
require '../db.php';
include '../header.php';
include 'teacher_sidebar.php';

$teacher_ic = $_SESSION['ic'] ?? null;
$teacher_name = $_SESSION['name'] ?? '';

$error = $success = '';

$classes_q = $conn->query("
  SELECT cas.id, c.class_name, a.session_name, cas.form_number
  FROM classes_academic_session cas
  JOIN classes c ON cas.class_id = c.class_id
  JOIN academic_session a ON cas.session_id = a.session_id
  ORDER BY a.session_name DESC, c.class_name
");

$subjects_q = $conn->query("SELECT subject_id, subject_name FROM subjects ORDER BY subject_name ASC");

$pre_student_ic = $_GET['student_ic'] ?? '';
$pre_class_id = $_GET['class_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $student_ic = trim($_POST['student_ic'] ?? '');
  $class_id   = intval($_POST['class_id'] ?? 0);
  $subject_id = intval($_POST['subject_id'] ?? 0);
  $week_date_raw = trim($_POST['week_date'] ?? '');
  $activity_summary = trim($_POST['activity_summary'] ?? '');
  $highlight = trim($_POST['highlight'] ?? '');
  $tp_level = $_POST['tp_level'] ?? null;
  $teacher_note = trim($_POST['teacher_note'] ?? '');

  // ✅ Validasi dan format tarikh
  $week_date = null;
  if (!empty($week_date_raw)) {
    // Tukar format jika user isi dd/mm/yyyy
    $clean_date = str_replace('/', '-', $week_date_raw);
    $timestamp = strtotime($clean_date);

    if ($timestamp && $timestamp > 0) {
      $week_date = date('Y-m-d', $timestamp);
    } else {
      echo "<script>alert('Invalid date format. Please select a valid date.'); window.history.back();</script>";
      exit;
    }
  } else {
    echo "<script>alert('Please select a date before submitting.'); window.history.back();</script>";
    exit;
  }

  // Validasi asas
  if (empty($student_ic) || $class_id <= 0 || $subject_id <= 0 || empty($activity_summary)) {
    echo "<script>alert('Please fill in all required fields.'); window.history.back();</script>";
    exit;
  }

  // ✅ Semak teacher wujud
  $checkTeacher = $conn->prepare("SELECT ic FROM staff WHERE ic = ?");
  $checkTeacher->bind_param("s", $teacher_ic);
  $checkTeacher->execute();
  $teacherExists = $checkTeacher->get_result()->num_rows > 0;
  if (!$teacherExists) {
    $teacher_ic = null;
  }

  // ✅ Upload file (jika ada)
  $media_file = null;
  if (!empty($_FILES['media_file']['name'])) {
    $target_dir = "../uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);
    $fname = time() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '_', basename($_FILES['media_file']['name']));
    if (move_uploaded_file($_FILES['media_file']['tmp_name'], $target_dir . $fname)) {
      $media_file = $fname;
    }
  }

  // ✅ Insert data
  $ins = $conn->prepare("
    INSERT INTO weekly_reports
    (student_ic, teacher_ic, class_id, subject_id, week_date, activity_summary, highlight, tp_level, media_file, teacher_note, report_status, submitted_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'submitted', NOW())
  ");
  $ins->bind_param(
    "ssiiisssss",
    $student_ic, $teacher_ic, $class_id, $subject_id, $week_date,
    $activity_summary, $highlight, $tp_level, $media_file, $teacher_note
  );

  if ($ins->execute()) {
    echo "<script>alert('Weekly report submitted successfully.'); window.location='teacher_weekly_report.php';</script>";
    exit;
  } else {
    echo "<script>alert('Database Error: " . addslashes($ins->error) . "');</script>";
  }
}
?>

<div class="container mt-4">
  <h3><i class="bi bi-journal-plus"></i> Add Weekly Report</h3>

  <div class="card p-4 shadow-sm">
    <form method="post" enctype="multipart/form-data" id="reportForm">
      <div class="mb-3">
        <label class="form-label">Class</label>
        <select name="class_id" id="classSelect" class="form-select" required>
          <option value="">-- Select Class --</option>
          <?php while($c = $classes_q->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>" <?= ($c['id'] == $pre_class_id) ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['form_number'].' '.$c['class_name'].' — '.$c['session_name']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Student</label>
        <select name="student_ic" id="studentSelect" class="form-select" required>
          <option value="">-- Select Student --</option>
          <?php if ($pre_student_ic && $pre_class_id): ?>
            <option value="<?= htmlspecialchars($pre_student_ic) ?>" selected><?= htmlspecialchars($pre_student_ic) ?></option>
          <?php endif; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Subject</label>
        <select name="subject_id" class="form-select" required>
          <option value="">-- Select Subject --</option>
          <?php while($s = $subjects_q->fetch_assoc()): ?>
            <option value="<?= $s['subject_id'] ?>"><?= htmlspecialchars($s['subject_name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Week Date</label>
        <input type="date" name="week_date" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Activity Summary</label>
        <textarea name="activity_summary" class="form-control" rows="4" required></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Highlight / Achievement</label>
        <textarea name="highlight" class="form-control" rows="2"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">TP Level</label>
        <select name="tp_level" class="form-select">
          <option value="">-- Select TP Level --</option>
          <option value="TP1">TP1</option>
          <option value="TP2">TP2</option>
          <option value="TP3">TP3</option>
          <option value="TP4">TP4</option>
          <option value="TP5">TP5</option>
          <option value="TP6">TP6</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Media (image/video)</label>
        <input type="file" name="media_file" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Teacher's Note</label>
        <textarea name="teacher_note" class="form-control" rows="3"></textarea>
      </div>

      <button class="btn btn-primary"><i class="bi bi-save"></i> Submit</button>
      <a href="teacher_weekly_report.php" class="btn btn-secondary">Back</a>
    </form>
  </div>
</div>

<script>
document.getElementById('classSelect').addEventListener('change', function(){
  const classId = this.value;
  const studentSelect = document.getElementById('studentSelect');
  studentSelect.innerHTML = '<option>Loading...</option>';
  if (!classId) {
    studentSelect.innerHTML = '<option value="">-- Select Student --</option>';
    return;
  }
  fetch('fetch_students.php?class_id=' + encodeURIComponent(classId))
    .then(r => r.json())
    .then(data => {
      studentSelect.innerHTML = '<option value="">-- Select Student --</option>';
      data.forEach(s => {
        const opt = document.createElement('option');
        opt.value = s.ic;
        opt.text = s.name + ' (' + s.ic + ')';
        studentSelect.appendChild(opt);
      });
    })
    .catch(err => {
      studentSelect.innerHTML = '<option value="">-- Error loading --</option>';
      console.error(err);
    });
});
</script>

<?php include '../footer.php'; ?>
