<?php
require 'auth.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM parents WHERE parent_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$parent = $stmt->get_result()->fetch_assoc();
if (!$parent) {
    header("Location: parents_list.php");
    exit;
}

$error = ''; 
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $parent_ic   = preg_replace('/[^0-9]/', '', $_POST['parent_ic']); // buang dash
    $parent_name = trim($_POST['parent_name']);
    $phone       = trim($_POST['phone']);
    $email       = trim($_POST['email']);

    // ✅ Semak IC cukup 12 digit
    if (strlen($parent_ic) != 12) {
        echo "<script>alert('IC must be 12 digits only (without dash).'); window.history.back();</script>";
        exit;
    }

    if ($parent_ic == '' || $parent_name == '') {
        $error = "Please fill in all required fields.";
    } else {
        $check1 = $conn->prepare("SELECT parent_id FROM parents WHERE parent_ic=? AND parent_id<>?");
        $check1->bind_param("si", $parent_ic, $id);
        $check1->execute();
        $existsParent = $check1->get_result()->num_rows > 0;

        $check2 = $conn->prepare("SELECT ic FROM students WHERE ic=?");
        $check2->bind_param("s", $parent_ic);
        $check2->execute();
        $existsStudent = $check2->get_result()->num_rows > 0;

        if ($existsParent) {
            $error = "Parent IC already exists. Please use another IC.";
        } elseif ($existsStudent) {
            $error = "Parent IC cannot be the same as a Student IC.";
        } else {
            $upd = $conn->prepare("UPDATE parents SET parent_ic=?, parent_name=?, phone=?, email=? WHERE parent_id=?");
            $upd->bind_param("ssssi", $parent_ic, $parent_name, $phone, $email, $id);
            if ($upd->execute()) {
                $success = "Parent updated successfully.";
                $stmt = $conn->prepare("SELECT * FROM parents WHERE parent_id=?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $parent = $stmt->get_result()->fetch_assoc();
            } else {
                $error = "Error: " . $upd->error;
            }
        }
    }
}
?>
<h3>Edit Parent</h3>
<div class="card p-3" style="max-width:600px;">
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3">
    <label>Student IC</label>
    <input type="text" class="form-control" value="<?= htmlspecialchars($parent['student_ic']) ?>" readonly>
  </div>
  <div class="mb-3">
    <label>Parent IC (12 digits without dash)</label>
    <input type="text" name="parent_ic" class="form-control" value="<?= htmlspecialchars($parent['parent_ic']) ?>" maxlength="12" pattern="\d{12}" required>
  </div>
  <div class="mb-3">
    <label>Parent Name</label>
    <input type="text" name="parent_name" class="form-control" value="<?= htmlspecialchars($parent['parent_name']) ?>" required>
  </div>
  <div class="mb-3">
    <label>Phone</label>
    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($parent['phone']) ?>">
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($parent['email']) ?>">
  </div>
  <button class="btn btn-primary">Update</button>
  <a href="parents_list.php" class="btn btn-secondary">Back</a>
</form>
</div>
<?php include 'footer.php'; ?>
