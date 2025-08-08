<?php include('header.php');



$id = $_GET['updateid'];

// جلب بيانات المستخدم الحالي
$sql = "SELECT * FROM `main` WHERE id = $id";
$res = mysqli_query($connection, $sql);
$row = mysqli_fetch_assoc($res);
$image_logo = $row["image-logo"];
$image_bg = $row["image-bg"];
$title    = $row['address'];
$details = $row["detail"];

if (isset($_POST['submit'])) {

    $image_logo = $_FILES['image-logo']['name'];
    $image_bg = $_FILES['image-bg']['name'];
    $title = $_POST['address'];
    $details = $_POST['detail'];


 

            $sql = "UPDATE `main` SET `image-logo`='$image_logo',`image-bg`='$image_bg', `address`='$title', `detail`='$details' WHERE id=$id";
            $res = mysqli_query($connection, $sql);
            if ($res) {
                move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $_FILES['image']['name']);
                header("location:main-bg.php");
            }
        }
    

?>

<div class="main">
    <div class="register-mid">

        <form method="post" enctype="multipart/form-data">

            <div class="input-box">
                <span><i class="fa  fa-picture-o"></i></span>
                <input type="file" name="image-logo" placeholder="أدخل صورة  الشعار " id="">


            </div>
            <div class="input-box">
                <span><i class="fa  fa-picture-o"></i></span>
                <input type="file" name="image-bg" placeholder="أدخل صورة للخلفية " id="">


            </div>
            <div class="input-box">
                <span><i class="fa fa-address-card-o"></i></span>
                <input type="text" name="address" value="<?php echo $row['address'];  ?>" placeholder=" أدخل اسم المدرسة" id="">

            </div>
            <div class="input-box">
                <span><i class="fa fa-info-circle"></i></span>
                <textarea name="detail" value="" placeholder=" " style="width:100%;height:200px;font-size: 20px;color: #333333a6;text-indent: 30px;padding:10px 0;"><?php echo $row['detail'];  ?></textarea>

            </div>

            <div class="button-box">

                <button type="submit" name="submit" style="border-radius: 8px;"> تعديل </button>

            </div>


        </form>
    </div>
</div>

<?php include('footer.php');   ?>