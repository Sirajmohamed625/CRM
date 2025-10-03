<?php
session_start();
include '../db.php';

// Only admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}

$error = "";
$success = "";

// Fetch all users for assigning leads
$users_res = mysqli_query($conn,"SELECT id, name FROM users ORDER BY name");

// ADD NEW LEAD
if(isset($_POST['add_lead'])){
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $status = $_POST['status'];
    $assigned_to = intval($_POST['assigned_to']);

    mysqli_query($conn,"INSERT INTO leads (name,email,phone,status,assigned_to,created_at)
                       VALUES ('$name','$email','$phone','$status','$assigned_to',NOW())");
    $success = "Lead added successfully!";
}

// DELETE LEAD
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn,"DELETE FROM leads WHERE id=$delete_id");
    $success = "Lead deleted successfully!";
}

// EDIT LEAD
if(isset($_POST['edit_lead'])){
    $edit_id = intval($_POST['edit_id']);
    $name = mysqli_real_escape_string($conn,$_POST['edit_name']);
    $email = mysqli_real_escape_string($conn,$_POST['edit_email']);
    $phone = mysqli_real_escape_string($conn,$_POST['edit_phone']);
    $status = $_POST['edit_status'];
    $assigned_to = intval($_POST['edit_assigned_to']);

    mysqli_query($conn,"UPDATE leads SET name='$name', email='$email', phone='$phone', status='$status', assigned_to='$assigned_to' WHERE id=$edit_id");
    $success = "Lead updated successfully!";
}

// Fetch all leads with user names
$leads_res = mysqli_query($conn,"SELECT leads.*, users.name AS assigned_name 
                                FROM leads LEFT JOIN users ON leads.assigned_to = users.id 
                                ORDER BY leads.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Leads</title>
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; background:#f1f5f9; color:#111827; }
nav{background:#4A00E0;color:#fff;padding:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;}
nav a{color:#fff;text-decoration:none;margin-left:12px;}
.container{padding:24px;}
h1,h2{margin-bottom:24px;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 18px rgba(0,0,0,0.1);}
table th, table td{padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;}
table th{background:#4A00E0;color:#fff;}
.action-btn{padding:6px 12px;border:none;border-radius:6px;color:#fff;cursor:pointer;transition:0.3s;text-decoration:none;font-size:14px;}
.edit-btn{background:#2e7d32;}
.edit-btn:hover{background:#1b4b1b;}
.delete-btn{background:#c53030;}
.delete-btn:hover{background:#9b1c1c;}
form input, form select{width:100%; padding:10px; margin-bottom:10px; border-radius:6px; border:1px solid #ccc; box-sizing:border-box;}
form button{padding:10px 15px; border:none; border-radius:6px; background:#4A00E0; color:#fff; cursor:pointer; transition:0.3s;}
form button:hover{background:#8E2DE2;}
.message{margin-bottom:12px; font-size:14px;}
.error{color:#c53030;}
.success{color:#2e7d32;}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;z-index:999;}
.modal-content{background:#fff;padding:24px;border-radius:12px;min-width:300px;width:90%;max-width:500px;position:relative;}
.modal-content h2{margin-top:0;}
.modal-content .close{position:absolute;top:12px;right:12px;font-size:18px;cursor:pointer;}
/* Responsive */
@media (max-width:768px){
    table, thead, tbody, th, td, tr { display:block; }
    table tr { margin-bottom:15px; border-bottom:1px solid #ccc; }
    table td { text-align:right; padding-left:50%; position:relative; }
    table td::before { content: attr(data-label); position:absolute; left:15px; width:45%; text-align:left; font-weight:bold; }
    table th { display:none; }
}
</style>
</head>
<body>

<nav>
    <div>Amanah CRM - Admin Panel</div>
    <div>
        <a href="admin_dashboard.php">Dashboard</a>
    
    </div>
</nav>

<div class="container">
    <h1>All Leads</h1>

    <?php if($error) echo "<div class='message error'>$error</div>"; ?>
    <?php if($success) echo "<div class='message success'>$success</div>"; ?>

    <!-- Add New Lead Form -->
    <h2>Add New Lead</h2>
    <form method="POST" action="">
        <input type="text" name="name" placeholder="Lead Name" required>
        <input type="email" name="email" placeholder="Lead Email" required>
        <input type="text" name="phone" placeholder="Phone">
        <select name="status" required>
            <option value="new">New</option>
            <option value="contacted">Contacted</option>
            <option value="converted">Converted</option>
            <option value="lost">Lost</option>
        </select>
        <select name="assigned_to">
            <option value="">Assign To</option>
            <?php while($user = mysqli_fetch_assoc($users_res)): ?>
                <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['name']); ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit" name="add_lead">Add Lead</button>
    </form>

    <!-- Leads Table -->
    <h2>Existing Leads</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Assigned To</th><th>Created At</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php mysqli_data_seek($users_res,0); // Reset user result for reuse ?>
            <?php while($row = mysqli_fetch_assoc($leads_res)): ?>
                <tr>
                    <td data-label="ID"><?php echo $row['id']; ?></td>
                    <td data-label="Name"><?php echo htmlspecialchars($row['name']); ?></td>
                    <td data-label="Email"><?php echo htmlspecialchars($row['email']); ?></td>
                    <td data-label="Phone"><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td data-label="Status"><?php echo $row['status']; ?></td>
                    <td data-label="Assigned To"><?php echo htmlspecialchars($row['assigned_name']); ?></td>
                    <td data-label="Created At"><?php echo $row['created_at']; ?></td>
                    <td data-label="Actions">
                        <a class="action-btn edit-btn" href="#" onclick="openEditModal(<?php echo $row['id']; ?>,'<?php echo htmlspecialchars($row['name']); ?>','<?php echo htmlspecialchars($row['email']); ?>','<?php echo htmlspecialchars($row['phone']); ?>','<?php echo $row['status']; ?>','<?php echo $row['assigned_to']; ?>')">Edit</a>
                        <a class="action-btn delete-btn" href="?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this lead?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Edit Modal -->
<div class="modal" id="editModal">
    <div class="modal-content">
        <span class="close" onclick="closeEditModal()">&times;</span>
        <h2>Edit Lead</h2>
        <form method="POST" action="">
            <input type="hidden" name="edit_id" id="edit_id">
            <input type="text" name="edit_name" id="edit_name" placeholder="Lead Name" required>
            <input type="email" name="edit_email" id="edit_email" placeholder="Lead Email" required>
            <input type="text" name="edit_phone" id="edit_phone" placeholder="Phone">
            <select name="edit_status" id="edit_status" required>
                <option value="new">New</option>
                <option value="contacted">Contacted</option>
                <option value="converted">Converted</option>
                <option value="lost">Lost</option>
            </select>
            <select name="edit_assigned_to" id="edit_assigned_to">
                <option value="">Assign To</option>
                <?php
                mysqli_data_seek($users_res,0);
                while($user = mysqli_fetch_assoc($users_res)):
                ?>
                    <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['name']); ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" name="edit_lead">Update Lead</button>
        </form>
    </div>
</div>

<script>
function openEditModal(id,name,email,phone,status,assigned){
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_phone').value = phone;
    document.getElementById('edit_status').value = status;
    document.getElementById('edit_assigned_to').value = assigned;
    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal(){
    document.getElementById('editModal').style.display = 'none';
}

window.onclick = function(e){
    if(e.target == document.getElementById('editModal')){
        closeEditModal();
    }
}
</script>

</body>
</html>
