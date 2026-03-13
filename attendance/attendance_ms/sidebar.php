<?php
$role = $_SESSION['role'] ?? 'admin';
?>

<div class="sidebar">
    <h4 class="logo">Attendance MS</h4>

    <a class="nav-link active" href="#">Admin Dashboard</a>

    <?php if ($role === 'admin'): ?>
        <a class="nav-link" href="#">Manage Students</a>
        <a class="nav-link" href="#">Manage Teacher</a>
    <?php endif; ?>

    <a class="nav-link" href="#">Attendance</a>
    <a class="nav-link" href="#">Reports</a>
    <a class="nav-link" href="#">Settings</a>

    <a class="nav-link logout mt-auto" href="#">Log out</a>
</div>