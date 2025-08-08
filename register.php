<?php
include('header.php');
include('conn.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];
    $errors   = [];

    

    if (empty($errors)) {
        // تشفير كلمة المرور
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        //فحص اذا ما كان اسم المستخدم موجود في قاعدة البيانات أم لا لتفادي التكرار
        $sqlSelectUserName = "SELECT * FROM users WHERE username = '$username' ";
        $selectUserName = mysqli_query($connection, $sqlSelectUserName);
        if ($selectUserName) {
            $num = mysqli_num_rows($selectUserName);
            if ($num > 0) {
                echo  "<p class='alert' style='color: #fff; 
                        text-align:center;
                        background-color:red;
                        
                        '> اسم المستخدم هذا مستخدم بالفعل</p>";
            } else {
                // التحقق من الحقول
                if (empty($username) || empty($email) || empty($password)) {
                    echo  "<p class='alert' style='color: #fff; 
                        text-align:center;
                        background-color:red;
                        
                        '>  يرجى ملء جميع الحقول.   </p>";
                }else{
                    // التحقق من صحة البريد الإلكتروني
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        echo  "<p class='alert' style='color: #fff; 
                        text-align:center;
                        background-color:red;
                        
                        '>  البريد الإلكتروني غير صالح.   </p>";
                    }else{

                        // إدخال المستخدم في قاعدة البيانات
                        $sql = "INSERT INTO `users` ( `username`, `email`, `password`) VALUES ( '$username', '$email', '$password')";
                        $res = mysqli_query($connection, $sql);
                        if ($res) {
                            echo "<p class='alert' style='color: #fff; 
                        text-align:center;
                        background-color:gray;
                        
                        '>تم التسجيل بنجاح!</p>";
                            header('location:login.php');
                        } else {
                            foreach ($errors as $error) {
                                echo "<p style='color: red;'>$error</p>";
                            }
                        }
                    }
                }
            }
        }
    }
}



?>


<div class="register-mid">
    <a href="index.php" class="back">الرئيسية</a>
    <form method="post">
        <img src="images/Basic_Ui__28186_29.jpg" alt="">
        <div class="input-box">
            <span><i class="fa fa-user"></i></span>
            <input type="text" name="username" placeholder="اسم المستخدم" id="">

        </div>
        <div class="input-box">
            <span><i class="fa fa-envelope-o"></i></span>
            <input type="email" name="email" placeholder=" الإيميل" id="">

        </div>
        <div class="input-box">
            <span><i class="fa fa-key"></i></span>
            <input type="password" name="password" id="password" placeholder="كلمة المرور" id="">

        </div>
        <div class="button-box">
            <span><i class="fa fa-sign-in"></i></span>
            <button type="submit">تسجيل جديد</button>

        </div>


    </form>
</div>

<!-- هنا القوة و الضعف -->
<script src="js/jquery.passwordstrength.js"></script>
<?php include('footer.php'); ?>