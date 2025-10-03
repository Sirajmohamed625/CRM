<?php
session_start();
include '../db.php';

// Only team users
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'team'){
    header("Location: ../index.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);
$error = "";
$success = "";

// Fetch my deals
$deals_res = mysqli_query($conn,"SELECT deals.*, contacts.name AS contact_name 
                                 FROM deals 
                                 LEFT JOIN contacts ON deals.contact_id=contacts.id 
                                 WHERE assigned_to=$user_id 
                                 ORDER BY created_at DESC");

// Fetch contacts for dropdown
$contacts_res = mysqli_query($conn,"SELECT id, name FROM contacts ORDER BY name");

// ADD NEW DEAL
if(isset($_POST['add_deal'])){
    $title = mysqli_real_escape_string($conn,$_POST['title'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $status = $_POST['status'] ?? 'new';
    $contact_id = intval($_POST['contact_id'] ?? 0);

    mysqli_query($conn,"INSERT INTO deals (contact_id, title, value, stage, assigned_to, created_at)
                       VALUES ($contact_id,'$title',$amount,'$status',$user_id,NOW())");
    $success = "Deal added successfully!";
}

// DELETE DEAL
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn,"DELETE FROM deals WHERE id=$delete_id AND assigned_to=$user_id");
    $success = "Deal deleted successfully!";
}

// EDIT DEAL
if(isset($_POST['edit_deal'])){
    $edit_id = intval($_POST['edit_id']);
    $title = mysqli_real_escape_string($conn,$_POST['edit_title'] ?? '');
    $amount = floatval($_POST['edit_amount'] ?? 0);
    $status = $_POST['edit_status'] ?? 'new';
    $contact_id = intval($_POST['edit_contact_id'] ?? 0);

    mysqli_query($conn,"UPDATE deals SET title='$title', value=$amount, stage='$status', contact_id=$contact_id 
                       WHERE id=$edit_id AND assigned_to=$user_id");
    $success = "Deal updated successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Team - My Deals</title>
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; background:#f1f5f9; color:#111827; }
nav{background:#4A00E0;color:#fff;padding:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;}
nav a{color:#fff;text-decoration:none;margin-left:12px;padding:6px 10px;border-radius:6px;transition:0.3s;}
nav a:hover{background:rgba(255,255,255,0.2);}
.container{padding:24px;}
h1,h2{margin-bottom:24px; color:#4A00E0;}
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
.success{color:#2e7d32;}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;z-index:999;}
.modal-content{background:#fff;padding:24px;border-radius:12px;min-width:300px;width:90%;max-width:500px;position:relative;}
.modal-content h2{margin-top:0;}
.modal-content .close{position:absolute;top:12px;right:12px;font-size:18px;cursor:pointer;}
/* Responsive */
@media (max-width:768px){
    nav{flex-direction:column;align-items:flex-start;}
    nav a{margin:6px 0;}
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
    <div> CRM - Team Panel</div>
    <div>
        <a href="team_dashboard.php">Dashboard</a>
    </div>
</nav>

<div class="container">
    <h1>My Deals</h1>

    <?php if($error) echo "<div class='message error'>$error</div>"; ?>
    <?php if($success) echo "<div class='message success'>$success</div>"; ?>

    <!-- Add New Deal Form -->
    <h2>Add New Deal</h2>
    <form method="POST" action="">
        <input type="text" name="title" placeholder="Deal Title" required>
        <input type="number" step="0.01" name="amount" placeholder="Amount" required>
        <select name="status" required>
            <option value="new">New</option>
            <option value="negotiation">Negotiation</option>
            <option value="won">Won</option>
            <option value="lost">Lost</option>
        </select>
        <select name="contact_id" required>
            <option value="">Select Contact</option>
            <?php
            mysqli_data_seek($contacts_res,0);
            while($contact = mysqli_fetch_assoc($contacts_res)):
            ?>
                <option value="<?php echo $contact['id']; ?>"><?php echo htmlspecialchars($contact['name'] ?? ''); ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit" name="add_deal">Add Deal</button>
    </form>

    <!-- Deals Table -->
    <h2>Existing Deals</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Title</th><th>Amount</th><th>Status</th><th>Contact</th><th>Created At</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($deals_res)): ?>
                <tr>
                    <td data-label="ID"><?php echo $row['id']; ?></td>
                    <td data-label="Title"><?php echo htmlspecialchars($row['title'] ?? ''); ?></td>
                    <td data-label="Amount"><?php echo htmlspecialchars($row['value'] ?? '0'); ?></td>
                    <td data-label="Status"><?php echo htmlspecialchars($row['stage'] ?? 'new'); ?></td>
                    <td data-label="Contact"><?php echo htmlspecialchars($row['contact_name'] ?? ''); ?></td>
                    <td data-label="Created At"><?php echo $row['created_at']; ?></td>
                    <td data-label="Actions">
                        <a class="action-btn edit-btn" href="#" 
                           onclick="openEditModal(<?php echo $row['id']; ?>,'<?php echo htmlspecialchars($row['title']); ?>','<?php echo htmlspecialchars($row['value']); ?>','<?php echo $row['stage']; ?>','<?php echo $row['contact_id']; ?>')">Edit</a>
                        <a class="action-btn delete-btn" href="?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this deal?');">Delete</a>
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
            <input type="text" name="edit_title" id="edit_title" placeholder="Deal Title" required>
            <input type="number" step="0.01" name="edit_amount" id="edit_amount" placeholder="Amount" required>
            <select name="edit_status" id="edit_status" required>
                <option value="new">New</option>
                <option value="negotiation">Negotiation</option>
                <option value="won">Won</option>
                <option value="lost">Lost</option>
            </select>
            <select name="edit_contact_id" id="edit_contact_id" required>
                <option value="">Select Contact</option>
                <?php
                mysqli_data_seek($contacts_res,0);
                while($contact = mysqli_fetch_assoc($contacts_res)):
                ?>
                    <option value="<?php echo $contact['id']; ?>"><?php echo htmlspecialchars($contact['name'] ?? ''); ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" name="edit_deal">Update Deal</button>
        </form>
    </div>
</div>

<script>
function openEditModal(id,title,amount,status,contact_id){
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_title').value = title;
    document.getElementById('edit_amount').value = amount;
    document.getElementById('edit_status').value = status;
    document.getElementById('edit_contact_id').value = contact_id;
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
