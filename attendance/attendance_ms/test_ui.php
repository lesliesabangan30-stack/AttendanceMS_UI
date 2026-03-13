<?php
session_start();
$_SESSION['role'] = 'admin'; // change to 'teacher' to test

require_once __DIR__ . '/header.php';
require_once __DIR__ . '/sidebar.php';
?>

<div class="main-content">
    <div class="top-bar">
        <span>Attendance Monitoring System</span>
    </div>

    <div class="welcome-box">
        <h5>Welcome back, Admin!</h5>
        <p>View and manage attendance efficiently</p>
    </div>

    <div class="row stats-row">
        <div class="col-md-3">
            <div class="stat-card">
                <small>Students Registered Today</small>
                <h3>0</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <small>Present Today</small>
                <h3>0</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <small>Absent Today</small>
                <h3>0</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <small>Total Students</small>
                <h3>0</h3>
            </div>
        </div>
    </div>

    <div class="quick-actions">
        <p>Quick Actions</p>
        <button class="btn btn-purple">Register Student</button>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>