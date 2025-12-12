<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$res = $conn->query('SELECT * FROM staff ORDER BY name ASC');
?>
<h3>Staff List</h3>
<a href="add_staff.php" class="btn btn-success mb-3">+ Register Staff</a>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>Photo</th>
            <th>IC</th>
            <th>Name</th>
            <th>Category</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php while($r = $res->fetch_assoc()): ?>
          <tr>
            <!-- Photo -->
            <td>
              <?php
                $picPath = 'uploads/' . htmlspecialchars($r['profile_pic']);
                if (!empty($r['profile_pic']) && file_exists($picPath)):
              ?>
                <img src="<?= $picPath ?>" width="50" class="rounded-circle">
              <?php else: ?>
                <img src="default-avatar.png" width="50" class="rounded-circle">
              <?php endif; ?>
            </td>

            <!-- IC (auto format 12 digit) -->
            <td>
              <?php
              $ic = $r['ic'];
              if (strlen($ic) == 12) {
                echo substr($ic, 0, 6) . '-' . substr($ic, 6, 2) . '-' . substr($ic, 8);
              } else {
                echo htmlspecialchars($ic);
              }
              ?>
            </td>

            <!-- Name -->
            <td><?= htmlspecialchars($r['name']) ?></td>

            <!-- Category -->
            <td><?= htmlspecialchars($r['category']) ?></td>

            <!-- Phone -->
            <td><?= htmlspecialchars($r['phone']) ?></td>

            <!-- Email -->
            <td><?= htmlspecialchars($r['email']) ?></td>

            <!-- Action -->
            <td>
              <a href="edit_staff.php?ic=<?= urlencode($r['ic']) ?>" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil"></i> Edit
              </a>
              <a href="delete_staff.php?ic=<?= urlencode($r['ic']) ?>" 
                 class="btn btn-sm btn-danger"
                 onclick="return confirm('Delete this staff?')">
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
