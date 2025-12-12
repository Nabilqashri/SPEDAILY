<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

// Count staff, students, parents
$staffCount   = $conn->query('SELECT COUNT(*) AS c FROM staff')->fetch_assoc()['c'] ?? 0;
$studentCount = $conn->query('SELECT COUNT(*) AS c FROM students')->fetch_assoc()['c'] ?? 0;
$parentCount  = $conn->query('SELECT COUNT(*) AS c FROM parents')->fetch_assoc()['c'] ?? 0;

// Count classes, sessions, enrollments
$classCount   = $conn->query('SELECT COUNT(*) AS c FROM classes')->fetch_assoc()['c'] ?? 0;
$sessionCount = $conn->query('SELECT COUNT(*) AS c FROM academic_session')->fetch_assoc()['c'] ?? 0;
$enrollCount  = $conn->query('SELECT COUNT(*) AS c FROM enrollment')->fetch_assoc()['c'] ?? 0;

// Students per session
$sessionData = $conn->query("
  SELECT a.session_name AS sesi, COUNT(s.ic) AS total
  FROM students s
  LEFT JOIN academic_session a ON s.session_id = a.session_id
  GROUP BY a.session_name
");
$sessions = []; 
$studentTotals = [];
while ($row = $sessionData->fetch_assoc()) {
  $sessions[] = $row['sesi'] ?? 'Unknown';
  $studentTotals[] = $row['total'];
}

// Enrollment per class
$enrollData = $conn->query("
    SELECT c.class_name, COUNT(e.enroll_id) as total
    FROM enrollment e
    JOIN classes_academic_session cas ON e.class_id = cas.id
    JOIN classes c ON cas.class_id = c.class_id
    GROUP BY c.class_name
");
$classNames = []; 
$classTotals = [];
while ($row = $enrollData->fetch_assoc()) {
  $classNames[] = $row['class_name'];
  $classTotals[] = $row['total'];
}
?>

<!-- ======================= STYLE SECTION ======================= -->
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f8f9fc, #eef2f7);
    color: #333;
  }

  h2 {
    font-weight: 700;
    color: #343a40;
    margin-top: 20px;
  }

  .card {
    border-radius: 20px;
    overflow: hidden;
    border: none;
    transition: all 0.3s ease-in-out;
  }

  .card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  }

  .card-body h2 {
    font-weight: 700;
  }

  .card-body h6 {
    font-weight: 500;
    opacity: 0.9;
  }

  .card-header {
    font-weight: 600;
    border-bottom: none;
  }

  .btn {
    border-radius: 10px;
    font-weight: 500;
  }

  .btn-outline-primary:hover {
    background: #4e73df;
    color: white;
  }

  .btn-outline-success:hover {
    background: #1cc88a;
    color: white;
  }

  .btn-outline-warning:hover {
    background: #f6c23e;
    color: white;
  }

  .btn-outline-info:hover {
    background: #36b9cc;
    color: white;
  }

  .btn-outline-secondary:hover {
    background: #858796;
    color: white;
  }

  .card-header.bg-light {
    background-color: #f8f9fc !important;
    color: #343a40;
    font-weight: 600;
  }

  canvas {
    max-height: 300px;
  }

  .shadow-sm {
    box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
  }

  @media (max-width: 768px) {
    .card { margin-bottom: 20px; }
  }
</style>

<!-- ======================= DASHBOARD CONTENT ======================= -->

<h2 class="mb-4">Dashboard</h2>

