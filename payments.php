<?php 
include 'config/database.php';
include 'includes/header.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $inst_id = $_POST['institution_id'];
    $reg_fee = $_POST['registration_fee'];
    $inst_fee = $_POST['installation_fee'];
    $monthly = $_POST['monthly_package_cost'];
    $status = $_POST['payment_status'];
    $due_date = $_POST['due_date'];

    $stmt = $pdo->prepare("INSERT INTO payments (institution_id, registration_fee, installation_fee, monthly_package_cost, payment_status, due_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$inst_id, $reg_fee, $inst_fee, $monthly, $status, $due_date]);
    $message = "<div style='color:green; margin-bottom:15px;'>Payment record captured securely!</div>";
}

$institutions = $pdo->query("SELECT id, name FROM institutions")->fetchAll();
?>

<h1>Task 2: Capture Ledger Payments</h1>
<hr style="margin-bottom:20px;">

<?php echo $message; ?>
<form action="payments.php" method="POST">
    <div class="form-group">
        <label>Select Institution</label>
        <select name="institution_id">
            <?php foreach($institutions as $inst): ?>
                <option value="<?php echo $inst['id']; ?>"><?php echo $inst['name']; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Registration Fees Paid (KSh)</label>
        <input type="number" name="registration_fee" value="0.00">
    </div>
    <div class="form-group">
        <label>Installation Fees Paid (KSh)</label>
        <input type="number" name="installation_fee" value="0.00">
    </div>
    <div class="form-group">
        <label>Base Monthly Package Rate (KSh)</label>
        <input type="number" name="monthly_package_cost" required>
    </div>
    <div class="form-group">
        <label>Payment Status Terminus</label>
        <select name="payment_status">
            <option value="Paid">Paid (Settled In-Month)</option>
            <option value="Unpaid">Unpaid (Pending Deadline)</option>
            <option value="Overdue">Overdue (Surcharges Active)</option>
        </select>
    </div>
    <div class="form-group">
        <label>Billing Settlement Due Date</label>
        <input type="date" name="due_date" required>
    </div>
    <button type="submit">Save Payment Record</button>
</form>

</div></body></html>