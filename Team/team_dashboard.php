<?php
session_start();
include '../db.php';

// Only team members
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'team'){
    header("Location: ../index.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);

// Get user name (avoid undefined index)
$user_res = mysqli_query($conn, "SELECT name FROM users WHERE id = $user_id LIMIT 1");
$user_row = $user_res ? mysqli_fetch_assoc($user_res) : null;
$user_name = $user_row ? $user_row['name'] : 'Team Member';

// Fetch stats for this team member
$leads_count_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM leads WHERE assigned_to = $user_id");
$leads_count = $leads_count_q ? mysqli_fetch_assoc($leads_count_q)['total'] : 0;

$deals_count_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM deals WHERE assigned_to = $user_id");
$deals_count = $deals_count_q ? mysqli_fetch_assoc($deals_count_q)['total'] : 0;

$tasks_count_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE assigned_to = $user_id");
$tasks_count = $tasks_count_q ? mysqli_fetch_assoc($tasks_count_q)['total'] : 0;

/* NOTE:
   contacts table in your schema does not have an `assigned_to` column.
   So we count all contacts here. If you want contacts related only to this user,
   adjust this query to join via leads/contacts relationship (if you have lead_id in contacts).
*/
$contacts_count_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM contacts");
$contacts_count = $contacts_count_q ? mysqli_fetch_assoc($contacts_count_q)['total'] : 0;

// Fetch assigned leads to display
$leads_res = mysqli_query($conn, "
    SELECT leads.*, users.name AS assigned_name 
    FROM leads 
    LEFT JOIN users ON leads.assigned_to = users.id 
    WHERE leads.assigned_to = $user_id
    ORDER BY leads.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Team Dashboard - Amanah CRM</title>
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
    /* table -> stacked cards */
    table, thead, tbody, th, td, tr { display:block; }
    table tr { margin-bottom:15px; border-bottom:1px solid #ccc; background:#fff; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.05); }
    table td { text-align:right; padding-left:50%; position:relative; }
    table td::before { content: attr(data-label); position:absolute; left:15px; width:45%; text-align:left; font-weight:bold; color:#4A00E0;}
    table th { display:none; }
}
</style>
</head>
<body>

<nav>
    <div> CRM - Team Dashboard</div>
    <div>
        <a href="leads.php">My Leads</a>
        <a href="deals.php">My Deals</a>
        <a href="tasks.php">My Tasks</a>
        <a href="contacts.php">My Contacts</a>
        <a class="logout" href="../logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <h1>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>

    <div class="cards">
        <div class="card">
            <h2><?php echo (int)$leads_count; ?></h2>
            <p>My Leads</p>
        </div>
        <div class="card">
            <h2><?php echo (int)$deals_count; ?></h2>
            <p>My Deals</p>
        </div>
        <div class="card">
            <h2><?php echo (int)$tasks_count; ?></h2>
            <p>My Tasks</p>
        </div>
        <div class="card">
            <h2><?php echo (int)$contacts_count; ?></h2>
            <p>My Contacts</p>
        </div>
    </div>

    <!-- Recent Tasks -->
    <h2 style="margin-top:40px;">My Recent Tasks</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Title</th><th>Status</th><th>Due Date</th><th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn,"SELECT * FROM tasks WHERE assigned_to = $user_id ORDER BY created_at DESC LIMIT 5");
            while($row = mysqli_fetch_assoc($res)){
                echo "<tr>
                        <td data-label='ID'>".htmlspecialchars($row['id'])."</td>
                        <td data-label='Title'>".htmlspecialchars($row['title'])."</td>
                        <td data-label='Status'>".htmlspecialchars($row['status'])."</td>
                        <td data-label='Due Date'>".htmlspecialchars($row['due_date'])."</td>
                        <td data-label='Created At'>".htmlspecialchars($row['created_at'])."</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
