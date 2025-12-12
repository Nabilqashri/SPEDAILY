<?php require 'auth.php'; require 'db.php'; include 'header.php'; include 'sidebar.php';
$s = $conn->query('SELECT * FROM settings LIMIT 1')->fetch_assoc();
?>
<h3>Settings</h3>
<div class="card p-3"><form method="post" action="update_setting.php">
  <div class="mb-3"><label>System Name</label><input name="system_name" class="form-control" value="<?=htmlspecialchars($s['system_name']??'SPEDaily')?>"></div>
  <div class="mb-3"><label>Admin Email</label><input name="admin_email" class="form-control" value="<?=htmlspecialchars($s['admin_email']??'')?>"></div>
  <div class="mb-3"><label>Contact Number</label><input name="contact_number" class="form-control" value="<?=htmlspecialchars($s['contact_number']??'')?>"></div>
  <button class="btn btn-primary">Save</button>
</form></div>
<?php include 'footer.php'; ?>
