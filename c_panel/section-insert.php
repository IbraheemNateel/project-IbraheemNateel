<?php include('header.php');

if (isset($_POST['submit'])) {

    $image = $_FILES['image']['name'];
    $title = $_POST['title'];
    $details = $_POST['details'];
    $classe = $_POST['class-bg'];

    $sqlImage = "SELECT * FROM sections WHERE `image` = '$image' ";
    $selectImage = mysqli_query($connection, $sqlImage);
    if ($selectImage) {
        $num = mysqli_num_rows($selectImage);
        if ($num > 0) {
            echo  "<p class='alert' style='color: #fff; 
                        text-align:center;
                        background-color:red;
                        
                        '> هذه الصورة مستخدمة بالفعل </p>";
        } else {


            $sql = "INSERT INTO `sections` (`image` , `title` , `details` , `class-bg`) VALUES ('$image','$title','$details','$classe')";
            $res = mysqli_query($connection, $sql);
            if ($res) {
                move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $_FILES['image']['name']);
                header("location:sections.php");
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
                <input type="file" name="image" placeholder="أدخل صور للقسم " id="">

            </div>
            <div class="input-box">
                <span><i class="fa fa-address-card-o"></i></span>
                <input type="text" name="title" placeholder=" أدخل عنوان القسم" id="">

            </div>
            <div class="input-box">
                <span><i class="fa fa-info-circle"></i></span>
                <textarea name="details" placeholder=" " style="width:100%;height:200px;font-size: 20px;color: #333333a6;text-indent: 30px;padding:10px 0;">أدخل تفاصيل القسم</textarea>

            </div>
            <div class="input-box">
                <span><i class="fa fa-info"></i></span>
                <input type="text" name="class-bg" placeholder=" أدخل رقم  الصندوق" id="">

            </div>
            <div class="button-box">

                <button type="submit" name="submit" style="border-radius: 8px;">اضافة قسم جديد</button>

            </div>


        </form>
    </div>
</div>

<?php include('footer.php');   ?>