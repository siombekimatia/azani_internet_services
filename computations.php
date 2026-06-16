<?php 
include 'config/database.php';
include 'includes/header.php';

// Update internal infrastructure if assorted fields are posted
if (isset($_POST['update_infra'])) {
    $id = $_POST['infra_id'];
    $pcs = $_POST['pc_count'];
    $pc_cost = $_POST['pc_cost_per_unit'];
    $lan = $_POST['lan_service_cost'];
    $other = $_POST['other_installation_costs'];
    
    $stmt = $pdo->prepare("UPDATE infrastructure SET pc_count=?, pc_cost_per_unit=?, lan_service_cost=?, other_installation_costs=? WHERE id=?");
    $stmt->execute([$pcs, $pc_cost, $lan, $other, $id]);
}

// Fetch master dynamic computation table
$query = "
    SELECT 
        i.id AS inst_id,
        i.name,
        i.category,
        inf.id AS infra_id,
        inf.pc_count,
        inf.pc_cost_per_unit,
        inf.lan_service_cost,
        inf.other_installation_costs,
        inf.base_bandwidth_cost,
        inf.is_upgraded,
        p.payment_status,
        p.due_date
    FROM institutions i
    JOIN infrastructure inf ON i.id = inf.institution_id
    LEFT JOIN payments p ON i.id = p.institution_id
";
$data = $pdo->query($query)->fetchAll();
?>

<h1>Task 4: Computational Logic Terminal</h1>
<hr style="margin-bottom:20px;">

<h3>Algorithmic Computations Matrix</h3>
<table>
    <thead>
        <tr>
            <th>Institution</th>
            <th>(a) Total Installation Cost</th>
            <th>(b) Assorted Cost (PCs + LAN)</th>
            <th>(c) Upgraded Monthly Charge</th>
            <th>(d) Fine + Reconnection Surcharges</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $category_summary = [];
        foreach($data as $row): 
            // a) Installation Cost = (PCs * Cost) + LAN + Other
            $assorted_pc_lan = ($row['pc_count'] * $row['pc_cost_per_unit']) + $row['lan_service_cost'];
            $total_install = $assorted_pc_lan + $row['other_installation_costs'];

            // c) Monthly bandwidth with 10% discount if upgraded
            $monthly_charge = $row['base_bandwidth_cost'];
            if ($row['is_upgraded'] == 1) {
                $monthly_charge = $monthly_charge * 0.90; // 10% discount
            }

            // d) Penalties & Fines calculation logic
            $overdue_fine = 0.00;
            $reconnection_fee = 0.00;
            
            if ($row['payment_status'] == 'Overdue') {
                $overdue_fine = $monthly_charge * 0.15; // 15% surcharge
                
                // Assume if the current date has bypassed the 10th day of the subsequent month, disconnection fee hits
                $cutoff_date = date('Y-m-10', strtotime($row['due_date'] . ' +1 month'));
                if (date('Y-m-d') > $cutoff_date) {
                    $reconnection_fee = 1000.00;
                }
            }
            $total_fines_surcharges = $overdue_fine + $reconnection_fee;

            // Grouping calculations for category visualization
            $cat = $row['category'];
            if (!isset($category_summary[$cat])) {
                $category_summary[$cat] = ['monthly' => 0, 'fines' => 0];
            }
            $category_summary[$cat]['monthly'] += $monthly_charge;
            $category_summary[$cat]['fines'] += $total_fines_surcharges;
        ?>
        <tr>
            <td><strong><?php echo $row['name']; ?></strong><br><small>Cat: <?php echo $row['category']; ?></small></td>
            <td>KSh <?php echo number_format($total_install, 2); ?></td>
            <td>KSh <?php echo number_format($assorted_pc_lan, 2); ?></td>
            <td>
                KSh <?php echo number_format($monthly_charge, 2); ?>
                <?php echo ($row['is_upgraded'] == 1) ? '<br><span style="color:green;font-size:11px;">(10% Discount Applied)</span>' : ''; ?>
            </td>
            <td>
                KSh <?php echo number_format($total_fines_surcharges, 2); ?>
                <?php if($overdue_fine > 0) echo "<br><span style='color:red;font-size:11px;'>Fine: KSh ".number_format($overdue_fine,2)."</span>"; ?>
                <?php if($reconnection_fee > 0) echo "<br><span style='color:darkred;font-size:11px;'>Disconnection Active (+KSh 1000)</span>"; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3 style="margin-top:40px;">(d) Aggregated Metrics by Institution Category</h3>
<table>
    <thead>
        <tr>
            <th>Category</th>
            <th>Combined Base Monthly Charges</th>
            <th>Combined Penalties & Reconnection Fees</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($category_summary as $catName => $totals): ?>
        <tr>
            <td><strong><?php echo $catName; ?></strong></td>
            <td>KSh <?php echo number_format($totals['monthly'], 2); ?></td>
            <td>KSh <?php echo number_format($totals['fines'], 2); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3 style="margin-top:40px;">Update Assorted Infrastructure Parameters</h3>
<p style="margin-bottom:15px; font-size:14px; color:#64748b;">Adjust hardware assets count and network implementation overhead below to run dynamic calculations:</p>
<?php foreach($data as $row): ?>
<form action="computations.php" method="POST" style="margin-bottom:15px; display:inline-block; max-width:340px; vertical-align:top; padding:15px;">
    <strong><?php echo $row['name']; ?></strong>
    <input type="hidden" name="infra_id" value="<?php echo $row['infra_id']; ?>">
    <div class="form-group" style="margin-top:10px;">
        <label>PC Count</label>
        <input type="number" name="pc_count" value="<?php echo $row['pc_count']; ?>">
    </div>
    <div class="form-group">
        <label>Cost per PC</label>
        <input type="number" name="pc_cost_per_unit" value="<?php echo $row['pc_cost_per_unit']; ?>">
    </div>
    <div class="form-group">
        <label>LAN Service Cost</label>
        <input type="number" name="lan_service_cost" value="<?php echo $row['lan_service_cost']; ?>">
    </div>
    <div class="form-group">
        <label>Other Install Overhead</label>
        <input type="number" name="other_installation_costs" value="<?php echo $row['other_installation_costs']; ?>">
    </div>
    <button type="submit" name="update_infra" style="padding:6px;">Recalculate</button>
</form>
<?php endforeach; ?>

</div></body></html>