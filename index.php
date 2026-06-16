<?php 
include 'config/database.php';
include 'includes/header.php';

// Quick stats queries
$inst_count = $pdo->query("SELECT COUNT(*) FROM institutions")->fetchColumn();
$defaulters = $pdo->query("SELECT COUNT(*) FROM payments WHERE payment_status = 'Overdue'")->fetchColumn();
?>

<div class="header-wrapper">
    <h1>Azani Management Command Dashboard</h1>
    <div>Current System Date: <strong><?php echo date('Y-m-d'); ?></strong></div>
</div>

<div class="grid-cards">
    <div class="card">
        <h3>Registered Clients</h3>
        <p><?php echo $inst_count; ?> Institutions</p>
    </div>
    <div class="card danger">
        <h3>Active Defaulters</h3>
        <p><?php echo $defaulters; ?></p>
    </div>
    <div class="card success">
        <h3>System Re-connection Fee</h3>
        <p>KSh 1,000</p>
    </div>
</div>

<h3>Recent Activity Logs</h3>
<p>Use the navigation panel on the left to handle client registrations, capture structural accounting details, or generate real-time performance reports.</p>

</div></body></html>