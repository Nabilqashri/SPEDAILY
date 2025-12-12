<?php
require 'auth.php'; 
require 'db.php'; 
include 'header.php'; 
include 'sidebar.php';

$error=''; 
$success='';

// nilai awal
$old = [
  'ic' => '',
  'name' => '',
  'no_oku' => '',
  'kategori_oku' => [],
  'session_id' => ''
];

$sessions = $conn->query("SELECT * FROM academic_session ORDER BY session_id DESC");

if ($_SERVER['REQUEST_METHOD']=='POST') {
  $ic = preg_replace('/[^0-9]/', '', $_POST['ic']); // buang dash jika ada
  $name = trim($_POST['name']); 
  $no_oku = trim($_POST['no_oku']);
  $kategori = isset($_POST['kategori_oku']) ? $_POST['kategori_oku'] : [];
  $session_id = intval($_POST['session_id']); 
  $old = [
    'ic' => $ic,
    'name' => $name,
    'no_oku' => $no_oku,
    'kategori_oku' => $kategori,
    'session_id' => $session_id
  ];
  $profile = null;

  // IC mesti 12 digit
  if (strlen($ic) !== 12) {
      echo "<script>alert('IC must be 12 digits only'); window.history.back();</script>";
      exit;
  }

  // formatkan IC ke bentuk 010203-04-0506
  $formatted_ic = substr($ic,0,6) . '-' . substr($ic,6,2) . '-' . substr($ic,8);

  // semak IC & No OKU
  $check = $conn->prepare('SELECT ic FROM students WHERE ic=? OR oku_no=?');
  $check->bind_param('ss',$formatted_ic,$no_oku);
  $check->execute();

  if ($check->get_result()->num_rows>0) {
      $error='⚠️ IC or OKU number already exists! Please verify.';
      $old['ic']='';
  } else {
    if (!empty($_FILES['profile_pic']['name'])) { 
        if(!is_dir('uploads')) mkdir('uploads',0755); 
        $profile = time().'_'.basename($_FILES['profile_pic']['name']); 
        move_uploaded_file($_FILES['profile_pic']['tmp_name'],'uploads/'.$profile); 
    }
    $kategori_str = implode(', ',$kategori);
    $ins = $conn->prepare('INSERT INTO students (ic,name,oku_no,kategori_oku,session_id,profile_pic) VALUES (?,?,?,?,?,?)'); 
    $ins->bind_param('ssssss',$formatted_ic,$name,$no_oku,$kategori_str,$session_id,$profile);
    if ($ins->execute()) {
        $success='✅ Student added successfully.';
        $old=['ic'=>'','name'=>'','no_oku'=>'','kategori_oku'=>[],'session_id'=>''];
    } else {
        $error='Error: '.$ins->error;
    }
  }
}
?>
<?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>

<div class="card p-3">
<form method="post" enctype="multipart/form-data">
<h2>Students Registration</h2>
  <div class="mb-3"><label>IC</label>
    <input name="ic" class="form-control" required value="<?=$old['ic']?>" maxlength="12" pattern="[0-9]{12}" title="IC must be 12 digits only">
  </div>
  <div class="mb-3"><label>Name</label>
    <input name="name" class="form-control" required value="<?=$old['name']?>">
  </div>
  <div class="mb-3"><label>No. OKU</label>
    <input name="no_oku" class="form-control" value="<?=$old['no_oku']?>">
  </div>

  <div class="mb-3">
    <label>Kategori OKU</label><br>
    <?php
      $okuList = $conn->query("SELECT * FROM oku_categories ORDER BY oku_name ASC");
      if ($okuList->num_rows > 0):
        while($o = $okuList->fetch_assoc()):
          $checked = (is_array($old['kategori_oku']) && in_array($o['oku_name'],$old['kategori_oku'])) ? 'checked' : '';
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
      <?php 
      $sessions->data_seek(0);
      while($s=$sessions->fetch_assoc()): ?>
        <option value="<?=$s['session_id']?>" <?=$old['session_id']==$s['session_id']?'selected':''?>><?=$s['session_name']?> <?=$s['session_status']==1?'(Active)':''?></option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="mb-3"><label>Photo</label><input type="file" name="profile_pic" class="form-control"></div>
  <button class="btn btn-primary">Save</button>
  <a href="student.php" class="btn btn-secondary">Back</a>
</form>
</div>
<?php include 'footer.php'; ?>
