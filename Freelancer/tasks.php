<?php
session_start();
include '../db.php';

// Only freelancer users
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'freelancer'){
    header("Location: ../index.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);

// Fetch my tasks
$tasks_res = mysqli_query($conn,"SELECT * FROM tasks WHERE assigned_to=$user_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Freelancer - My Tasks</title>
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; background:#f1f5f9; color:#111827; }
nav{background:#4A00E0;color:#fff;padding:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;}
nav .left{font-weight:bold;}
nav .right{display:flex;flex-wrap:wrap;gap:10px;}
nav a{color:#fff;text-decoration:none;padding:6px 10px;border-radius:6px;transition:0.3s;}
nav a:hover{background:rgba(255,255,255,0.2);}
nav a.logout{background:#c53030;}
.container{padding:24px;}
h1{margin-bottom:24px; color:#4A00E0;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 18px rgba(0,0,0,0.1);}
table th, table td{padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;}
table th{background:#4A00E0;color:#fff;}
/* Responsive */
@media (max-width:768px){
    nav{flex-direction:column;align-items:flex-start;}
    .right{flex-direction:column;align-items:flex-start;}
    table, thead, tbody, th, td, tr { display:block; }
    table tr { margin-bottom:15px; border-bottom:1px solid #ccc; padding:10px; background:#fff; }
    table td { text-align:right; padding-left:50%; position:relative; }
    table td::before { content: attr(data-label); position:absolute; left:15px; width:45%; text-align:left; font-weight:bold; }
    table th { display:none; }
}
</style>
</head>
<body>

<nav>
    <div class="left">CRM - Freelancer Panel</div>
    <div class="right">
        <a href="freelancer_dashboard.php">Dashboard</a>

    </div>
</nav>

<div class="container">
    <h1>My Tasks</h1>

    <!-- Tasks Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Title</th><th>Description</th><th>Status</th><th>Due Date</th><th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($tasks_res)): ?>
                <tr>
                    <td data-label="ID"><?php echo $row['id']; ?></td>
                    <td data-label="Title"><?php echo htmlspecialchars($row['title']); ?></td>
                    <td data-label="Description"><?php echo htmlspecialchars($row['description']); ?></td>
                    <td data-label="Status"><?php echo $row['status']; ?></td>
                    <td data-label="Due Date"><?php echo $row['due_date']; ?></td>
                    <td data-label="Created At"><?php echo $row['created_at']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
