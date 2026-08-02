<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Account</title>
<link rel="stylesheet" href="signup_style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="signup-card">
    <h1>Create Account</h1>
    <p class="subtitle">Get started with your free account</p>

    <button type="button" class="btn-social btn-google">
        <i class="fa-brands fa-google"></i> Login via Gmail
    </button>

    <button type="button" class="btn-social btn-facebook">
        <i class="fa-brands fa-facebook-f"></i> Login via facebook
    </button>

    <div class="divider"><span>OR</span></div>

    <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST">

        <div class="input-group">
            <span class="input-icon"><i class="fa-solid fa-user"></i></span>
            <input type="text" name="username" placeholder="Full name" required>
        </div>

        <div class="input-group">
            <span class="input-icon"><i class="fa-solid fa-envelope"></i></span>
            <input type="email" name="email" placeholder="Email address" required>
        </div>

        <div class="input-group">
            <span class="input-icon"><i class="fa-solid fa-phone"></i></span>
            <input type="text" name="phone" placeholder="Phone number" required>
        </div>

        <div class="input-group">
            <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
            <input type="password" name="password" placeholder="Create password" required>
        </div>

        <div class="input-group">
            <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
            <input type="password" name="confirm_password" placeholder="Confirm password" required>
        </div>

        <button type="submit" name="create_account" class="btn-primary">Create Account</button>

        <p class="login-link">Have an account? <a href="../login_system/login.php">Log In</a></p>
    </form>
</div>

<?php
    $connection = mysqli_connect('localhost','root','','signup');
    if(isset($_POST['create_account'])){
        $name = mysqli_real_escape_string($connection, $_POST['username']);
        $email = mysqli_real_escape_string($connection, $_POST['email']);
        $phone = mysqli_real_escape_string($connection, $_POST['phone']);
        $pass = mysqli_real_escape_string($connection, $_POST['password']);
        $cpass = mysqli_real_escape_string($connection, $_POST['confirm_password']);

        $encrypt_pass = password_hash($pass, PASSWORD_BCRYPT);
        $encrypt_cpass = password_hash($cpass, PASSWORD_BCRYPT);

        $email_query = "SELECT * FROM registration WHERE email = '$email'";
        $query_result = mysqli_query($connection, $email_query);
        $email_count = mysqli_num_rows($query_result);
        if($email_count > 0){
            ?>
                <script>alert('email already exists, registration unsuccessfull')</script>
            <?php
        }
        else{
            if($pass === $cpass){
                $save_data_query = "INSERT INTO registration (username, email, phone, createpass, confirmpass) VALUES ('$name','$email','$phone','$encrypt_pass','$encrypt_cpass')";
                $save_data = mysqli_query($connection, $save_data_query);
                if($save_data){
                    ?>
                    <script>alert('User registration successfull')</script>
                    <?php
                }
                else{
                    ?>
                    <script>alert('registration unsuccessfull')</script>
                    <?php
                }
            }
            else{
                ?>
                <script>alert('password not matching, registration unsuccessfull')</script>
            <?php
            }
        }
    }
?>

</body>
</html>