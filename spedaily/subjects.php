<?php
require 'auth.php'; require 'db.php';
include 'header.php'; include 'sidebar.php';

$error=''; $success='';

if ($_SERVER['REQUEST_METHOD']=='POST') {
  $subject_name = trim($_POST['subject_name']);
  if ($subject_name=='') {
    $error="Please enter a subject name.";
  } else {
    $stmt=$conn->prepare("INSERT INTO subjects (subject_name) VALUES (?)");
    $stmt->bind_param('s',$subject_name);
    if ($stmt->execute()) $success="Subject added successfully!";
    else $error="Error: ".$stmt->error;
  }
}

if (isset($_GET['delete'])) {
  $id=intval($_GET['delete']);
  $conn->query("DELETE FROM subjects WHERE subject_id=$id");
  $success="Subject deleted.";
}

$subjects=$conn->query("SELECT * FROM subjects ORDER BY subject_name ASC");
?>
<h3><i class="bi bi-book"></i> Manage Subjects</h3>

<?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>

<div class="card p-3 mb-3">
  <form method="post" class="d-flex gap-2">
    <input type="text" name="subject_name" placeholder="Enter subject name" class="form-control" required>
    <button class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add</button>
  </form>
</div>

<div class="card p-3">
  <table class="table table-bordered align-middle">
    <thead class="table-dark"><tr><th>#</th><th>Subject Name</th><th>Action</th></tr></thead>
    <tbody>
      <?php $i=1; while($r=$subjects->fetch_assoc()): ?>
      <tr>
        <td><?=$i++?></td>
        <td><?=$r['subject_name']?></td>
        <td><a href="?delete=<?=$r['subject_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this subject?')"><i class="bi bi-trash"></i></a></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
