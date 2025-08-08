<?php


include('header.php');

$id = $_GET['updateid'];

// جلب بيانات المستخدم الحالي
$sql = "SELECT * FROM `users` WHERE id = $id";
$res = mysqli_query($connection, $sql);
$row = mysqli_fetch_assoc($res);
$username = $row["username"];
$email    = $row["email"];
$password = $row["password"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];
    $errors   = [];

    // التحقق من الحقول
    if (empty($username) || empty($email) || empty($password)) {
        echo  "<p class='alert' style='color: #fff; text-align:center; background-color:red;'>يرجى ملء جميع الحقول.</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo  "<p class='alert' style='color: #fff; text-align:center; background-color:red;'>البريد الإلكتروني غير صالح.</p>";
    } else {
        // تشفير كلمة المرور
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // تنفيذ التحديث
        $sql = "UPDATE `users` SET `username`='$username', `email`='$email', `password`='$password' WHERE id=$id";
        $res = mysqli_query($connection, $sql);

        if ($res) {
            echo "<p class='alert' style='color: #fff; text-align:center; background-color:green;'>تم تعديل البيانات بنجاح!</p>";
            header('Location: users.php');
            exit;
        } else {
            echo "<p class='alert' style='color: #fff; text-align:center; background-color:red;'>حدث خطأ أثناء تعديل البيانات: " . mysqli_error($connection) . "</p>";
        }
    }
}





?>

<div class="main">
    <div class="register-mid">

        <form method="post">

            <div class="input-box">
                <span><i class="fa fa-user"></i></span>
                <input type="text" name="username"
                    value= <?php echo $username;  ?> placeholder="اسم المستخدم" id="">

            </div>
            <div class="input-box">
                <span><i class="fa fa-envelope-o"></i></span>
                <input type="email" name="email"
                    value= <?php echo $email;  ?> placeholder=" الإيميل" id="">

            </div>
            <div class="input-box">
                <span><i class="fa fa-key"></i></span>
                <input type="password" name="password"
                    value= <?php echo $password;  ?>  id="password" placeholder="كلمة المرور" id="">

            </div>
            <div class="button-box">

                <button type="submit" style="border-radius: 8px;"> تعديل </button>

            </div>


        </form>
    </div>

</div>



<?php include('footer.php');   ?>