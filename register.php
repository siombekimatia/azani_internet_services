<?php 
include 'config/database.php';
include 'includes/header.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect Core Details
    $name = $_POST['name'];
    $category = $_POST['category'];
    $c_name = $_POST['contact_name'];
    $c_phone = $_POST['contact_phone'];
    $c_email = $_POST['contact_email'];
    $reg_date = $_POST['registration_date'];

    // Collect Infrastructural Basics
    $base_cost = $_POST['base_bandwidth_cost'];
    $is_upgraded = isset($_POST['is_upgraded']) ? 1 : 0;

    $stmt = $pdo->prepare("INSERT INTO institutions (name, category, contact_name, contact_phone, contact_email, registration_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $category, $c_name, $c_phone, $c_email, $reg_date]);
    $inst_id = $pdo->lastInsertId();

    $stmt_infra = $pdo->prepare("INSERT INTO infrastructure (institution_id, base_bandwidth_cost, is_upgraded) VALUES (?, ?, ?)");
    $stmt_infra->execute([$inst_id, $base_cost, $is_upgraded]);

    $message = "<div style='color:green; margin-bottom:15px;'>Institution registered successfully with baseline billing!</div>";
}
?>

<h1>Task 1: Register New Institution</h1>
<hr style="margin-bottom:20px;">

<?php echo $message; ?>
<form action="register.php" method="POST">
    <div class="form-group">
        <label>Institution Name</label>
        <input type="text" name="name" required>
    </div>
    <div class="form-group">
        <label>Category</label>
        <select name="category">
            <option value="Academic">Academic Institution</option>
            <option value="Corporate">Corporate Office</option>
            <option value="NGO">Non-Governmental Organization</option>
        </select>
    </div>
    <div class="form-group">
        <label>Contact Person Name</label>
        <input type="text" name="contact_name" required>
    </div>
    <div class="form-group">
        <label>Contact Phone Number</label>
        <input type="text" name="contact_phone" required>
    </div>
    <div class="form-group">
        <label>Contact Email</label>
        <input type="email" name="contact_email" required>
    </div>
    <div class="form-group">
        <label>Registration Date</label>
        <input type="date" name="registration_date" value="<?php echo date('Y-m-d'); ?>" required>
    </div>
    <div class="form-group">
        <label>Base Monthly Bandwidth Budget (KSh)</label>
        <input type="number" name="base_bandwidth_cost" required>
    </div>
    <div class="form-group">
        <label><input type="checkbox" name="is_upgraded" value="1"> Opted to Upgrade Bandwidth immediately (Entitles client to 10% discount)</label>
    </div>
    <button type="submit">Complete Institutional Registration</button>
</form>

</div></body></html>