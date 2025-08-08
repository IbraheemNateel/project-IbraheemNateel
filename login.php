<?php include('header.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM `users` WHERE `username` = '$username' and `password` = '$password' ";
    $res = mysqli_query($connection, $sql);
    if ($res) {
        $num = mysqli_num_rows($res);
        if ($num>0) {
            session_start();
            $_SESSION['username']=$username;
            header('location:c_panel/admin.php');
        } else {
            echo "<p class='alert' style='color: #fff; 
                        text-align:center;
                        background-color:red;
                        
                        '> خطأ في اسم المستخدم أو كلمة المرور</p>";
        }
    }
}


?>
<div class="mid">
    <a href="index.php" class="back">الرئيسية</a>
    <form method="post">
        <img src="images/Basic_Ui__28186_29.jpg" alt="">
        <div class="input-box">
            <span><i class="fa fa-user"></i></span>
            <input type="text" placeholder="اسم المستخدم" name="username" id="">

        </div>

        <div class="input-box">
            <span><i class="fa fa-key"></i></span>
            <input type="password" placeholder="كلمة المرور" name="password" id="">

        </div>
        <div class="button-box">
            <span><i class="fa fa-sign-in"></i></span>
            <button type="submit">تسجيل الدخول</button>

        </div>

        <div class="qustion">
            <p>هل لديك حساب ؟</p>
            <a href="register.php">نسجيل جديد</a>
        </div>


    </form>
</div>



<?php include('footer.php'); ?>