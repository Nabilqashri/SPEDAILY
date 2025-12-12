<?php
require 'auth.php';
require 'db.php';

if (empty($_GET['id'])) {
    die('<div class="alert alert-danger">Invalid parent ID.</div>');
}

$id = intval($_GET['id']);

// Semak jika parent wujud
$check = $conn->prepare("SELECT parent_id FROM parents WHERE parent_id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();
$check->close();

if ($result->num_rows === 0) {
    die('<div class="alert alert-danger">Parent record not found.</div>');
}

// Jika wujud → teruskan delete
$delete = $conn->prepare("DELETE FROM parents WHERE parent_id = ?");
$delete->bind_param("i", $id);

if ($delete->execute()) {
    // Papar alert & redirect balik
    echo "<script>
            alert('Parent record has been deleted successfully.');
            window.location.href='parents_list.php';
          </script>";
} else {
    echo "<div class='alert alert-danger'>Error deleting record: " . $conn->error . "</div>";
}

$delete->close();
$conn->close();
?>
