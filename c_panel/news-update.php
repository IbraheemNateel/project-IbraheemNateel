<?php include('header.php');



$id = $_GET['updateid'];

// جلب بيانات المستخدم الحالي
$sql = "SELECT * FROM `news` WHERE id = $id";
$res = mysqli_query($connection, $sql);
$row = mysqli_fetch_assoc($res);
$image   = $row["image"];
$section = $row["section"];
$date    = $row["date"];
$title   = $row["title"];
$details = $row["details"];

if (isset($_POST['submit'])) {

    $image   = $_FILES['image']['name'];
    $section = $_POST['section'];
    $date    = $_POST['date'];
    $title   = $_POST['title'];
    $details = $_POST['details'];

   


            $sql = "UPDATE `news` SET `image`='$image', `section`='$section', `date`='$date', `title`='$title', `details`='$details'  WHERE id=$id";
            $res = mysqli_query($connection, $sql);
            if ($res) {
                move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $_FILES['image']['name']);
                header("location:news.php");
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
                <span><i class="fa fa-info"></i></span>
                <input type="text" name="section" value="<?php echo $row['section'];  ?> " placeholder=" أدخل قسم الخبر " id="">

            </div>
            <div class=" input-box">
                <span><i class="fa fa-info"></i></span>
                <input type="text" name="date" value="<?php echo $row['date'];  ?>" placeholder=" أدخل تاريخ الخبر " id="">

            </div>
            <div class=" input-box">
                <span><i class="fa fa-address-card-o"></i></span>
                <input type="text" name="title" value="<?php echo $row['title'];  ?>" placeholder=" أدخل عنوان الخبر" id="">

            </div>
            <div class="input-box">
                <span><i class="fa fa-info-circle"></i></span>
                <textarea name="details" value="<?php echo $row['details'];  ?> " placeholder=" أدخل تفاصيل الخبر" style=" width:100%;height:200px;font-size: 20px;color: #333333a6;text-indent: 30px;padding:10px 0;">أدخل تفاصيل القسم</textarea>

            </div>

            <div class="button-box">

                <button type="submit" name="submit" style="border-radius: 8px;">تعديل</button>

            </div>


        </form>
    </div>
</div>

<?php include('footer.php');   ?>