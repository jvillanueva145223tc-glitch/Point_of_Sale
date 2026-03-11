<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Get role
$role = $_SESSION['role'];
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #ffeef7; color: #333; padding: 20px; }
        h2 { color: #ff66b2; }
        .feature { background-color: #fff0f5; padding: 15px; margin: 10px 0; border-radius: 8px; }
        a.button { background-color: #ff66b2; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; margin-right: 10px; }
        a.button:hover { background-color: #ff4da6; }
    </style>
</head>
<body>

<h2>Welcome, <?php echo $username; ?>!</h2>
<p>Your role: <strong><?php echo $role; ?></strong></p>

<h3>Available Features</h3>

<?php if($role == 'admin'): ?>
    <div class="feature"><a href="admin_dashboard.php" class="button">Dashboard (Sales Stats)</a></div>
    <div class="feature"><a href="manage_products.php" class="button">Manage Products</a></div>
    <div class="feature"><a href="manage_categories.php" class="button">Manage Categories</a></div>
    <div class="feature"><a href="view_orders.php" class="button">View All Orders</a></div>
    <div class="feature"><a href="sales_reports.php" class="button">Sales Reports</a></div>
    <div class="feature"><a href="manage_users.php" class="button">Manage Users</a></div>
<?php elseif($role == 'cashier'): ?>
    <div class="feature"><a href="pos.php" class="button">POS / New Sale</a></div>
    <div class="feature"><a href="my_transactions.php" class="button">View Own Transactions</a></div>
    <div class="feature"><a href="print_receipt.php" class="button">Print Receipt</a></div>
<?php else: ?>
    <p>No features available for your role.</p>
<?php endif; ?>

<br>
<a href="logout.php" class="button">Logout</a>

</body>
</html>