<?php
require 'auth.php'; 
require 'db.php'; 
include 'header.php'; 
include 'sidebar.php';

$ic = $_GET['ic'] ?? ''; 
if (!$ic) header('Location: staff.php');

// format tanpa dash untuk semakan
$clean_ic = preg_replace('/[^0-9]/', '', $ic);

$stmt = $conn->prepare('SELECT * FROM staff WHERE ic=?'); 
$stmt->bind_param('s', $ic); 
$stmt->execute(); 
$staff = $stmt->get_result()->fetch_assoc();

if (!$staff) header('Location: staff.php');

if ($_SERVER['REQUEST_METHOD']=='POST') {
  $name = $_POST['name']; 
  $category = $_POST['category']; 
  $phone = $_POST['phone']; 
  $email = $_POST['email']; 
  $profile = $staff['profile_pic'];

  // semak panjang IC
  $checkIC = preg_replace('/[^0-9]/', '', $ic);
  if (strlen($checkIC) !== 12) {
    echo "<script>alert('IC must be 12 digits only'); window.history.back();</script>";
    exit;
  }

  // format IC sebelum simpan
  $formatted_ic = substr($checkIC,0,6) . '-' . substr($checkIC,6,2) . '-' . substr($checkIC,8);

  if (!empty($_FILES['profile_pic']['name'])) { 
      if(!is_dir('uploads')) mkdir('uploads',0755); 
      $profile = time().'_'.basename($_FILES['profile_pic']['name']); 
      move_uploaded_file($_FILES['profile_pic']['tmp_name'],'uploads/'.$profile); 
  }

  $upd = $conn->prepare('UPDATE staff SET ic=?, name=?, category=?, phone=?, email=?, profile_pic=? WHERE ic=?');
  $upd->bind_param('sssssss',$formatted_ic,$name,$category,$phone,$email,$profile,$ic); 

  if ($upd->execute()) {
      header('Location: staff.php');
  } else {
      $error='Error: '.$upd->error;
  }
}
?>
<div class="card p-3">
  <h2>Edit Staff</h2>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-3"><label>Name</label><input name="name" class="form-control" value="<?=htmlspecialchars($staff['name'])?>"></div>
    <div class="mb-3"><label>Category</label>
      <select name="category" class="form-select">
        <option value="admin" <?= $staff['category']=='admin'?'selected':''?>>admin</option>
        <option value="staff" <?= $staff['category']=='staff'?'selected':''?>>staff</option>
      </select>
    </div>
    <div class="mb-3"><label>Phone</label><input name="phone" class="form-control" value="<?=htmlspecialchars($staff['phone'])?>"></div>
    <div class="mb-3"><label>Email</label><input name="email" class="form-control" value="<?=htmlspecialchars($staff['email'])?>"></div>
    <div class="mb-3">
      <label>Photo</label>
      <?php if($staff['profile_pic']): ?><br><img src="<?=htmlspecialchars($staff['profile_pic'])?>" width="80"><br><?php endif; ?>
      <input type="file" name="profile_pic" class="form-control">
    </div>
    <button class="btn btn-primary">Update</button> 
    <a href="staff.php" class="btn btn-secondary">Back</a>
  </form>
</div>
<?php include 'footer.php'; ?>
