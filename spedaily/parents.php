<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$error = ''; 
$success = '';
$old = ['student_ic'=>'','parent_ic'=>'','parent_name'=>'','phone'=>'','email'=>''];

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $student_ic  = trim($_POST['student_ic']);
    $parent_ic   = trim($_POST['parent_ic']);
    $parent_name = trim($_POST['parent_name']);
    $phone       = trim($_POST['phone']);
    $email       = trim($_POST['email']);
    $old = compact('student_ic','parent_ic','parent_name','phone','email');

    // Check sama ada parent IC sudah ada
    $dup = $conn->prepare("SELECT parent_ic FROM parents WHERE parent_ic=?");
    $dup->bind_param("s",$parent_ic);
    $dup->execute();

    if ($dup->get_result()->num_rows>0) {
        $error = "⚠️ Parent IC already exists!";
        $old['parent_ic']='';
    } else {
        $check = $conn->prepare("SELECT ic FROM students WHERE ic=?");
        $check->bind_param("s",$student_ic);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows==0) {
            $error = "Student IC not found in database.";
        } else {
            $ins = $conn->prepare("INSERT INTO parents (student_ic,parent_ic,parent_name,phone,email) VALUES (?,?,?,?,?)");
            $ins->bind_param("sssss",$student_ic,$parent_ic,$parent_name,$phone,$email);
            if ($ins->execute()) {
                $success = "✅ Parent registered successfully.";
                $old = ['student_ic'=>'','parent_ic'=>'','parent_name'=>'','phone'=>'','email'=>''];
            } else {
                $error = "Error: ".$ins->error;
            }
        }
    }
}
?>
<h3>Register Parent</h3>
<div class="card p-3" style="max-width:600px;">
<?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label>Student IC</label>
    <input type="text" name="student_ic" class="form-control" required value="<?=$old['student_ic']?>">
  </div>
  <div class="mb-3">
    <label>Parent IC</label>
    <input type="text" name="parent_ic" class="form-control" required value="<?=$old['parent_ic']?>">
  </div>
  <div class="mb-3">
    <label>Parent Name</label>
    <input type="text" name="parent_name" class="form-control" required value="<?=$old['parent_name']?>">
  </div>
  <div class="mb-3">
    <label>Phone</label>
    <input type="text" name="phone" class="form-control" value="<?=$old['phone']?>">
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" value="<?=$old['email']?>">
  </div>
  <button class="btn btn-primary">Save</button>
  <a href="parents_list.php" class="btn btn-secondary">Back</a>
</form>
</div>
<?php include 'footer.php'; ?>
