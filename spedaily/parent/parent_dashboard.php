<?php
require '../auth.php';
require '../db.php';
include '../header.php';
include 'parent_sidebar.php';

$parent_ic = $_SESSION['ic'] ?? '';
$parent_name = $_SESSION['name'] ?? 'Parent';
?>
<div class="container mt-4">
  <h2 class="mb-4"><i class="bi bi-person-heart"></i> Welcome, <?= htmlspecialchars($parent_name) ?></h2>

  <div class="card shadow-sm p-4 mb-4">
    <h5 class="text-secondary mb-3"><i class="bi bi-info-circle"></i> Parent Dashboard</h5>
    <p>
      Welcome to SPEDaily Parent Portal. Here, you can view your child’s weekly performance reports prepared by their teacher.
      Below is a reference for the <strong>Tahap Penguasaan (TP)</strong> levels used in each report.
    </p>
  </div>

  <!-- TP Levels Information Table -->
  <div class="card shadow-sm p-4 mb-4">
    <h5 class="text-primary mb-3"><i class="bi bi-bar-chart-line"></i> Tahap Penguasaan (TP) Information</h5>
    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center">
        <thead class="table-light">
          <tr>
            <th style="width:10%">TP Level</th>
            <th>Description</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>TP1</strong></td>
            <td>Belum Menguasai — Murid belum menunjukkan penguasaan terhadap kemahiran atau pengetahuan yang diajar.</td>
          </tr>
          <tr>
            <td><strong>TP2</strong></td>
            <td>Menguasai Sebahagian — Murid mula menunjukkan kefahaman asas terhadap topik dengan bantuan guru.</td>
          </tr>
          <tr>
            <td><strong>TP3</strong></td>
            <td>Menguasai dengan Bimbingan — Murid dapat melaksanakan tugasan dengan bimbingan dan sokongan tambahan.</td>
          </tr>
          <tr>
            <td><strong>TP4</strong></td>
            <td>Menguasai dengan Baik — Murid dapat melaksanakan tugasan secara berdikari dengan baik.</td>
          </tr>
          <tr>
            <td><strong>TP5</strong></td>
            <td>Menguasai Sepenuhnya — Murid menunjukkan kefahaman menyeluruh dan pelaksanaan yang konsisten.</td>
          </tr>
          <tr>
            <td><strong>TP6</strong></td>
            <td>Menguasai Secara Konsisten dan Kreatif — Murid mengaplikasikan kemahiran dengan yakin, konsisten dan kreatif dalam pelbagai situasi.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Button to view reports -->
  <div class="text-center mt-4">
    <a href="parent_view_report.php" class="btn btn-primary btn-lg">
      <i class="bi bi-journal-text"></i> View Child Reports
    </a>
  </div>
</div>

<?php include '../footer.php'; ?>
