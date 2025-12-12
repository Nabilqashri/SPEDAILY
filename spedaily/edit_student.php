<?php
require 'auth.php'; 
require 'db.php'; 
include 'header.php'; 
include 'sidebar.php';

$ic = $_GET['ic'] ?? '';
if (!$ic) { header('Location: student.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM students WHERE ic=?");
$stmt->bind_param("s", $ic);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
if (!$student) { header('Location: student.php'); exit; }

$error=''; $success='';

// ambil semua sesi & OKU categories
$sessions = $conn->query("SELECT * FROM academic_session ORDER BY session_id DESC");
$okuList = $conn->query("SELECT * FROM oku_categories ORDER BY oku_name ASC");

if ($_SERVER['REQUEST_METHOD']=='POST') {
  $name = trim($_POST['name']);
  $no_oku = trim($_POST['no_oku']);
  $kategori = isset($_POST['kategori_oku']) ? implode(', ', $_POST['kategori_oku']) : '';
  $session_id = intval($_POST['session_id']);
  $profile = $student['profile_pic'];

  // semak IC (format semula tanpa dash)
  $clean_ic = preg_replace('/[^0-9]/', '', $ic);
  if (strlen($clean_ic) !== 12) {
      echo "<script>alert('IC must be 12 digits only'); window.history.back();</script>";
      exit;
  }
  $formatted_ic = substr($clean_ic,0,6) . '-' . substr($clean_ic,6,2) . '-' . substr($clean_ic,8);

  // semak IC / Kad OKU
  $check = $conn->prepare('SELECT ic FROM students WHERE (oku_no=? OR ic=?) AND ic<>?');
  $check->bind_param('sss', $no_oku, $formatted_ic, $ic);
  $check->execute();
  if ($check->get_result()->num_rows > 0) {
    $error = '⚠️ IC or OKU card already used by another student!';
  } else {
    if (!empty($_FILES['profile_pic']['name'])) {
      if(!is_dir('uploads')) mkdir('uploads',0755);
      $profile = time().'_'.basename($_FILES['profile_pic']['name']);
      move_uploaded_file($_FILES['profile_pic']['tmp_name'], 'uploads/'.$profile);
    }

    $upd = $conn->prepare('UPDATE students SET ic=?, name=?, oku_no=?, kategori_oku=?, session_id=?, profile_pic=? WHERE ic=?');
    $upd->bind_param('sssssss', $formatted_ic, $name, $no_oku, $kategori, $session_id, $profile, $ic);
    if ($upd->execute()) {
      $success = '✅ Student information updated successfully.';
      $student = $conn->query("SELECT * FROM students WHERE ic='".$conn->real_escape_string($formatted_ic)."'")->fetch_assoc();
    } else {
      $error = 'Error: '.$upd->error;
    }
  }
}
?>

<h2>Edit Student</h2>

<?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>

<div class="card p-3">
<form method="post" enctype="multipart/form-data">
  <div class="mb-3">
    <label>IC</label>
    <input name="ic" class="form-control" value="<?=htmlspecialchars($student['ic'])?>" readonly>
  </div>
  <div class="mb-3">
    <label>Name</label>
    <input name="name" class="form-control" value="<?=htmlspecialchars($student['name'])?>" required>
  </div>
  <div class="mb-3">
    <label>No. OKU</label>
    <input name="no_oku" class="form-control" value="<?=htmlspecialchars($student['oku_no'])?>">
  </div>

  <div class="mb-3">
    <label>Kategori OKU</label><br>
    <?php
      $selectedCategories = explode(', ', $student['kategori_oku'] ?? '');
      if ($okuList->num_rows > 0):
        while($o = $okuList->fetch_assoc()):
          $checked = in_array($o['oku_name'], $selectedCategories) ? 'checked' : '';
    ?>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="checkbox" name="kategori_oku[]" value="<?=htmlspecialchars($o['oku_name'])?>" <?=$checked?>>
        <label class="form-check-label"><?=htmlspecialchars($o['oku_name'])?></label>
      </div>
    <?php endwhile; endif; ?>
  </div>

  <div class="mb-3">
    <label>Sesi Akademik</label>
    <select name="session_id" class="form-select" required>
      <option value="">-- Select Session --</option>
      <?php while($s=$sessions->fetch_assoc()): ?>
        <option value="<?=$s['session_id']?>" <?=($s['session_id']==$student['session_id'])?'selected':''?>>
          <?=$s['session_name']?> <?=$s['session_status']==1?'(Active)':''?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="mb-3">
    <label>Photo</label><br>
    <?php if($student['profile_pic']): ?>
      <img src="uploads/<?=htmlspecialchars($student['profile_pic'])?>" width="80" class="rounded mb-2"><br>
    <?php endif; ?>
    <input type="file" name="profile_pic" class="form-control">
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="student.php" class="btn btn-secondary">Back</a>
</form>
</div>

<?php include 'footer.php'; ?>
