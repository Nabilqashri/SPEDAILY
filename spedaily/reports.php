<?php require 'auth.php'; require 'db.php'; include 'header.php'; include 'sidebar.php';
$res = $conn->query('SELECT * FROM reports ORDER BY created_at DESC');
?>
<h3>Reports</h3>
<div class="card"><div class="card-body">
  <?php while($r=$res->fetch_assoc()): ?>
    <div class="mb-3"><h5><?=htmlspecialchars($r['title'])?></h5><small class="text-muted"><?=$r['created_at']?></small><p><?=nl2br(htmlspecialchars($r['content']))?></p></div>
  <?php endwhile; ?>
</div></div>
<?php include 'footer.php'; ?>
