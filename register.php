<?php
session_start();
include 'db.php';

$error = "";
$success = "";

if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role']; // admin, team, freelancer

    if($password !== $confirm_password){
        $error = "Passwords do not match.";
    } elseif(!in_array($role, ['admin','team','freelancer'])){
        $error = "Invalid role selected.";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if(mysqli_num_rows($check) > 0){
            $error = "Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (name,email,password,role,created_at)
                    VALUES ('$name','$email','$hashed_password','$role',NOW())";
            if(mysqli_query($conn, $sql)){
                $success = "Registration successful! You can now <a href='index.php'>login</a>.";
            } else {
                $error = "Database error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRM Temporary Registration</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body{height:100vh;display:flex;justify-content:center;align-items:center;background:linear-gradient(135deg,#0f172a,#0b1220);}
.container{background:#fff;padding:36px 40px;border-radius:14px;box-shadow:0 18px 50px rgba(2,6,23,0.6);width:380px;text-align:center;}
h2{color:#4A00E0;margin-bottom:20px;}
input,select{width:100%;padding:12px 14px;margin:8px 0;border-radius:8px;border:1px solid #ccc;font-size:15px;}
input:focus,select:focus{border-color:#8E2DE2;outline:none;}
button{width:100%;padding:12px;margin-top:12px;border:none;border-radius:8px;background:#4A00E0;color:#fff;font-size:16px;cursor:pointer;transition:background 0.3s;}
button:hover{background:#8E2DE2;}
.message{margin-bottom:12px;font-size:14px;}
.error{color:#c53030;}
.success{color:#2e7d32;}
</style>
</head>
<body>
<div class="container">
    <h2>Temporary Registration</h2>

    <?php if($error) echo "<div class='message error'>$error</div>"; ?>
    <?php if($success) echo "<div class='message success'>$success</div>"; ?>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin </option>
            <option value="team">Team</option>
            <option value="freelancer">Freelancer</option>
        </select>
        <button type="submit" name="register">Register</button>
    </form>

    <p style="margin-top:12px; font-size:13px;">
        Already have an account? <a href="index.php">Login here</a>
    </p>
</div>
</body>
</html>
