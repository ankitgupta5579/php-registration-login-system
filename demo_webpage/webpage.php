<?php
session_start();
if(!isset($_SESSION['username'])){
    ?>
        <script>
        alert('You are logged out!')
        window.location.href = "../login_system/login.php";
        </script>
    <?php
}
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ankit Gupta</title>
<link rel="stylesheet" href="webpage_style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<header class="navbar">
    <div class="logo"><?php echo $_SESSION['username']; ?></div>
    <nav class="nav-links">
        <a href="#" class="active">Home</a>
        <a href="#">Gallery</a>
        <a href="#">Services</a>
        <a href="#">Portfolio</a>
        <a href="#">About</a>
    </nav>
    <form action="" method="POST">
        <button type="submit" name="logout" class="btn-logout">Logout</button>
    </form>
</header>

<section class="hero">

    <div class="hero-text">
        <h1>Welcome <?php echo $_SESSION['username'];?></h1>
        <div class="dots-grid"></div>
    </div>

    <div class="social-rail">
        <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" class="social-icon"><i class="fa-brands fa-twitter"></i></a>
        <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" class="social-icon"><i class="fa-brands fa-youtube"></i></a>
    </div>

</section>

</body>
</html>