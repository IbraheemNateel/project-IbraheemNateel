<?php include('header.php');
session_start();
if (!isset($_SESSION['username'])) {
    header('location:../login.php');
}


?>

    <div class="main">
        <h1>
            أهلا بك يا
            <span><?php echo $_SESSION['username']   ?></span>
        </h1>
    </div>


<?php include('footer.php');  ?>