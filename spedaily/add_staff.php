<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$error = '';
$success = '';
$old = ['ic'=>'','name'=>'','category'=>'teacher','phone'=>'','email'=>''];

if ($_SERVER['REQUEST_METHOD']=='POST') {
  $ic = preg_replace('/[^0-9]/', '', $_POST['ic']); // buang dash jika ada
  $name = trim($_POST['name']); 
  $category = trim($_POST['category']);
  $phone = trim($_POST['phone']); 
  $email = trim($_POST['email']);
  $profile = null;
  $old = compact('ic','name','category','phone','email');

  // IC mesti 12 digit
  if (strlen($ic) !== 12) {
      echo "<script>alert('IC must be 12 digits only'); window.history.back();</script>";
      exit;
  }

  // formatkan IC jadi contoh 010203-04-0506
  $formatted_ic = substr($ic,0,6) . '-' . substr($ic,6,2) . '-' . substr($ic,8);

  $check = $conn->prepare('SELECT ic FROM staff WHERE ic=?');
  $check->bind_param('s',$formatted_ic);
  $check->execute();

  if ($check->get_result()->num_rows > 0) {
    $error = '⚠️ IC already exists! Please check the IC.';
    $old['ic'] = '';
  } else {
    if (!empty($_FILES['profile_pic']['name'])) { 
        if(!is_dir('uploads')) mkdir('uploads',0755); 
        $profile = time().'_'.basename($_FILES['profile_pic']['name']); 
        move_uploaded_file($_FILES['profile_pic']['tmp_name'],'uploads/'.$profile); 
    }
    $default = 'admin123';
    $ins = $conn->prepare('INSERT INTO staff (ic,name,category,phone,email,profile_pic,password) VALUES (?,?,?,?,?,?,?)');
    $ins->bind_param('sssssss',$formatted_ic,$name,$category,$phone,$email,$profile,$default);
    if ($ins->execute()) {
      $success = '✅ Staff added successfully (default password: admin123)';
      $old = ['ic'=>'','name'=>'','category'=>'teacher','phone'=>'','email'=>'']; 
    } else {
      $error = 'Error: '.$ins->error;
    }
  }
}
?>

<?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>

<div class="card p-3">
<form method="post" enctype="multipart/form-data">
<h2>Staff Registration</h2>
  <div class="mb-3"><label>IC</label>
    <input name="ic" class="form-control" required value="<?=$old['ic']?>" maxlength="12" pattern="[0-9]{12}" title="IC must be 12 digits only">
  </div>
  <div class="mb-3"><label>Name</label>
    <input name="name" class="form-control" required value="<?=$old['name']?>">
  </div>
  <div class="mb-3"><label>Category</label>
    <select name="category" class="form-select">
      <option value="teacher" <?=$old['category']=='teacher'?'selected':''?>>Teacher</option>
      <option value="admin" <?=$old['category']=='admin'?'selected':''?>>Admin</option>
    </select>
  </div>
  <div class="mb-3"><label>Phone</label>
    <input name="phone" class="form-control" value="<?=$old['phone']?>">
  </div>
  <div class="mb-3"><label>Email</label>
    <input name="email" class="form-control" type="email" value="<?=$old['email']?>">
  </div>
  <div class="mb-3"><label>Photo</label>
    <input type="file" name="profile_pic" class="form-control">
  </div>
  <button class="btn btn-primary">Save</button>
  <a href="staff.php" class="btn btn-secondary">Back</a>
</form>
</div>
<?php include 'footer.php'; ?>
