<?php
session_start();
include '../db.php';

// Only admin access
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}

$error = "";
$success = "";

// Fetch contacts for dropdown
$contacts_res = mysqli_query($conn,"SELECT id, name FROM contacts ORDER BY name");

// Fetch users for assigning deals
$users_res = mysqli_query($conn,"SELECT id, name FROM users ORDER BY name");

// ADD NEW DEAL
if(isset($_POST['add_deal'])){
    $contact_id = intval($_POST['contact_id']);
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $value = floatval($_POST['value']);
    $stage = $_POST['stage'];
    $assigned_to = intval($_POST['assigned_to']);

    mysqli_query($conn,"INSERT INTO deals (contact_id,title,value,stage,assigned_to,created_at)
                       VALUES ('$contact_id','$title','$value','$stage','$assigned_to',NOW())");
    $success = "Deal added successfully!";
}

// DELETE DEAL
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn,"DELETE FROM deals WHERE id=$delete_id");
    $success = "Deal deleted successfully!";
}

// EDIT DEAL
if(isset($_POST['edit_deal'])){
    $edit_id = intval($_POST['edit_id']);
    $contact_id = intval($_POST['edit_contact_id']);
    $title = mysqli_real_escape_string($conn,$_POST['edit_title']);
    $value = floatval($_POST['edit_value']);
    $stage = $_POST['edit_stage'];
    $assigned_to = intval($_POST['edit_assigned_to']);

    mysqli_query($conn,"UPDATE deals SET contact_id='$contact_id', title='$title', value='$value', stage='$stage', assigned_to='$assigned_to' WHERE id=$edit_id");
    $success = "Deal updated successfully!";
}

// Fetch all deals with contact name and assigned user
$deals_res = mysqli_query($conn,"SELECT deals.*, contacts.name AS contact_name, users.name AS assigned_name
                                FROM deals
                                LEFT JOIN contacts ON deals.contact_id = contacts.id
                                LEFT JOIN users ON deals.assigned_to = users.id
                                ORDER BY deals.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Deals</title>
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
    <h1>All Deals</h1>

    <?php if($error) echo "<div class='message error'>$error</div>"; ?>
    <?php if($success) echo "<div class='message success'>$success</div>"; ?>

    <!-- Add New Deal Form -->
    <h2>Add New Deal</h2>
    <form method="POST" action="">
        <select name="contact_id" required>
            <option value="">Select Contact</option>
            <?php while($contact = mysqli_fetch_assoc($contacts_res)): ?>
                <option value="<?php echo $contact['id']; ?>"><?php echo htmlspecialchars($contact['name']); ?></option>
            <?php endwhile; ?>
        </select>
        <input type="text" name="title" placeholder="Deal Title" required>
        <input type="number" step="0.01" name="value" placeholder="Value ($)" required>
        <select name="stage" required>
            <option value="new">New</option>
            <option value="negotiation">Negotiation</option>
            <option value="won">Won</option>
            <option value="lost">Lost</option>
        </select>
        <select name="assigned_to">
            <option value="">Assign To</option>
            <?php mysqli_data_seek($users_res,0); ?>
            <?php while($user = mysqli_fetch_assoc($users_res)): ?>
                <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['name']); ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit" name="add_deal">Add Deal</button>
    </form>

    <!-- Deals Table -->
    <h2>Existing Deals</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Contact</th><th>Title</th><th>Value</th><th>Stage</th><th>Assigned To</th><th>Created At</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php mysqli_data_seek($contacts_res,0); mysqli_data_seek($users_res,0); ?>
            <?php while($row = mysqli_fetch_assoc($deals_res)): ?>
                <tr>
                    <td data-label="ID"><?php echo $row['id']; ?></td>
                    <td data-label="Contact"><?php echo htmlspecialchars($row['contact_name']); ?></td>
                    <td data-label="Title"><?php echo htmlspecialchars($row['title']); ?></td>
                    <td data-label="Value">$<?php echo $row['value']; ?></td>
                    <td data-label="Stage"><?php echo $row['stage']; ?></td>
                    <td data-label="Assigned To"><?php echo htmlspecialchars($row['assigned_name']); ?></td>
                    <td data-label="Created At"><?php echo $row['created_at']; ?></td>
                    <td data-label="Actions">
                        <a class="action-btn edit-btn" href="#" onclick="openEditModal(<?php echo $row['id']; ?>,'<?php echo htmlspecialchars($row['contact_id']); ?>','<?php echo htmlspecialchars($row['title']); ?>','<?php echo $row['value']; ?>','<?php echo $row['stage']; ?>','<?php echo $row['assigned_to']; ?>')">Edit</a>
                        <a class="action-btn delete-btn" href="?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this deal?');">Delete</a>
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
        <h2>Edit Deal</h2>
        <form method="POST" action="">
            <input type="hidden" name="edit_id" id="edit_id">
            <select name="edit_contact_id" id="edit_contact_id" required>
                <option value="">Select Contact</option>
                <?php mysqli_data_seek($contacts_res,0); ?>
                <?php while($contact = mysqli_fetch_assoc($contacts_res)): ?>
                    <option value="<?php echo $contact['id']; ?>"><?php echo htmlspecialchars($contact['name']); ?></option>
                <?php endwhile; ?>
            </select>
            <input type="text" name="edit_title" id="edit_title" placeholder="Deal Title" required>
            <input type="number" step="0.01" name="edit_value" id="edit_value" placeholder="Value ($)" required>
            <select name="edit_stage" id="edit_stage" required>
                <option value="new">New</option>
                <option value="negotiation">Negotiation</option>
                <option value="won">Won</option>
                <option value="lost">Lost</option>
            </select>
            <select name="edit_assigned_to" id="edit_assigned_to">
                <option value="">Assign To</option>
                <?php mysqli_data_seek($users_res,0); ?>
                <?php while($user = mysqli_fetch_assoc($users_res)): ?>
                    <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['name']); ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" name="edit_deal">Update Deal</button>
        </form>
    </div>
</div>

<script>
function openEditModal(id, contact_id, title, value, stage, assigned_to){
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_contact_id').value = contact_id;
    document.getElementById('edit_title').value = title;
    document.getElementById('edit_value').value = value;
    document.getElementById('edit_stage').value = stage;
    document.getElementById('edit_assigned_to').value = assigned_to;
    document.getElementById('editModal').style.display = 'flex';
}
function closeEditModal(){
    document.getElementById('editModal').style.display = 'none';
}
</script>

</body>
</html>
