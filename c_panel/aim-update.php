<?php include('header.php');



$id = $_GET['updateid'];

// جلب بيانات المستخدم الحالي
$sql = "SELECT * FROM `aims` WHERE id = $id";
$res = mysqli_query($connection, $sql);
$row = mysqli_fetch_assoc($res);
$image = $row["image"];
$number    = $row['num'];
$title = $row["title"];

if (isset($_POST['submit'])) {

    $image = $_FILES['image']['name'];
    $number = $_POST['num'];
    $title = $_POST['title'];
    



            $sql = "UPDATE `aims` SET `image`='$image', `num`='$number', `title`='$title'  WHERE id = $id";
            $res = mysqli_query($connection, $sql);
            if ($res) {
                move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $_FILES['image']['name']);
                header("location:aims.php");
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
                <span><i class="fa fa-address-card-o"></i></span>
                <input type="text" name="num" value="<?php echo $row['num'];  ?>" placeholder=" أدخل عنوان القسم" id="">

            </div>

            <div class="input-box">
                <span><i class="fa fa-info"></i></span>
                <input type="text" name="title" value="<?php echo $row['title'];  ?>" placeholder=" أدخل عنوان  الهدف" id="">

            </div>
            <div class="button-box">

                <button type="submit" name="submit" style="border-radius: 8px;"> تعديل </button>

            </div>


        </form>
    </div>
</div>

<?php include('footer.php');   ?>