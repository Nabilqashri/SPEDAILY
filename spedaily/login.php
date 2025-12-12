<?php 
require 'db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ic = trim($_POST['ic']);
    $password = trim($_POST['password']);

    // Normalize IC: remove any dash (-) characters
    $ic = str_replace('-', '', $ic);

    // Check in staff (admin/teacher)
    $stmt = $conn->prepare("SELECT * FROM staff");
    $stmt->execute();
    $res = $stmt->get_result();

    $staff_found = false;

    while ($staff = $res->fetch_assoc()) {
        // Remove dash from IC in database before compare
        $db_ic = str_replace('-', '', $staff['ic']);

        if ($ic === $db_ic) {
            $staff_found = true;
            
            // ✅ Plain text check only (no password_verify)
            if ($password === $staff['password']) {
                $_SESSION['ic'] = $staff['ic'];
                $_SESSION['name'] = $staff['name'];
                $_SESSION['category'] = strtolower($staff['category']);

                if ($_SESSION['category'] === 'admin') {
                    header("Location: dashboard.php");
                    exit;
                } elseif ($_SESSION['category'] === 'teacher') {
                    header("Location: teacher/teacher_dashboard.php");
                    exit;
                }
            } else {
                $error = "Incorrect password.";
            }
            break;
        }
    }

    if (!$staff_found) {
        // Check in parent table
        $pstmt = $conn->prepare("SELECT * FROM parents");
        $pstmt->execute();
        $pres = $pstmt->get_result();

        $parent_found = false;

        while ($parent = $pres->fetch_assoc()) {
            $db_parent_ic = str_replace('-', '', $parent['parent_ic']);

            if ($ic === $db_parent_ic) {
                $parent_found = true;

                // ✅ Parent plain text password check
                if ($password === $parent['password']) {
                    $_SESSION['ic'] = $parent['parent_ic'];
                    $_SESSION['name'] = $parent['parent_name'];
                    $_SESSION['category'] = 'parent';
                    header("Location: parent/parent_dashboard.php");
                    exit;
                } else {
                    $error = "Incorrect password.";
                }
                break;
            }
        }

        if (!$parent_found && !$error) {
            $error = "User not found.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SPEDaily - Inclusive Learning Platform</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: white;
      color: #333;
      margin: 0;
      padding: 0;
    }

    /* Navbar */
    .navbar {
      background: #fff;
      padding: 15px 40px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 700;
      color: #33344a;
      text-decoration: none;
    }

    .navbar-brand img {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      object-fit: cover;
    }

    .nav-link {
      color: #6f42c1;
      font-weight: 600;
      text-decoration: none;
    }

    .nav-link:hover {
      text-decoration: underline;
    }

    /* Hero Section */
    .hero {
      text-align: center;
      padding: 80px 20px 40px;
      color: #33344a;
    }

    .hero h1 {
      font-size: 2.8rem;
      font-weight: 700;
      margin-bottom: 15px;
    }

    .hero p {
      font-size: 1.1rem;
      color: #33344a;
      max-width: 700px;
      margin: 0 auto;
    }

    /* Connection Section */
    .connection {
      text-align: center;
      padding: 60px 20px;
      background-color: #f9fafc;
    }

    .connection h3 {
      color: #33344a;
      font-weight: 700;
      margin-top: 40px;
    }

    /* Image Grid */
    .image-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 25px;
      justify-items: center;
      margin-top: 40px;
      padding: 0 40px;
    }

    .image-grid img {
      width: 100%;
      max-width: 250px;
      height: 170px;
      border-radius: 25px;
      object-fit: cover;
      box-shadow: 0 5px 15px rgba(0,0,0,0.15);
      transition: transform 0.3s ease;
    }

    .image-grid img:hover {
      transform: scale(1.05);
    }

    /* Rotate effect */
    .image-grid img:nth-child(1) { transform: rotate(-6deg); }
    .image-grid img:nth-child(2) { transform: rotate(3deg); }
    .image-grid img:nth-child(3) { transform: rotate(-3deg); }
    .image-grid img:nth-child(4) { transform: rotate(4deg); }
    .image-grid img:nth-child(5) { transform: rotate(-2deg); }
    .image-grid img:nth-child(6) { transform: rotate(6deg); }
    .image-grid img:nth-child(7) { transform: rotate(-3deg); }
    .image-grid img:nth-child(8) { transform: rotate(3deg); }
    .image-grid img:nth-child(9) { transform: rotate(2deg); }
    .image-grid img:nth-child(10) { transform: rotate(-4deg); }
    .image-grid img:nth-child(11) { transform: rotate(4deg); }
    .image-grid img:nth-child(12) { transform: rotate(-4deg); }
    .image-grid img:hover {
      transform: scale(1.05) rotate(0deg);
    }

    /* Function Section */
    .functions {
      background-color: #fff;
      padding: 60px 0;
    }

    .function-box {
      background: linear-gradient(135deg, #f8f5ff, #eceaff);
      border-radius: 20px;
      padding: 40px 30px;
      margin-bottom: 50px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
    }

    .function-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }

    .function-text h4 {
      font-weight: 700;
      color: #33344a;
      margin-bottom: 15px;
    }

    .function-text p {
      font-size: 1rem;
      color: #444;
      margin-bottom: 10px;
    }

    .function-text ul {
      text-align: left;
      list-style-type: '✔ ';
      padding-left: 20px;
      color: #555;
      line-height: 1.8;
    }

    .highlight {
      background: #efecff;
      padding: 10px 15px;
      border-radius: 8px;
      display: inline-block;
      margin-top: 10px;
      font-weight: 500;
      color: #33344a;
    }

    .function-image img {
      width: 40%;
      max-width: 320px;
      border-radius: 20px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .function-image img:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    /* Login Card */
    .card {
      width: 400px;
      margin: 60px auto;
      border-radius: 15px;
      padding: 35px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      background-color: #fff;
      transition: all 0.3s ease-in-out;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.25);
    }

    .btn-primary {
      background-color: #56309b;
      border: none;
      border-radius: 10px;
      padding: 12px;
      font-weight: 600;
    }

    .btn-primary:hover {
      background-color: #33344a;
    }

    .footer {
      text-align: center;
      color: #888;
      margin-top: 60px;
      font-size: 0.9rem;
      padding-bottom: 40px;
    }

    @media (max-width: 768px) {
      .function-box {
        flex-direction: column !important;
        text-align: center;
      }
      .function-image img {
        width: 80%;
      }
      .card {
        width: 90%;
      }
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar">
    <a class="navbar-brand" href="#">
      <img src="spedailylogo.jpg" alt="SPEDaily Logo">
      SPEDaily
    </a>
    <a class="nav-link" href="#login">Login</a>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Empowering Special Needs Education</h1>
    <p>SPEDaily helps teachers, parents, and administrators support students with special needs through inclusive tracking and seamless communication.</p>
  </section>

  <!-- Connection Section -->
  <section class="connection">
    <div class="image-grid">
      <img src="gambar oku1.jpg">
      <img src="gambar oku2.jpg">
      <img src="gambar oku3.jpg">
      <img src="gambar oku4.jpg">
      <img src="gambar oku5.jpeg">
      <img src="gambar oku6.jpg">
      <img src="gambar oku7.jpg">
      <img src="gambar oku8.jpg">
      <img src="gambar oku9.jpg">
      <img src="gambar oku10.jpg">
      <img src="gambar oku11.jpg">
      <img src="gambar oku12.jpg">
    </div>
    <h3>Keeping teachers, <strong>parents</strong>, and students connected.</h3>
  </section>

  <!-- Function Section -->
  <section class="functions">
    <div class="container">

      <!-- Function 1 -->
      <div class="function-box d-flex flex-wrap align-items-center mb-5">
        <div class="function-image col-md-6 text-center">
          <img src="project-management.png" alt="Data Management">
        </div>
        <div class="function-text col-md-6">
          <h4>🧩 Student, Teacher & Parent Data Management</h4>
          <p>➡️ The main function of this system is to manage information related to the Special Education (SPE) community.</p>
          <ul>
            <li>Admins can add, update, or delete details of teachers, students, and parents.</li>
            <li>Includes profile picture uploads and user categorization (teacher/admin/parent).</li>
            <li>All data stored in a centralized database for easy access.</li>
          </ul>
          <p class="highlight">💡 <strong>Meaning:</strong> SPEDaily acts as a “one-stop system” for all users.</p>
        </div>
      </div>

      <!-- Function 2 -->
      <div class="function-box d-flex flex-wrap align-items-center mb-5 flex-md-row-reverse">
        <div class="function-image col-md-6 text-center">
          <img src="analisys.png" alt="Performance Analytics">
        </div>
        <div class="function-text col-md-6">
          <h4>📊 Academic Monitoring & Performance Analytics</h4>
          <p>➡️ This function focuses on dashboards and statistical reports for administrators.</p>
          <ul>
            <li>Visual graphs showing student progress by session, class, and category.</li>
            <li>Provides total counts of students, teachers, parents, and academic sessions.</li>
            <li>Uses Chart.js to make analytics interactive and engaging.</li>
          </ul>
          <p class="highlight">💡 <strong>Purpose:</strong> Helps administrators make informed, data-driven decisions.</p>
        </div>
      </div>

      <!-- Function 3 -->
      <div class="function-box d-flex flex-wrap align-items-center mb-5">
        <div class="function-image col-md-6 text-center">
          <img src="family.png" alt="Parent Monitoring">
        </div>
        <div class="function-text col-md-6">
          <h4>👨‍👩‍👧‍👦 Parental Access & Student Performance Monitoring</h4>
          <p>➡️ This feature empowers <strong>parents</strong> to actively monitor their children’s academic performance and classroom progress.</p>
          <ul>
            <li><strong>Parents</strong> can easily view their child’s academic reports and updates.</li>
            <li>Teachers can record and update each student's achievements.</li>
            <li>Admins manage user access and oversee the entire platform.</li>
          </ul>
          <p class="highlight">💡 <strong>Meaning:</strong> Ensures all parties — especially <strong>parents</strong> — stay informed and connected for inclusive learning.</p>
        </div>
      </div>

    </div>
  </section>

  <!-- Login Card -->
  <div id="login" class="card">
    <h4 class="text-center mb-3">Login to SPEDaily</h4>

    <?php if (isset($error) && $error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-2">
        <input type="text" name="ic" class="form-control" placeholder="Enter your IC Number" required>
      </div>
      <div class="mb-2">
        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
      </div><br>
      <button class="btn btn-primary w-100">Login</button>
    </form>
  </div>

  <div class="footer">
    © 2025 <strong>SPEDaily</strong> — Empowering Inclusive Learning for Everyone.
  </div>

</body>
</html>
