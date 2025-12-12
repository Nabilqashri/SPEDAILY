<?php
require 'auth.php';
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ic = preg_replace('/\D/', '', $_POST['ic']);
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    if (strlen($ic) !== 12) {
        echo "<script>alert('IC must be 12 digits only.'); window.history.back();</script>";
        exit;
    }
    $stmt = $conn->prepare("INSERT INTO parents (ic, name, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $ic, $name, $phone);
    $stmt->execute();
    header("Location: parent.php");
    exit;
}
include 'header.php';
include 'sidebar.php';
?>
<h3>Add Parent</h3>
<form method="post" onsubmit="return validateIC();">
  <div class="mb-3">
    <label>IC Number</label>
    <input type="text" name="ic" id="ic" maxlength="12" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Phone</label>
    <input type="text" name="phone" class="form-control" required>
  </div>
  <button class="btn btn-primary">Add Parent</button>
</form>
<script>
function validateIC() {
  var ic = document.getElementById('ic').value.trim();
  if (!/^\d{12}$/.test(ic)) {
    alert("IC must be 12 digits only.");
    return false;
  }
  return true;
}
</script>
<?php include 'footer.php'; ?>
