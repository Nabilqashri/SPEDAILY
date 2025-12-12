<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$ic = $_GET['ic'] ?? '';
if (!$ic) header('Location: staff.php');

$stmt = $conn->prepare('SELECT * FROM staff WHERE ic=?');
$stmt->bind_param('s',$ic);
$stmt->execute();
$staff = $stmt->get_result()->fetch_assoc();
if (!$staff) header('Location: staff.php');
?>

<div class="card p-3" style="max-width:720px;">
  <div class="text-center">
    <?php
      $picPath = 'uploads/' . htmlspecialchars($staff['profile_pic']);
      if (!empty($staff['profile_pic']) && file_exists($picPath)):
    ?>
      <img src="<?=$picPath?>" width="140" class="rounded-circle mb-2">
    <?php else: ?>
      <img src="default-avatar.png" width="140" class="rounded-circle mb-2">
    <?php endif; ?>
  </div>

  <ul class="list-group">
    <li class="list-group-item"><b>IC:</b> <?=htmlspecialchars($staff['ic'])?></li>
    <li class="list-group-item"><b>Name:</b> <?=htmlspecialchars($staff['name'])?></li>
    <li class="list-group-item"><b>Category:</b> <?=htmlspecialchars($staff['category'])?></li>
    <li class="list-group-item"><b>Phone:</b> <?=htmlspecialchars($staff['phone'])?></li>
    <li class="list-group-item"><b>Email:</b> <?=htmlspecialchars($staff['email'])?></li>
  </ul>

  <div class="mt-3">
    <a href="edit_staff.php?ic=<?=urlencode($staff['ic'])?>" class="btn btn-warning">Edit</a>
    <a href="staff.php" class="btn btn-secondary">Back</a>
  </div>
</div>

<?php include 'footer.php'; ?>
