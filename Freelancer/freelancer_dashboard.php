<?php
session_start();
include '../db.php';

// Only freelancer users
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'freelancer'){
    header("Location: ../index.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);

// Fetch counts for dashboard
$leads_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM leads WHERE assigned_to=$user_id");
$leads_count = mysqli_fetch_assoc($leads_res)['total'];

$deals_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM deals WHERE assigned_to=$user_id");
$deals_count = mysqli_fetch_assoc($deals_res)['total'];

$tasks_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE assigned_to=$user_id");
$tasks_count = mysqli_fetch_assoc($tasks_res)['total'];

$contacts_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM contacts");
$contacts_count = mysqli_fetch_assoc($contacts_res)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Freelancer Dashboard</title>
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; background:#f1f5f9; color:#111827; }
nav{background:#4A00E0;color:#fff;padding:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;}
nav .left{font-weight:bold;}
nav .right{display:flex;flex-wrap:wrap;gap:10px;}
nav a{color:#fff;text-decoration:none;padding:6px 10px;border-radius:6px;transition:0.3s;}
nav a:hover{background:rgba(255,255,255,0.2);}
.container{padding:24px;}
h1{margin-bottom:24px; color:#4A00E0;}
.dashboard-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;}
.card{background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 18px rgba(0,0,0,0.1);transition:transform 0.2s;}
.card:hover{transform:translateY(-4px);}
.card h2{margin:0;font-size:20px;color:#4A00E0;}
.card p{margin:8px 0 0;font-size:28px;font-weight:bold;color:#111827;}
/* Responsive */
@media (max-width:768px){
    nav{flex-direction:column;align-items:flex-start;}
    .right{flex-direction:column;align-items:flex-start;}
}
</style>
</head>
<body>

<nav>
    <div class="left">CRM - Freelancer Panel</div>
    <div class="right">
       
        <a href="leads.php">Leads</a>
        <a href="deals.php">Deals</a>
        <a href="tasks.php">Tasks</a>
        <a href="contacts.php">Contacts</a>
        <a href="../logout.php" style="background:#c53030;">Logout</a>
    </div>
</nav>

<div class="container">
    <h1>Welcome, Freelancer</h1>

    <div class="dashboard-grid">
        <div class="card">
            <h2>My Leads</h2>
            <p><?php echo $leads_count; ?></p>
        </div>
        <div class="card">
            <h2>My Deals</h2>
            <p><?php echo $deals_count; ?></p>
        </div>
        <div class="card">
            <h2>My Tasks</h2>
            <p><?php echo $tasks_count; ?></p>
        </div>
        <div class="card">
            <h2>Contacts</h2>
            <p><?php echo $contacts_count; ?></p>
        </div>
    </div>
</div>

</body>
</html>
