<?php include('header.php');



$id = $_GET['updateid'];

// جلب بيانات المستخدم الحالي
$sql = "SELECT * FROM `says` WHERE id = $id";
$res = mysqli_query($connection, $sql);
$row = mysqli_fetch_assoc($res);
$image = $row["image"];
$title    = $row['title'];
$details = $row["details"];
$date = $row["date"];
$place = $row["place"];
if (isset($_POST['submit'])) {

    $image = $_FILES['image']['name'];
    $title = $_POST['title'];
    $details = $_POST['details'];
    $date = $_POST['date'];
    $place = $_POST['place'];

   


            $sql = "UPDATE `says` SET `image`='$image', `title`='$title', `details`='$details' , `date`='$date', `place`='$place' WHERE id=$id";
            $res = mysqli_query($connection, $sql);
            if ($res) {
                move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $_FILES['image']['name']);
                header("location:says.php");
            }
        }
    

?>

<div class="main">
    <div class="register-mid">

        <form method="post" enctype="multipart/form-data">

            <div class="input-box">
                <span><i class="fa  fa-picture-o"></i></span>
                <input type="file" name="image" placeholder="أدخل صور للقائل " id="">

            </div>
            <div class="input-box">
                <span><i class="fa fa-address-card-o"></i></span>
                <input type="text" value="<?php echo $row['title'];  ?>" name="title" placeholder=" أدخل عنوان القول" id="">

            </div>
            <div class="input-box">
                <span><i class="fa fa-info-circle"></i></span>
                <textarea name="details" value="<?php echo $row['details'];  ?>" placeholder=" " style="width:100%;height:200px;font-size: 20px;color: #333333a6;text-indent: 30px;padding:10px 0;">أدخل تفاصيل القول</textarea>

            </div>
            <div class="input-box">
                <span><i class="fa fa-info"></i></span>
                <input type="text" value="<?php echo $row['date'];  ?>" name="date" placeholder=" أدخل تاريخ  القول" id="">

            </div>
            <div class="input-box">
                <span><i class="fa fa-info"></i></span>
                <input type="text" value="<?php echo $row['place'];  ?>" name="place" placeholder=" أدخل مكان  القائل" id="">

            </div>
            <div class="button-box">

                <button type="submit" name="submit" style="border-radius: 8px;"> تعديل</button>

            </div>


        </form>
    </div>
</div>

<?php include('footer.php');   ?>