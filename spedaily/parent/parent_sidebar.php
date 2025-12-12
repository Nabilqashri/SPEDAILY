<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="bg-dark text-white p-3"
  style="width:240px;height:100vh;position:fixed;left:0;top:0;overflow-y:auto;">
  <h4 class="text-center mb-3">SPEDaily</h4>
  <hr class="border-light">

  <ul class="nav flex-column">
    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= $current=='parent_dashboard.php'?'bg-primary':'' ?>"
         href="parent_dashboard.php"><i class="bi bi-house-door me-2"></i>Dashboard</a>
    </li>

    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= $current=='parent_view_report.php'?'bg-primary':'' ?>"
         href="parent_view_report.php"><i class="bi bi-journal-text me-2"></i>View Reports</a>
    </li>
  </ul>

  <hr class="border-light">
  <a href="../logout.php" class="btn btn-danger w-100">
    <i class="bi bi-box-arrow-right me-1"></i>Logout
  </a>
</aside>
<div style="margin-left:260px; padding:24px;">
