<?php

require_once 'index.html';
require_once 'database.php';

$username = '';
$first_name = '';
$last_name = '';
$email = '';
$password = '';
$confirm_pass = '';
$role_id ='';

$usernameErr = '';
$first_nameErr = '';
$last_nameErr = '';
$emailErr = '';
$passwordErr = '';
$confrim_passErr = '';

if (isset($_POST['submit'])) {

    $username = $_POST['username'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_pass = $_POST['confirm_pass'];   
    $role_id = $_POST['role_id'];
    // echo"<pre>";print_r($password);echo"</pre>";


    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
//   echo"<pre>";print_r($hashedPassword);echo"</pre>";
    $errors = array();

  
    if (empty($username) || empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_pass) || empty($role_id)) {
        array_push($errors, "All fields are required");
    }

    // USERNAME VALIDATION 
    if (empty($_POST["username"])) {
        $usernameErr = "Name is required";
    } else {
        $username = test_input($_POST["username"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/", $username)) {
            $usernameErr = "*Only letters and white space allowed";
        }
    }

    // EMAIL VALIDATION 
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "*Invalid email format";
        }
    }

    // PASSWORD VALIDATION
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
        if (!preg_match($pattern, $password)) { 
            $passwordErr = "Invalid Password";
        }
    }

    // CONFIRM PASSWORD 
    if ($password !== $confirm_pass) {
        $passwordErr = "Password does not match";
    }

    // INSERT ONLY IF NO ERRORS
    if (count($errors) == 0) {

        $send = "INSERT INTO users 
                (username, first_name, last_name, email, password, role_id ) 
                VALUES 
                ('$username', '$first_name', '$last_name', '$email', '$hashedPassword','$role_id')";

        if (mysqli_query($conn, $send)) {
            header("Location: login.php");
            exit();
        } else {
            echo "Error: Registration failed. " . mysqli_error($conn);
        }
    }
}

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <link rel="stylesheet" href="./styles/register.css">
        
         <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head> 
<body>
    <section class="form_container">
        <form action="" method="POST">
            <div class="form_data">
                <label for="">User Name :</label>
                <input type="text" placeholder="Enter your Full Name" name="username">
                  <span class="error"><?php echo $usernameErr; ?></span>
            </div>
            <div class="form_data">
                <label for="">First_name :</label>
                <input type="text" placeholder="Enter your Frist Name" 
                name="first_name">
                  <span class="error"> <?php echo $first_nameErr;?> </span>
            </div>
            <div class="form_data">
                <label for="">Last_name :</label>
                <input type="text" placeholder="Enter your Last Name" name="last_name">
                   <span class="error"> <?php echo $last_nameErr;?> </span>
            </div>
            <div class="form_data">
                <label for="">Email :</label>
                <input type="text" placeholder="Enter your Email" name="email">
                    <span class="error"> <?php echo $emailErr;?> </span>
            </div>
            <div class="form_data">
                <label for="">Password :</label>
                <input type="password" placeholder="Enter the Password" name="password">
                    <span class="error"> <?php echo $passwordErr;?> </span>
            </div>
            <div class="form_data">
                <label for="">Confrim Password :</label>
                <input type="password" placeholder="Enter the Password" name="confirm_pass">
                 <span class="error"> <?php echo $confrim_passErr;?> </span>
            </div>
            <div class="form_data", id="role_data">
                <label for="Role" id="">Role :</label>
                <select name="role_id" id="">
                  <!-- <option value="">Select</option> -->
                    <?php
                     $select = "SELECT * FROM role WHERE role_id = 4";
                     $select_query = mysqli_query($conn, $select);
                    while($row=mysqli_fetch_assoc($select_query)){ ?>
 
                    <option value="<?php echo $row['role_id'];  ?>"> <?php echo $row['role_name'] ?></option>
                         <?php   } ?>
                </select>
            </div>
         
         <button type="submit" name="submit">Submit</button>

        </form>
    </section>
</body>
</html>

<script>
    $(document).ready(function(){
        $("#role_data").hide();
    })
       
    
</script>