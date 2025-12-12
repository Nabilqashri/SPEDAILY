<?php
require 'auth.php';
require 'db.php';

// only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: enrollment_senior.php');
    exit;
}

$src_cas_id = intval($_POST['src_cas_id'] ?? 0);
$target_cas_id = intval($_POST['target_cas_id'] ?? 0);
$target_session_id = intval($_POST['target_session_id'] ?? 0);

if ($src_cas_id <= 0 || $target_cas_id <= 0) {
    $_SESSION['flash_error'] = "Invalid source or target class.";
    header('Location: enrollment_senior.php');
    exit;
}

// Begin transaction
$conn->begin_transaction();
try {
    // ambil semua pelajar yg currently enrolled in src
    $stmt = $conn->prepare("SELECT student_ic, enroll_id FROM enrollment WHERE class_id = ?");
    $stmt->bind_param("i",$src_cas_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $students = [];
    while ($r = $res->fetch_assoc()) $students[] = $r;

    // for each student: set left_at on old record and insert new enrollment if not exists for target
    $updLeft = $conn->prepare("UPDATE enrollment SET left_at = CURDATE() WHERE enroll_id = ?");
    $chkTarget = $conn->prepare("SELECT enroll_id FROM enrollment WHERE student_ic=? AND class_id=? LIMIT 1");
    $insNew = $conn->prepare("INSERT INTO enrollment (student_ic, class_id, enroll_at) VALUES (?, ?, CURDATE())");

    $promoted = 0;
    foreach ($students as $r) {
        $student_ic = $r['student_ic'];
        $old_enroll_id = intval($r['enroll_id']);
        // set left_at for old record (if not already set)
        $updLeft->bind_param("i", $old_enroll_id);
        $updLeft->execute();

        // check target exist for this student
        $chkTarget->bind_param("si", $student_ic, $target_cas_id);
        $chkTarget->execute();
        if ($chkTarget->get_result()->num_rows == 0) {
            $insNew->bind_param("si", $student_ic, $target_cas_id);
            $insNew->execute();
            $promoted++;
        }
    }

    $conn->commit();
    $_SESSION['flash_success'] = "Auto-promotion completed. {$promoted} students promoted.";
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['flash_error'] = "Error during auto-promotion: " . $e->getMessage();
}

header('Location: enrollment_senior.php');
exit;
