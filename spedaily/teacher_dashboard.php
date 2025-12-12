<?php
require 'auth.php';
include 'header.php';
include 'sidebar.php';
?>
<h2>Teacher Dashboard</h2>
<div class="row mt-4">
  <div class="col-md-6">
    <div class="card bg-info text-white mb-3">
      <div class="card-body">
        <h5 class="card-title">Welcome <?=htmlspecialchars($_SESSION['staff_name'])?></h5>
        <p class="card-text">This is your teacher dashboard.</p>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
