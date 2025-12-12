<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: classes_register.php"); exit; }

$cls = $conn->query("SELECT * FROM classes WHERE class_id=$id")->fetch_assoc();
if (!$cls) { echo "<div class='alert alert-danger'>Class not found!</div>"; include 'footer.php'; exit; }

$error=''; $success='';

if ($_SERVER['REQUEST_METHOD']=='POST') {
  $name = trim($_POST['class_name']);
  if ($name=='') {
    $error='Class name cannot be empty!';
  } else {
    $upd=$conn->prepare("UPDATE classes SET class_name=? WHERE class_id=?");
    $upd->bind_param('si',$name,$id);
    if($upd->execute()){
      $success='Class updated successfully!';
      $cls['class_name']=$name;
    } else {
      $error='Error updating class.';
    }
  }
}
?>

<h3><i class="bi bi-pencil-square"></i> Edit Class</h3>
<?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>

<div class="card p-4" style="max-width:600px;">
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Class Name</label>
      <input type="text" name="class_name" class="form-control" value="<?=htmlspecialchars($cls['class_name'])?>" required>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="classes_register.php" class="btn btn-secondary">Back</a>
  </form>
</div>

<?php include 'footer.php'; ?>