<!-- Statistic Cards -->
<div class="row text-white">
  <div class="col-md-4">
    <div class="card shadow-sm mb-3" style="background: linear-gradient(135deg,#4e73df,#224abe);">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div><h6>Total Staff</h6><h2><?=$staffCount?></h2></div>
        <i class="bi bi-person-badge display-5"></i>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm mb-3" style="background: linear-gradient(135deg,#1cc88a,#0f5132);">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div><h6>Total Students</h6><h2><?=$studentCount?></h2></div>
        <i class="bi bi-people display-5"></i>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm mb-3" style="background: linear-gradient(135deg,#f6c23e,#cc9a06);">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div><h6>Total Parents</h6><h2><?=$parentCount?></h2></div>
        <i class="bi bi-people-fill display-5"></i>
      </div>
    </div>
  </div>
</div>

<div class="row text-white">
  <div class="col-md-4">
    <div class="card shadow-sm mb-3" style="background: linear-gradient(135deg,#36b9cc,#117a8b);">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div><h6>Total Classes</h6><h2><?=$classCount?></h2></div>
        <i class="bi bi-journal-bookmark display-5"></i>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm mb-3" style="background: linear-gradient(135deg,#858796,#343a40);">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div><h6>Total Sessions</h6><h2><?=$sessionCount?></h2></div>
        <i class="bi bi-calendar display-5"></i>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm mb-3" style="background: linear-gradient(135deg,#e74a3b,#7f1d1d);">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div><h6>Total Enrollments</h6><h2><?=$enrollCount?></h2></div>
        <i class="bi bi-person-check display-5"></i>
      </div>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
  <div class="col-md-12">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white"><b>Quick Actions</b></div>
      <div class="card-body">
        <a href="add_staff.php" class="btn btn-outline-primary btn-sm me-2"><i class="bi bi-person-plus"></i> Add Staff</a>
        <a href="add_student.php" class="btn btn-outline-success btn-sm me-2"><i class="bi bi-person-plus-fill"></i> Add Student</a>
        <a href="parents.php" class="btn btn-outline-warning btn-sm me-2"><i class="bi bi-people-fill"></i> Add Parent</a>
        <a href="generate_classes.php" class="btn btn-outline-info btn-sm me-2"><i class="bi bi-journal-plus"></i> Add Class</a>
        <a href="academic_session.php" class="btn btn-outline-secondary btn-sm me-2"><i class="bi bi-calendar-plus"></i> Add Session</a>
      </div>
    </div>
  </div>
</div>

<!-- Charts Section -->
<div class="row mt-4">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header bg-light"><b>Students per Session</b></div>
      <div class="card-body"><canvas id="studentsChart"></canvas></div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header bg-light"><b>User Distribution</b></div>
      <div class="card-body"><canvas id="userChart"></canvas></div>
    </div>
  </div>
</div>

<div class="row mt-4 mb-5">
  <div class="col-md-12">
    <div class="card shadow-sm">
      <div class="card-header bg-light"><b>Enrollment per Class</b></div>
      <div class="card-body"><canvas id="enrollmentChart"></canvas></div>
    </div>
  </div>
</div>

<!-- ChartJS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Students per Session
new Chart(document.getElementById('studentsChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($sessions) ?>,
    datasets: [{
      label: 'Students',
      data: <?= json_encode($studentTotals) ?>,
      backgroundColor: 'rgba(78, 115, 223, 0.6)',
      borderColor: 'rgba(78, 115, 223, 1)',
      borderWidth: 1
    }]
  },
  options: {responsive:true, scales:{y:{beginAtZero:true}}}
});

// User Distribution (Staff, Students, Parents)
new Chart(document.getElementById('userChart'), {
  type: 'pie',
  data: {
    labels: ['Staff','Students','Parents'],
    datasets: [{
      data: [<?=$staffCount?>, <?=$studentCount?>, <?=$parentCount?>],
      backgroundColor: ['#4e73df','#1cc88a','#f6c23e']
    }]
  }
});

// Enrollment per Class
new Chart(document.getElementById('enrollmentChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($classNames) ?>,
    datasets: [{
      label: 'Total Students',
      data: <?= json_encode($classTotals) ?>,
      backgroundColor: 'rgba(246, 194, 62, 0.6)',
      borderColor: 'rgba(246, 194, 62, 1)',
      borderWidth: 1
    }]
  },
  options: {responsive:true, scales:{y:{beginAtZero:true}}}
});
</script>

<?php include 'footer.php'; ?>
