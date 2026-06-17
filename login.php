 <?php
 require_once 'database.php';
 session_start();
require_once 'index.html';

$email = $password ="";
$emailErr = $passwordErr = "";

if(isset($_POST["Login"])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = "SELECT u.*, r.role_name 
              FROM users u
              JOIN role r ON u.role_id = r.role_id
              WHERE u.email = '$email' AND u.status = 1";
    $result = mysqli_query($conn, $check);
    $user = mysqli_fetch_array($result);        

if($user){

        if(password_verify($password, $user['password'])){
            // STORE SESSION
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['username']  = $user['username'];
            // $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['role_name'] = $user['role_name'];


            if ($user['role_name'] == 'Admin' || $user['role_name'] == 'Super Admin') {
               echo "<script>window.location.href='admin_index.php';</script>";
                exit;
            } else {
                echo "<script>window.location.href='user_home.php';</script>";
                exit;
            }

        } else {
            $passwordErr = "Password does not match";
        }

    } else {
        $emailErr = "Email not found or inactive";
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./styles/login.css">
    <style>
        .error{
            color:red;
        }
    </style>
</head>
<body>
    <form method="POST" action="<?php  echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
         <!-- <h3>
            Login Form
         </h3> -->
        <div class="loginmain">
           
            <div class="login_form">
                <label for="">Email:</label>
                <input type="text" placeholder="Enter the Email" id="Email" name="email" value='<?php echo $email  ?>' required>
                <span class="error"><?php echo $emailErr ?></span>
            </div>
        <div class="login_form">
            <label for="">Password:</label>
            <input type="password" placeholder="Enter the Password" id="password" name="password"  autocomplete="password" required>
            <span class="error"><?php echo $passwordErr ?></span>
            
        </div>
        <button name="Login" class="btn_login" >Login</button>

        <div class="login_form">
            <span>Register <a href="register.php">Click here</a></span>

        </div>
        </div>
    </form>
</body>
</html> 