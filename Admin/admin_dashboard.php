<?php
session_start();
include '../db.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}

// Fetch statistics
$users_count    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$leads_count    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM leads"))['total'];
$deals_count    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM deals"))['total'];
$tasks_count    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks"))['total'];
$contacts_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM contacts"))['total'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Amanah CRM</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body{background:#f1f5f9;color:#111827;}
nav{background:#4A00E0;color:#fff;padding:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;}
nav a{color:#fff;text-decoration:none;margin-left:12px;}
.container{padding:24px;}
h1{margin-bottom:24px;}
.cards{display:flex;flex-wrap:wrap;gap:20px;}
.card{flex:1 1 200px;background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 18px rgba(0,0,0,0.1);text-align:center;}
.card h2{font-size:28px;color:#4A00E0;margin-bottom:8px;}
.card p{font-size:14px;color:#6b7280;}
table{width:100%;border-collapse:collapse;margin-top:24px;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 18px rgba(0,0,0,0.1);}
table th, table td{padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;}
table th{background:#4A00E0;color:#fff;}
.logout{background:#c53030;padding:8px 12px;border-radius:8px;color:#fff;text-decoration:none;transition:0.3s;}
.logout:hover{background:#9b1c1c;}

/* Mobile responsive */
@media(max-width:768px){
    .cards{flex-direction:column;}
    nav{flex-direction:column;align-items:flex-start;}
    nav a{margin:6px 0;}
}
</style>
</head>
<body>

<nav>
    <div> CRM - Admin Dashboard</div>
    <div>
        <a href="users.php">Users</a>
        <a href="leads.php">Leads</a>
        <a href="deals.php">Deals</a>
        <a href="tasks.php">Tasks</a>
        <a href="contacts.php">Contacts</a>
        <a class="logout" href="../logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <h1>Welcome, Admin!</h1>

    <div class="cards">
        <div class="card">
            <h2><?php echo $users_count; ?></h2>
            <p>Total Users</p>
        </div>
        <div class="card">
            <h2><?php echo $leads_count; ?></h2>
            <p>Total Leads</p>
        </div>
        <div class="card">
            <h2><?php echo $deals_count; ?></h2>
            <p>Total Deals</p>
        </div>
        <div class="card">
            <h2><?php echo $tasks_count; ?></h2>
            <p>Total Tasks</p>
        </div>
        <div class="card">
            <h2><?php echo $contacts_count; ?></h2>
            <p>Total Contacts</p>
        </div>
    </div>

    <!-- Sample Table for Users -->
    <h2 style="margin-top:40px;">Recent Users</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn,"SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
            while($row = mysqli_fetch_assoc($res)){
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['role']}</td>
                        <td>{$row['created_at']}</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
