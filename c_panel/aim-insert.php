<?php include('header.php');

if (isset($_POST['submit'])) {

    $image = $_FILES['image']['name'];
    $number = $_POST['num'];
    $title = $_POST['title'];


    $sqlImage = "SELECT * FROM aims WHERE `image` = '$image' ";
    $selectImage = mysqli_query($connection, $sqlImage);
    if ($selectImage) {
        $num = mysqli_num_rows($selectImage);
        if ($num > 0) {
            echo  "<p class='alert' style='color: #fff; 
                        text-align:center;
                        background-color:red;
                        
                        '> هذه الصورة مستخدمة بالفعل </p>";
        } else {


            $sql = "INSERT INTO `aims` (`image` , `num` , `title` ) VALUES ('$image','$number','$title')";
            $res = mysqli_query($connection, $sql);
            if ($res) {
                move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $_FILES['image']['name']);
                header("location:aims.php");
            }
        }
    }
}

?>

<div class="main">
    <div class="register-mid">

        <form method="post" enctype="multipart/form-data">

            <div class="input-box">
                <span><i class="fa  fa-picture-o"></i></span>
                <input type="file" name="image" placeholder="أدخل صور للهدف " id="">

            </div>
            <div class="input-box">
                <span><i class="fa fa-info"></i></span>
                <input type="text" name="num" placeholder=" أدخل الرقم  الخاص بالهدف" id="">

            </div>
            <div class="input-box">
                <span><i class="fa fa-address-card-o"></i></span>
                <input type="text" name="title" placeholder=" أدخل عنوان للهدف" id="">

            </div>


            <div class="button-box">

                <button type="submit" name="submit" style="border-radius: 8px;">اضافة هدف جديد</button>

            </div>


        </form>
    </div>
</div>

<?php include('footer.php');   ?>