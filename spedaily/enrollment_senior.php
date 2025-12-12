<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$sessions = $conn->query("SELECT * FROM academic_session ORDER BY session_id DESC");

$src_session_id = intval($_GET['src_session_id'] ?? 0);
$src_class_id   = intval($_GET['src_class_id'] ?? 0);
$target_session_id = intval($_GET['target_session_id'] ?? 0);
?>
<h3 class="mb-3"><i class="bi bi-arrow-up-square"></i> Senior Enrollment / Promotion</h3>

<div class="card p-4">
  <form method="get" class="row g-3 align-items-end">
    <div class="col-auto">
      <label>From Session</label>
      <select name="src_session_id" class="form-select" onchange="this.form.submit()">
        <option value="">-- Select Source Session --</option>
        <?php while($s=$sessions->fetch_assoc()): ?>
          <option value="<?=$s['session_id']?>" <?= $src_session_id==$s['session_id'] ? 'selected' : '' ?>>
            <?=htmlspecialchars($s['session_name'])?> <?=$s['session_status']==1?'(Active)':''?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <?php if ($src_session_id): 
      $classes = $conn->query("
        SELECT cas.id, c.class_name 
        FROM classes_academic_session cas
        JOIN classes c ON cas.class_id=c.class_id
        WHERE cas.session_id = $src_session_id
        ORDER BY c.class_name
      ");
    ?>
    <div class="col-auto">
      <label>From Class</label>
      <select name="src_class_id" class="form-select" onchange="this.form.submit()">
        <option value="">-- Select Class --</option>
        <?php while($c=$classes->fetch_assoc()): ?>
          <option value="<?=$c['id']?>" <?= $src_class_id==$c['id'] ? 'selected' : '' ?>>
            <?=htmlspecialchars($c['class_name'])?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <?php endif; ?>

    <div class="col-auto">
      <label>To Session (Target)</label>
      <select name="target_session_id" class="form-select" onchange="this.form.submit()">
        <option value="">-- Select Target Session --</option>
        <?php
        $s2 = $conn->query("SELECT * FROM academic_session ORDER BY session_id DESC");
        while($t=$s2->fetch_assoc()):
        ?>
          <option value="<?=$t['session_id']?>" <?= $target_session_id==$t['session_id'] ? 'selected' : '' ?>>
            <?=htmlspecialchars($t['session_name'])?> <?=$t['session_status']==1?'(Active)':''?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
  </form>

  <?php if ($src_session_id && $src_class_id && $target_session_id):
    $cas = $conn->prepare("
      SELECT cas.id, cas.class_id, c.class_name 
      FROM classes_academic_session cas 
      JOIN classes c ON cas.class_id=c.class_id 
      WHERE cas.id=? LIMIT 1
    ");
    $cas->bind_param('i', $src_class_id);
    $cas->execute();
    $casr = $cas->get_result()->fetch_assoc();

    if ($casr):
      $src_class_name = $casr['class_name'];
      $parts = preg_split('/\s+/', $src_class_name, 2);
      $first = $parts[0] ?? '';
      $rest  = $parts[1] ?? '';
      $promoted_name = is_numeric($first) ? (intval($first)+1).($rest?' '.$rest:'') : $src_class_name;

      $stmt = $conn->prepare("
        SELECT cas.id, c.class_name 
        FROM classes_academic_session cas 
        JOIN classes c ON cas.class_id=c.class_id 
        WHERE cas.session_id=? AND c.class_name=? LIMIT 1
      ");
      $stmt->bind_param('is', $target_session_id, $promoted_name);
      $stmt->execute();
      $target_row = $stmt->get_result()->fetch_assoc();
  ?>
  <hr>
  <h5>Source: <?=htmlspecialchars($src_class_name)?></h5>
  <h5>Promotion target: <b><?=htmlspecialchars($promoted_name)?></b></h5>

  <?php if ($target_row): ?>
    <div class="alert alert-success">
      Target class found: <strong><?=htmlspecialchars($target_row['class_name'])?></strong>
    </div>
    <form method="post" action="enrollment_auto.php" onsubmit="return confirm('Auto-promote all students?');">
      <input type="hidden" name="src_cas_id" value="<?=$src_class_id?>">
      <input type="hidden" name="target_cas_id" value="<?=$target_row['id']?>">
      <input type="hidden" name="target_session_id" value="<?=$target_session_id?>">
      <button class="btn btn-primary">Auto Promote Students</button>
    </form>

  <?php else: ?>
    <div class="alert alert-warning">
      No target class named <strong><?=htmlspecialchars($promoted_name)?></strong> found. Please generate classes first.
    </div>
    <a href="generate_classes.php" class="btn btn-secondary">Generate / Create Classes</a>
  <?php endif; ?>

  <?php
    endif; // end casr
  endif;
  ?>
</div>

<?php include 'footer.php'; ?>
