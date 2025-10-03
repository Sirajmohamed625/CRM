<?php
session_start();
include 'db.php';

$error = "";

// If form submitted
if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Fetch user
    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if($result && mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);

        // Verify password
        if(password_verify($password, $user['password'])){
            // Successful login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'admin'){
                header("Location: Admin/admin_dashboard.php");
            } elseif($user['role'] == 'team'){
                header("Location: Team/team_dashboard.php");
            } else {
                header("Location: Freelancer/freelancer_dashboard.php");
            }
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>CRM Login</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

    body {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;

        /* Background Image + Overlay */
        background: 
            linear-gradient(rgba(15, 23, 42, 0.85), rgba(11, 18, 32, 0.85)), 
            url('image/login.jpg') no-repeat center center / cover;
    }

    .login-container {
        background: #ffffffee;
        padding: 36px 40px;
        border-radius: 14px;
        box-shadow: 0 18px 50px rgba(2,6,23,0.6);
        width: 380px;
        text-align: center;
        backdrop-filter: blur(6px);
    }

    .brand {
        display: flex; align-items: center; gap: 12px; justify-content: center; margin-bottom: 18px;
    }
    .logo {
        width: 44px; height: 44px; border-radius: 10px; 
        background: linear-gradient(45deg,#4A00E0,#8E2DE2);
        box-shadow: 0 6px 18px rgba(138,43,226,0.25);
    }
    h2 { color: #1f1144; font-size: 24px; margin-bottom: 8px; }
    p.subtitle { color: #4b5563; margin-bottom: 18px; font-size: 13px; }

    .input {
        width: 100%; padding: 12px 14px; margin: 8px 0; border-radius: 10px; 
        border: 1px solid #e6e6f0;
        font-size: 15px; outline: none;
    }
    .input:focus { 
        box-shadow: 0 4px 14px rgba(74,0,224,0.08); 
        border-color: #8e2de2; 
    }

    .btn {
        width: 100%; padding: 12px; margin-top: 12px; border: none; border-radius: 10px;
        background: linear-gradient(90deg, #4A00E0, #8E2DE2); 
        color: #fff; font-size: 16px; cursor: pointer;
        box-shadow: 0 8px 18px rgba(142,45,226,0.18);
    }
    .btn:hover { transform: translateY(-1px); }

    .error {
        background: #fff5f6; color: #c53030; border: 1px solid #f8d7da;
        padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; font-size: 14px;
        display: inline-block; width: 100%; text-align: left;
    }

    .help { margin-top: 10px; font-size: 13px; color: #6b7280; }

    @media (max-width:420px){
        .login-container { width: 92%; padding: 24px; }
    }
</style>
</head>
<body>
    <div class="login-container" role="main" aria-labelledby="loginHeading">
        <div class="brand">
            <div class="logo" aria-hidden="true"></div>
            <div style="text-align:left">
                <div style="font-weight:700; color:#111827"> CRM</div>
            </div>
        </div>

        <h2 id="loginHeading">Welcome back</h2>
        <p class="subtitle">Sign in to your account</p>

        <!-- Error message -->
        <?php if(!empty($error)): ?>
            <div class="error" role="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="" novalidate>
            <input class="input" type="email" name="email" placeholder="Email" required autocomplete="email" />
            <input class="input" type="password" name="password" placeholder="Password" required autocomplete="current-password" />
            <button class="btn" type="submit" name="login">Sign In</button>
        </form>
    </div>
</body>
</html>
