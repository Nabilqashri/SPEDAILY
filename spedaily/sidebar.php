<?php
$current = basename($_SERVER['PHP_SELF']);
$staff_pages   = ['staff.php','add_staff.php','edit_staff.php','delete_staff.php','staff_detail.php'];
$student_pages = ['student.php','add_student.php','edit_student.php','delete_student.php','student_detail.php'];
$parent_pages  = ['parents.php','parents_list.php','add_parent.php','delete_parent.php'];
$class_pages   = ['classes.php','generate_classes.php'];
$session_pages = ['academic_session.php'];
$report_pages  = ['reports.php','add_report.php'];
$setting_pages = ['settings.php'];
?>

<aside class="bg-dark text-white p-3" 
  style="
    width:240px; 
    height:100vh; 
    position:fixed; 
    left:0; 
    top:0; 
    overflow-y:auto; 
    overflow-x:hidden; 
    scrollbar-width:thin; 
    scrollbar-color:#6c757d #212529;
  ">
  <h4 class="text-center">SPEDaily</h4>
  <hr class="border-light">

  <ul class="nav nav-pills flex-column mb-2">

    <!-- Dashboard -->
    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= $current=='dashboard.php' ? 'bg-primary' : '' ?>" href="dashboard.php">
        <i class="bi bi-house-door me-2"></i>Dashboard
      </a>
    </li>

    <hr class="border-secondary">

    <!-- Management Section -->
    <li class="nav-item mb-1">
      <span class="text-uppercase small text-secondary ms-2">Management</span>
    </li>

    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= in_array($current,$staff_pages) ? 'bg-primary' : '' ?>" href="staff.php">
        <i class="bi bi-person-badge me-2"></i>Staff
      </a>
    </li>
    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= in_array($current,$student_pages) ? 'bg-primary' : '' ?>" href="student.php">
        <i class="bi bi-people me-2"></i>Students
      </a>
    </li>
    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= in_array($current,$parent_pages) ? 'bg-primary' : '' ?>" href="parents_list.php">
        <i class="bi bi-people-fill me-2"></i>Parents
      </a>
    </li>

    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= $current=='classes_register.php' ? 'bg-primary' : '' ?>" href="classes_register.php">
        <i class="bi bi-journal-plus me-2"></i>Register Classes
      </a>
    </li>
    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= in_array($current,$class_pages) ? 'bg-primary' : '' ?>" href="classes.php">
        <i class="bi bi-journal-bookmark me-2"></i>Classes
      </a>
    </li>

    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= $current=='subjects.php' ? 'bg-primary' : '' ?>" href="subjects.php">
        <i class="bi bi-book me-2"></i>Subjects
      </a>
    </li>

    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= $current=='oku_categories.php' ? 'bg-primary' : '' ?>" href="oku_categories.php">
        <i class="bi bi-universal-access me-2"></i>OKU Categories
      </a>
    </li>

    <hr class="border-secondary">

    <!-- Enrollment Section -->
    <li class="nav-item mb-1">
      <span class="text-uppercase small text-secondary ms-2">Enrollment</span>
    </li>

    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= $current=='enrollment_new.php' ? 'bg-primary' : '' ?>" href="enrollment_new.php">
        <i class="bi bi-person-plus me-2"></i>New Student
      </a>
    </li>
    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= $current=='enrollment_senior.php' ? 'bg-primary' : '' ?>" href="enrollment_senior.php">
        <i class="bi bi-person-check me-2"></i>Senior Enrollment
      </a>
    </li>

    <hr class="border-secondary">

    <!-- Academic Section -->
    <li class="nav-item mb-1">
      <span class="text-uppercase small text-secondary ms-2">Academic</span>
    </li>

    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= in_array($current,$session_pages) ? 'bg-primary' : '' ?>" href="academic_session.php">
        <i class="bi bi-calendar me-2"></i>Academic Sessions
      </a>
    </li>

    <hr class="border-secondary">

    <!-- Reports & Settings -->
    <li class="nav-item mb-1">
      <span class="text-uppercase small text-secondary ms-2">System</span>
    </li>

    <li class="nav-item mb-1">
      <a class="nav-link text-white <?= in_array($current,$setting_pages) ? 'bg-primary' : '' ?>" href="settings.php">
        <i class="bi bi-gear me-2"></i>Settings
      </a>
    </li>
  </ul>

  <hr class="border-light">
  <div class="mt-3 mb-4">
    <a href="logout.php" class="btn btn-danger w-100">
      <i class="bi bi-box-arrow-right me-1"></i>Logout
    </a>
  </div>
</aside>

<div style="margin-left:260px; padding:24px;">
