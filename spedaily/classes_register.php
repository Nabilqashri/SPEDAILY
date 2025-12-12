<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$error=''; $success='';

// proses tambah class
if ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['add_class'])) {
  $class_name = trim($_POST['class_name']);
  if ($class_name=='') {
    $error = 'Class name cannot be empty!';
  } else {
    $check = $conn->prepare("SELECT * FROM classes WHERE class_name=?");
    $check->bind_param('s', $class_name);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
      $error = 'Class already exists!';
    } else {
      $ins = $conn->prepare("INSERT INTO classes (class_name) VALUES (?)");
      $ins->bind_param('s', $class_name);
      if ($ins->execute()) $success='Class added successfully!';
      else $error='Error adding class.';
    }
  }
}

// proses delete class
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $del = $conn->prepare("DELETE FROM classes WHERE class_id=?");
  $del->bind_param('i', $id);
  if ($del->execute()) $success='Class deleted successfully!';
  else $error='Error deleting class.';
}

// dapatkan semua classes
$list = $conn->query("SELECT * FROM classes ORDER BY class_name ASC");
?>

<h3><i class="bi bi-journal-plus"></i> Register Classes</h3>
<?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>

<div class="card shadow-sm p-4 mb-4">
  <form method="post" class="row g-3 align-items-center">
    <div class="col-md-8">
      <label class="form-label">Class Name</label>
      <input type="text" name="class_name" class="form-control" placeholder="Example: Topaz" required>
    </div>
    <div class="col-md-4">
      <button type="submit" name="add_class" class="btn btn-success w-100"><i class="bi bi-plus-circle"></i> Add Class</button>
    </div>
  </form>
</div>

<div class="card shadow-sm p-3">
  <h5 class="mb-3"><i class="bi bi-list-ul"></i> Registered Classes</h5>
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center">
      <thead class="table-dark">
        <tr>
          <th style="width:10%">No</th>
          <th>Class Name</th>
          <th style="width:20%">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while($c=$list->fetch_assoc()): ?>
        <tr>
          <td><?=$no++?></td>
          <td><?=$c['class_name']?></td>
          <td>
            <a href="edit_class.php?id=<?=$c['class_id']?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
            <a href="?delete=<?=$c['class_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this class?')"><i class="bi bi-trash"></i> Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
        <?php if ($list->num_rows==0): ?>
        <tr><td colspan="3" class="text-muted">No classes registered yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
