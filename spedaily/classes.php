<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

// Dapatkan sesi aktif
$activeSession = $conn->query("SELECT session_name, session_id FROM academic_session WHERE session_status = 1 LIMIT 1")->fetch_assoc();
$activeName = $activeSession ? $activeSession['session_name'] : 'No Active Session';

// Ambil semua sesi & kelas untuk dropdown
$sessions = $conn->query("SELECT * FROM academic_session ORDER BY session_id DESC");
$classes  = $conn->query("SELECT * FROM classes ORDER BY class_name ASC");

// Ambil filter dari GET
$selected_session = $_GET['session_id'] ?? ($activeSession['session_id'] ?? '');
$selected_class   = $_GET['class_id'] ?? '';

// Query asas (kelas + sesi)
$query = "
  SELECT cas.id AS class_session_id, c.class_name, cas.form_number, a.session_name
  FROM classes_academic_session cas
  JOIN classes c ON cas.class_id = c.class_id
  JOIN academic_session a ON cas.session_id = a.session_id
  WHERE 1
";

// Tambah syarat jika ada filter
if (!empty($selected_session)) {
    $query .= " AND cas.session_id = " . intval($selected_session);
}
if (!empty($selected_class)) {
    $query .= " AND cas.class_id = " . intval($selected_class);
}

$query .= " ORDER BY a.session_name DESC, c.class_name ASC";
$result = $conn->query($query);
?>

<h3 class="mb-4"><i class="bi bi-journal-bookmark"></i> Classes Management</h3>

<div class="alert alert-info">
  🟢 <strong>Current Active Session:</strong> <?=htmlspecialchars($activeName)?>
</div>

<div class="card shadow-sm p-4 mb-4">
  <form method="get" class="row g-3 align-items-end">
    <div class="col-md-4">
      <label class="form-label">Filter by Session</label>
      <select name="session_id" class="form-select">
        <option value="">-- All Sessions --</option>
        <?php while($s = $sessions->fetch_assoc()): ?>
          <option value="<?=$s['session_id']?>" <?=($selected_session==$s['session_id'])?'selected':''?>>
            <?=$s['session_name']?> <?=$s['session_status']==1?'(Active)':''?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Filter by Class</label>
      <select name="class_id" class="form-select">
        <option value="">-- All Classes --</option>
        <?php 
        $classesRes = $conn->query("SELECT * FROM classes ORDER BY class_name ASC");
        while($c = $classesRes->fetch_assoc()): ?>
          <option value="<?=$c['class_id']?>" <?=($selected_class==$c['class_id'])?'selected':''?>>
            <?=$c['class_name']?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="col-md-2">
      <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Filter</button>
    </div>
    <div class="col-md-2 text-end">
      <a href="generate_classes.php" class="btn btn-success w-100">
        <i class="bi bi-plus-circle"></i> Generate Classes
      </a>
    </div>
  </form>
</div>

<div class="card shadow-sm p-3">
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center">
      <thead class="table-dark">
        <tr>
          <th style="width:5%">No</th>
          <th style="width:35%">Class</th>
          <th style="width:30%">Session</th>
          <th style="width:20%">Homeroom Teacher</th>
          <th style="width:10%">Action</th>
        </tr>
      </thead>
      <tbody>
      <?php 
      $no = 1;
      if ($result->num_rows > 0): 
        while($row = $result->fetch_assoc()):
          // Dapatkan homeroom semasa
          $hr = $conn->query("
            SELECT h.teacher_ic, s.name 
            FROM class_homeroom_history h 
            JOIN staff s ON h.teacher_ic = s.ic 
            WHERE h.class_session_id = {$row['class_session_id']} 
            AND h.status = 'active' 
            LIMIT 1
          ")->fetch_assoc();
      ?>
          <tr>
            <td><?=$no++?></td>
            <td><strong><?=$row['form_number']?> <?=$row['class_name']?></strong></td>
            <td><?=$row['session_name']?></td>
            <td>
              <?php if($hr): ?>
                <?=$hr['name']?> <br><small class="text-muted">(<?=$hr['teacher_ic']?>)</small>
              <?php else: ?>
                <span class="text-muted">No homeroom set</span>
              <?php endif; ?>
            </td>
            <td>
              <a href="set_homeroom.php?id=<?=$row['class_session_id']?>" class="btn btn-sm btn-warning">
                <i class="bi bi-person-check"></i> Set / Change
              </a>
            </td>
          </tr>
      <?php endwhile; else: ?>
          <tr><td colspan="5" class="text-muted">No classes found for selected filters.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
