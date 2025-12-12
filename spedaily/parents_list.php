<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$res = $conn->query("
  SELECT p.parent_id, p.parent_ic, p.parent_name, p.phone, p.email, 
         s.name AS student_name, s.ic AS student_ic
  FROM parents p
  LEFT JOIN students s ON p.student_ic = s.ic
  ORDER BY p.created_at DESC
");
?>

<h3>Parents List</h3>
<a href="parents.php" class="btn btn-success mb-3">+ Register Parent</a>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Parent IC</th>
            <th>Parent Name</th>
            <th>Student Name</th>
            <th>Student IC</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php 
        $i = 1;
        while($r = $res->fetch_assoc()):
          
          // Format Parent IC
          $parent_ic = $r['parent_ic'];
          if (strlen($parent_ic) == 12) {
            $parent_ic = substr($parent_ic, 0, 6) . '-' . substr($parent_ic, 6, 2) . '-' . substr($parent_ic, 8);
          }

          // Format Student IC
          $student_ic = $r['student_ic'];
          if (strlen($student_ic) == 12) {
            $student_ic = substr($student_ic, 0, 6) . '-' . substr($student_ic, 6, 2) . '-' . substr($student_ic, 8);
          }
        ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($parent_ic) ?></td>
            <td><?= htmlspecialchars($r['parent_name']) ?></td>
            <td><?= htmlspecialchars($r['student_name']) ?></td>
            <td><?= htmlspecialchars($student_ic) ?></td>
            <td><?= htmlspecialchars($r['phone']) ?></td>
            <td><?= htmlspecialchars($r['email']) ?></td>
            <td>
              <a href="edit_parent.php?id=<?= urlencode($r['parent_id']) ?>" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil"></i> Edit
              </a>
              <a href="delete_parent.php?id=<?= urlencode($r['parent_id']) ?>" 
                 class="btn btn-sm btn-danger"
                 onclick="return confirm('Are you sure you want to delete this parent?');">
                <i class="bi bi-trash"></i> Delete
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
