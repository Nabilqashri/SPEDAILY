<?php
require '../auth.php';
require '../db.php';
include '../header.php';
include 'teacher_sidebar.php';

$teacher_ic = $_SESSION['ic'];

// Dapatkan ringkasan Tahap Penguasaan
$tp_query = $conn->query("
  SELECT tp_level, COUNT(*) AS total
  FROM weekly_reports
  WHERE teacher_ic = '$teacher_ic'
  GROUP BY tp_level
");

$tp_desc = [
  'TP1' => 'Belum Menguasai',
  'TP2' => 'Menguasai Sebahagian',
  'TP3' => 'Menguasai dengan Bimbingan',
  'TP4' => 'Menguasai dengan Baik',
  'TP5' => 'Menguasai Sepenuhnya',
  'TP6' => 'Menguasai Secara Konsisten dan Kreatif'
];

$tp_labels = [];
$tp_values = [];
while ($row = $tp_query->fetch_assoc()) {
  $tp_labels[] = $row['tp_level'] ?? '';
  $tp_values[] = $row['total'] ?? 0;
}
?>

<div class="container-fluid">
  <h2 class="mb-4"><i class="bi bi-person-circle"></i> Welcome, <?=htmlspecialchars($_SESSION['name'])?></h2>

  <div class="card shadow-sm p-4 mb-4">
    <h5 class="text-secondary mb-3"><i class="bi bi-info-circle"></i> Teacher Dashboard</h5>
    <p>Here you can view your students’ weekly performance and progress levels (Tahap Penguasaan - TP).</p>
  </div>

  <div class="card shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="text-primary"><i class="bi bi-bar-chart-line"></i> Tahap Penguasaan (TP) Summary</h5>
      <a href="teacher_weekly_report.php" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-journal-text"></i> View All Reports
      </a>
    </div>

    <div class="table-responsive mb-4">
      <table class="table table-bordered align-middle text-center">
        <thead class="table-light">
          <tr>
            <th>TP Level</th>
            <th>Description</th>
            <th>Total Reports</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($tp_labels)): ?>
            <?php foreach ($tp_labels as $i => $tp): ?>
              <tr>
                <td><strong><?=htmlspecialchars($tp)?></strong></td>
                <td><?=htmlspecialchars($tp_desc[$tp] ?? '-')?></td>
                <td><?=htmlspecialchars($tp_values[$i])?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="3" class="text-muted">No data available yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <canvas id="tpChart" height="120"></canvas>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('tpChart');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?=json_encode($tp_labels)?>,
    datasets: [{
      label: 'Number of Reports',
      data: <?=json_encode($tp_values)?>,
      backgroundColor: [
        '#f8d7da', '#ffe5b4', '#fff3cd', '#d1e7dd', '#cfe2ff', '#e2d5f5'
      ],
      borderColor: '#999',
      borderWidth: 1
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
  }
});
</script>

<?php include '../footer.php'; ?>
