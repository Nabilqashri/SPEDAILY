<?php require 'auth.php'; require 'db.php'; include 'header.php'; include 'sidebar.php';
if ($_SERVER['REQUEST_METHOD']=='POST') {
  $title = $_POST['title']; $content = $_POST['details']; $stmt=$conn->prepare('INSERT INTO reports (title,content) VALUES (?,?)'); $stmt->bind_param('ss',$title,$content); $stmt->execute(); header('Location: reports.php'); exit();
}
?>
<div class="card p-3"><form method="post"><div class="mb-3"><label>Title</label><input name="title" class="form-control" required></div><div class="mb-3"><label>Details</label><textarea name="details" class="form-control" rows="5"></textarea></div><button class="btn btn-success">Save</button> <a href="reports.php" class="btn btn-secondary">Back</a></form></div>
<?php include 'footer.php'; ?>
