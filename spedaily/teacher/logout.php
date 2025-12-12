<?php
session_start();

// Padam semua data dalam sesi
$_SESSION = [];

// Padam cookie sesi jika wujud
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Musnahkan sesi sepenuhnya
session_destroy();

// Arahkan semula ke login utama (pastikan path betul walau dari subfolder)
header("Location: ../login.php");
exit();
