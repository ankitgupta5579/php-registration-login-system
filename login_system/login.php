<?php
    session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="login_style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="signup-card">
    <h1>Login</h1>
    <p class="subtitle">Welcome back, please login to your account</p>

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
            <input type="email" name="email" placeholder="Email ID" required>
        </div>

        <div class="input-group">
            <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
            <input type="password" name="password" placeholder="Enter password" required>
        </div>

        <button type="submit" name="login" class="btn-primary">Login Now</button>

        <p class="login-link">Don't have an account? <a href="../signup/signup.php">Sign Up Here</a></p>
    </form>
</div>

<?php
    $connection = mysqli_connect('localhost','root','','signup');
    if(isset($_POST['login'])){
        $email = $_POST['email'];
        $email = mysqli_real_escape_string($connection, $email);
        $password = $_POST['password'];
        $email_search = "SELECT * FROM registration WHERE email = '$email'";
        $email_query = mysqli_query($connection, $email_search);

        $email_count = mysqli_num_rows($email_query);
        if($email_count){
            $email_pass = mysqli_fetch_assoc($email_query);
            $_SESSION['username'] = $email_pass['username'];
            $db_pass = $email_pass['createpass'];
            $pass_decode = password_verify($password, $db_pass);
            if($pass_decode){
                ?>
                <script>
                alert('Login successfull')
                window.location.href = "../demo_webpage/webpage.php";
                </script>
                <?php
            }else{
                ?>
                <script>alert('Password incorrect')</script>
                <?php
            }
        }
        else{
            ?>
                <script>alert('invalid email')</script>
                <?php
        }
    }
?>

</body>
</html>