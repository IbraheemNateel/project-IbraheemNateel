<?php include('header.php');



$id = $_GET['updateid'];

// جلب بيانات المستخدم الحالي
$sql = "SELECT * FROM `sections` WHERE id = $id";
$res = mysqli_query($connection, $sql);
$row = mysqli_fetch_assoc($res);
$image = $row["image"];
$title    = $row['title'];
$details = $row["details"];
$classe = $row["class-bg"];
if (isset($_POST['submit'])) {

    $image = $_FILES['image']['name'];
    $title = $_POST['title'];
    $details = $_POST['details'];
    $classe = $_POST['class-bg'];

   


            $sql = "UPDATE `sections` SET `image`='$image', `title`='$title', `details`='$details' , `class-bg`='$classe' WHERE id=$id";
            $res = mysqli_query($connection, $sql);
            if ($res) {
                move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $_FILES['image']['name']);
                header("location:sections.php");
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
                <input type="text" name="title" value="<?php echo $row['title'];  ?>" placeholder=" أدخل عنوان القسم" id="">

            </div>
            <div class="input-box">
                <span><i class="fa fa-info-circle"></i></span>
                <textarea name="details" value="" placeholder=" " style="width:100%;height:200px;font-size: 20px;color: #333333a6;text-indent: 30px;padding:10px 0;"><?php echo $row['details'];  ?></textarea>

            </div>
            <div class="input-box">
                <span><i class="fa fa-info"></i></span>
                <input type="text" name="class-bg" value="<?php echo $row['class-bg'];  ?>" placeholder=" أدخل رقم  الصندوق" id="">

            </div>
            <div class="button-box">

                <button type="submit" name="submit" style="border-radius: 8px;"> تعديل </button>

            </div>


        </form>
    </div>
</div>

<?php include('footer.php');   ?>