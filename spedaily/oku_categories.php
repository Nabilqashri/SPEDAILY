<?php
require 'auth.php'; require 'db.php';
include 'header.php'; include 'sidebar.php';

$error=''; $success='';

if ($_SERVER['REQUEST_METHOD']=='POST') {
  $oku_name = trim($_POST['oku_name']);
  if ($oku_name=='') {
    $error="Please enter an OKU category name.";
  } else {
    $stmt=$conn->prepare("INSERT INTO oku_categories (oku_name) VALUES (?)");
    $stmt->bind_param('s',$oku_name);
    if ($stmt->execute()) $success="OKU category added successfully!";
    else $error="Error: ".$stmt->error;
  }
}

if (isset($_GET['delete'])) {
  $id=intval($_GET['delete']);
  $conn->query("DELETE FROM oku_categories WHERE oku_id=$id");
  $success="OKU category deleted.";
}

$oku=$conn->query("SELECT * FROM oku_categories ORDER BY oku_name ASC");
?>
<h3><i class="bi bi-universal-access"></i> Manage OKU Categories</h3>

<?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>

<div class="card p-3 mb-3">
  <form method="post" class="d-flex gap-2">
    <input type="text" name="oku_name" placeholder="Enter OKU category name" class="form-control" required>
    <button class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add</button>
  </form>
</div>

<div class="card p-3">
  <table class="table table-bordered align-middle">
    <thead class="table-dark"><tr><th>#</th><th>Category Name</th><th>Action</th></tr></thead>
    <tbody>
      <?php $i=1; while($r=$oku->fetch_assoc()): ?>
      <tr>
        <td><?=$i++?></td>
        <td><?=$r['oku_name']?></td>
        <td><a href="?delete=<?=$r['oku_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this category?')"><i class="bi bi-trash"></i></a></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
