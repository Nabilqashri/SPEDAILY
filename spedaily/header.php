<?php

$name = isset($_SESSION['name']) ? $_SESSION['name'] : 'User';
$role = isset($_SESSION['category']) ? ucfirst($_SESSION['category']) : 'Role';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SPEDaily</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background:#f8f9fa; }
.topbar { background:#343a40; color:#fff; padding:10px 20px; display:flex; justify-content:space-between; align-items:center; }
</style>
</head>
<body>
<div class="topbar">
  <div><strong>SPEDaily System</strong></div>
  <div>
     <h5>Welcome, <strong><?=htmlspecialchars($name)?></strong> (<?=htmlspecialchars($role)?>)</h5>

  </div>
</div>
