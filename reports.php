<?php 
include 'config/database.php';
include 'includes/header.php';

// Report A: Registered institutions with personal details
$reportA = $pdo->query("SELECT * FROM institutions ORDER BY name ASC")->fetchAll();

// Report B & C: Defaulters and Disconnections
$reportB = $pdo->query("
    SELECT i.name, i.contact_name, i.contact_phone, p.monthly_package_cost, p.due_date 
    FROM institutions i 
    JOIN payments p ON i.id = p.institution_id 
    WHERE p.payment_status = 'Overdue'
")->fetchAll();

// Report D: Infrastructure requirements
$reportD = $pdo->query("
    SELECT i.name, inf.pc_count, inf.lan_service_cost, inf.base_bandwidth_cost, inf.is_upgraded 
    FROM institutions i 
    JOIN infrastructure inf ON i.id = inf.institution_id
")->fetchAll();
?>

<h1>Tasks 3 & 5: System Reporting Terminal</h1>
<hr style="margin-bottom:20px;">

<div style="margin-bottom:20px;">
     <button onclick="window.print()" style="max-width:200px; background:#0f172a;">Print Official Ledger Reports</button>
</div>

<h3>Report (a): Registered Institutions & Contact Directory</h3>
<table>
    <thead>
        <tr>
            <th>Institution Name</th>
            <th>Category</th>
            <th>Contact Person</th>
            <th>Phone</th>
            <th>Email Address</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($reportA as $row): ?>
        <tr>
            <td><strong><?php echo $row['name']; ?></strong></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['contact_name']; ?></td>
            <td><?php echo $row['contact_phone']; ?></td>
            <td><?php echo $row['contact_email']; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3 style="margin-top:40px;">Report (b & c): Active Defaulters & Disconnection Threats</h3>
<table>
    <thead>
        <tr>
            <th>Institution Name</th>
            <th>Assigned Contact</th>
            <th>Phone</th>
            <th>Overdue Package Balance</th>
            <th>Disconnection Window Cut-off</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($reportB as $row): 
            $cutoff = date('10th-M-Y', strtotime($row['due_date'] . ' +1 month'));
        ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['contact_name']; ?></td>
            <td><?php echo $row['contact_phone']; ?></td>
            <td style="color:var(--danger); font-weight:bold;">KSh <?php echo number_format($row['monthly_package_cost'], 2); ?></td>
            <td><span class="badge overdue">Pending Disconnection if unpaid by <?php echo $cutoff; ?></span></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3 style="margin-top:40px;">Report (d): Infrastructural Requirements Inventory</h3>
<table>
    <thead>
        <tr>
            <th>Institution Name</th>
            <th>PCs Provisioned</th>
            <th>Local Area Network (LAN) Cost</th>
            <th>Configured Base Bandwidth Speed Budget</th>
            <th>Profile Allocation Type</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($reportD as $row): ?>
        <tr>
            <td><strong><?php echo $row['name']; ?></strong></td>
            <td><?php echo $row['pc_count']; ?> Units</td>
            <td>KSh <?php echo number_format($row['lan_service_cost'], 2); ?></td>
            <td>KSh <?php echo number_format($row['base_bandwidth_cost'], 2); ?></td>
            <td><?php echo ($row['is_upgraded'] == 1) ? "<span style='color:green; font-weight:bold;'>Upgraded Profile</span>" : "Standard Profile"; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</div></body></html>