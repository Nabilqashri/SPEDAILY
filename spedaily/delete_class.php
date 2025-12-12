<?php
require 'auth.php';
require 'db.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    // check dulu class ada ke tak
    $stmt = $conn->prepare("SELECT * FROM classes_academic_session WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if ($res) {
        // delete
        $del = $conn->prepare("DELETE FROM classes_academic_session WHERE id=?");
        $del->bind_param("i",$id);
        if ($del->execute()) {
            header("Location: classes.php?msg=Class+deleted+successfully");
            exit;
        } else {
            echo "Error deleting: ".$del->error;
        }
    } else {
        header("Location: classes.php?err=Class+not+found");
        exit;
    }
} else {
    header("Location: classes.php?err=Invalid+request");
    exit;
}
?>
