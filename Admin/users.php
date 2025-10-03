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

// ADD NEW USER
if(isset($_POST['add_user'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if(!in_array($role,['admin','team','freelancer'])){
        $error = "Invalid role selected.";
    } else {
        $check = mysqli_query($conn,"SELECT id FROM users WHERE email='$email'");
        if(mysqli_num_rows($check) > 0){
            $error = "Email already exists.";
        } else {
            $hashed_password = password_hash($password,PASSWORD_DEFAULT);
            mysqli_query($conn,"INSERT INTO users (name,email,password,role,created_at)
                               VALUES ('$name','$email','$hashed_password','$role',NOW())");
            $success = "User added successfully!";
        }
    }
}

// DELETE USER
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    if($delete_id != $_SESSION['user_id']){ // prevent self delete
        mysqli_query($conn,"DELETE FROM users WHERE id=$delete_id");
        $success = "User deleted successfully!";
    } else {
        $error = "You cannot delete your own account!";
    }
}

// EDIT USER
if(isset($_POST['edit_user'])){
    $edit_id = intval($_POST['edit_id']);
    $name = mysqli_real_escape_string($conn,$_POST['edit_name']);
    $email = mysqli_real_escape_string($conn,$_POST['edit_email']);
    $role = $_POST['edit_role'];
    $password = $_POST['edit_password'];

    $update_sql = "UPDATE users SET name='$name', email='$email', role='$role'";
    if(!empty($password)){
        $hashed_password = password_hash($password,PASSWORD_DEFAULT);
        $update_sql .= ", password='$hashed_password'";
    }
    $update_sql .= " WHERE id=$edit_id";
    mysqli_query($conn,$update_sql);
    $success = "User updated successfully!";
}

// Fetch all users
$users_res = mysqli_query($conn,"SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Users</title>
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f1f5f9; color:#111827; margin:0; }
nav{background:#4A00E0;color:#fff;padding:16px;display:flex;justify-content:space-between;align-items:center;}
nav a{color:#fff;text-decoration:none;margin-left:12px;}
.container{padding:24px;}
h1,h2{margin-bottom:24px;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 18px rgba(0,0,0,0.1);}
table th, table td{padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;}
table th{background:#4A00E0;color:#fff;}
.action-btn{padding:6px 12px;border:none;border-radius:6px;color:#fff;cursor:pointer;transition:0.3s;text-decoration:none;}
.edit-btn{background:#2e7d32;}
.edit-btn:hover{background:#1b4b1b;}
.delete-btn{background:#c53030;}
.delete-btn:hover{background:#9b1c1c;}
form input, form select{width:100%; padding:10px; margin-bottom:10px; border-radius:6px; border:1px solid #ccc;}
form button{padding:10px 15px; border:none; border-radius:6px; background:#4A00E0; color:#fff; cursor:pointer; transition:0.3s;}
form button:hover{background:#8E2DE2;}
.message{margin-bottom:12px; font-size:14px;}
.error{color:#c53030;}
.success{color:#2e7d32;}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;}
.modal-content{background:#fff;padding:24px;border-radius:12px;min-width:300px;position:relative;}
.modal-content h2{margin-top:0;}
.modal-content .close{position:absolute;top:12px;right:12px;font-size:18px;cursor:pointer;}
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
    <h1>All Users</h1>

    <?php if($error) echo "<div class='message error'>$error</div>"; ?>
    <?php if($success) echo "<div class='message success'>$success</div>"; ?>

    <!-- Add New User Form -->
    <h2>Add New User</h2>
    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin</option>
            <option value="team">Team</option>
            <option value="freelancer">Freelancer</option>
        </select>
        <button type="submit" name="add_user">Add User</button>
    </form>

    <!-- Users Table -->
    <h2>Existing Users</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created At</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($users_res)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo $row['role']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <a class="action-btn edit-btn" href="#" onclick="openEditModal(<?php echo $row['id']; ?>,'<?php echo htmlspecialchars($row['name']); ?>','<?php echo htmlspecialchars($row['email']); ?>','<?php echo $row['role']; ?>')">Edit</a>
                        <a class="action-btn delete-btn" href="?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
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
        <h2>Edit User</h2>
        <form method="POST" action="">
            <input type="hidden" name="edit_id" id="edit_id">
            <input type="text" name="edit_name" id="edit_name" placeholder="Full Name" required>
            <input type="email" name="edit_email" id="edit_email" placeholder="Email" required>
            <input type="password" name="edit_password" id="edit_password" placeholder="Leave blank to keep current password">
            <select name="edit_role" id="edit_role" required>
                <option value="admin">Admin</option>
                <option value="team">Team</option>
                <option value="freelancer">Freelancer</option>
            </select>
            <button type="submit" name="edit_user">Update User</button>
        </form>
    </div>
</div>

<script>
function openEditModal(id,name,email,role){
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_role').value = role;
    document.getElementById('edit_password').value = '';
    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal(){
    document.getElementById('editModal').style.display = 'none';
}

// Close modal on clicking outside
window.onclick = function(e){
    if(e.target == document.getElementById('editModal')){
        closeEditModal();
    }
}
</script>

</body>
</html>
