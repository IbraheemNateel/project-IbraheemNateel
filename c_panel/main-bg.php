<?php include('header.php');   ?>

<div class="main">
    <div class="select">
        <a href="#">تعديل الواجهة</a>
        <table>
            <thead>
                <tr>
                    <th>صورة الشعار </th>
                    <th>صورة الخلفية </th>
                    <th>اسم المدرسة</th>
                    <th> نبذه تعريفية عن المدرسة</th>
                    <th> العمليات</th>
                </tr>

            </thead>
            <tbody>

                <?php
                $sql = "select * from `main`";
                $res = mysqli_query($connection, $sql);
                if ($res) {
                    while ($row = mysqli_fetch_assoc($res)) {

                        $image_logo = $row['image-logo'];
                        $image_bg = $row['image-bg'];
                        $title = $row['address'];
                        $details = $row['detail'];

                ?>
                        <tr>
                            <td>
                                <img src="<?php echo "uploads/" . $row['image-logo'];   ?> " alt="" width="70" height="70">
                            </td>
                            <td>
                                <img src="<?php echo "uploads/" . $row['image-bg'];   ?> " alt="" width="70" height="70">
                            </td>
                            <td><?php echo $row['address'];   ?></td>
                            <td class="details-td-sections" style="width: 200px;"><?php echo $row['detail'];   ?></td>

                            <td class="operation">

                                <a href="main-update.php?updateid=<?php echo $row['id'];   ?>" class="a-oprat">تعديل</a>
                                <a href="main-delete.php?deleteid=<?php echo $row['id'];   ?>" class="a-oprat">حذف</a>
                            </td>
                        </tr>

                <?php
                    }
                }
                ?>


            </tbody>
        </table>

    </div>

</div>



<?php include('footer.php');   ?>