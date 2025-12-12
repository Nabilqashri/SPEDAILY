<?php
require 'auth.php';
require 'db.php';

// -----------------------------
// PROCESSING (do this BEFORE any output)
// -----------------------------
$error = '';
$success = '';

// Tambah sesi baru
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_session'])) {
    $name  = trim($_POST['session_name'] ?? '');
    $start = trim($_POST['start_date'] ?? '');
    $end   = trim($_POST['end_date'] ?? '');

    if ($name === '' || $start === '' || $end === '') {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO academic_session (session_name, start_date, end_date, session_status) VALUES (?, ?, ?, 0)");
        $stmt->bind_param("sss", $name, $start, $end);
        if ($stmt->execute()) {
            $success = "✅ Academic session added successfully.";
            $stmt->close();
            header("Location: academic_session.php");
            exit;
        } else {
            $error = "Error: " . $stmt->error;
            $stmt->close();
        }
    }
}

// Tukar status sesi aktif
if (isset($_GET['activate'])) {
    $id = intval($_GET['activate']);
    $conn->begin_transaction();
    $ok1 = $conn->query("UPDATE academic_session SET session_status=0");
    $ok2 = $conn->query("UPDATE academic_session SET session_status=1 WHERE session_id=" . $conn->real_escape_string($id));
    if ($ok1 && $ok2) {
        $conn->commit();
    } else {
        $conn->rollback();
    }
    header("Location: academic_session.php");
    exit;
}

// Padam sesi
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $hasRelated = false;
    $relatedTables = [
        'students'        => 'Student records',
        'staff'           => 'Staff records',
        'parents'         => 'Parent records',
        'enrollment'      => 'Enrollment data',
        'weekly_reports'  => 'Weekly reports'
    ];

    foreach ($relatedTables as $tbl => $desc) {
        // Semak jika jadual wujud
        $exists = $conn->query("SHOW TABLES LIKE '$tbl'");
        if ($exists && $exists->num_rows > 0) {
            // Semak sama ada lajur session_id wujud dalam jadual tersebut
            $colCheck = $conn->query("SHOW COLUMNS FROM $tbl LIKE 'session_id'");
            if ($colCheck && $colCheck->num_rows > 0) {
                $check = $conn->prepare("SELECT COUNT(*) FROM $tbl WHERE session_id = ?");
                if ($check) {
                    $check->bind_param("i", $id);
                    $check->execute();
                    $check->bind_result($count);
                    $check->fetch();
                    $check->close();

                    if ($count > 0) {
                        $hasRelated = $desc;
                        break;
                    }
                }
            }
        }
    }

    if ($hasRelated) {
        $error = "⚠️ Cannot delete this session because it is linked to existing $hasRelated.";
    } else {
        $stmt = $conn->prepare("DELETE FROM academic_session WHERE session_id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $success = "🗑️ Session deleted successfully.";
        } else {
            $error = "Error deleting session: " . $stmt->error;
        }
        $stmt->close();
    }
}

// -----------------------------
// DISPLAY
// -----------------------------
include 'header.php';
include 'sidebar.php';

// Ambil semua sesi
$res = $conn->query("SELECT * FROM academic_session ORDER BY start_date DESC");
?>

<h3>Academic Sessions</h3>

<?php if($error): ?>
  <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
<?php endif; ?>

<?php if($success): ?>
  <div class="alert alert-success"><?=htmlspecialchars($success)?></div>
<?php endif; ?>

<div class="card p-3 mb-4">
  <form method="post">
    <h5>Add New Session</h5>
    <div class="row">
      <div class="col-md-4 mb-3">
        <label>Session Name</label>
        <input type="text" name="session_name" class="form-control" placeholder="e.g. 2025/2026" required>
      </div>
      <div class="col-md-3 mb-3">
        <label>Start Date</label>
        <input type="date" name="start_date" class="form-control" required>
      </div>
      <div class="col-md-3 mb-3">
        <label>End Date</label>
        <input type="date" name="end_date" class="form-control" required>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button name="add_session" class="btn btn-primary w-100">Add</button>
      </div>
    </div>
  </form>
</div>

<div class="card">
  <div class="card-body">
    <table class="table table-bordered align-middle">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Session Name</th>
          <th>Start</th>
          <th>End</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while($r=$res->fetch_assoc()): ?>
        <tr>
          <td><?=htmlspecialchars($r['session_id'])?></td>
          <td><?=htmlspecialchars($r['session_name'])?></td>
          <td><?=htmlspecialchars($r['start_date'])?></td>
          <td><?=htmlspecialchars($r['end_date'])?></td>
          <td>
            <?php if($r['session_status']==1): ?>
              <span class="badge bg-success">Active</span>
            <?php else: ?>
              <span class="badge bg-secondary">Inactive</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if($r['session_status']==0): ?>
              <a href="?activate=<?=$r['session_id']?>" class="btn btn-sm btn-success">Set Active</a>
            <?php endif; ?>
            <a href="?delete=<?=$r['session_id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this session?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
