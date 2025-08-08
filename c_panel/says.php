<?php include('header.php');   ?>

<div class="main">
    <div class="select">
        <a href="say-insert.php">إضافة قول</a>
        <table>
            <thead>
                <tr>
                    <th>الرقم التسلسلي</th>
                    <th> صورة القائل</th>
                    <th>عنوان القول</th>
                    <th>تفاصيل القول</th>
                    <th>تفاصيل القول</th>
                    <th>موقع القائل</th>
                    <th>العمليات</th>
                </tr>

            </thead>
            <tbody>

                <?php
                $sql = "select * from `says`";
                $res = mysqli_query($connection, $sql);
                if ($res) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $image = $row['image'];
                        $title = $row['title'];
                        $details = $row['details'];
                        $date = $row['date'];
                        $place = $row['place'];
                ?>
                        <tr>
                            <th><?php echo $row['id'];   ?></th>
                            <td>
                                <img src="<?php echo "uploads/" . $row['image'];   ?> " alt="" width="70" height="70">
                            </td>
                            <td><?php echo $row['title'];   ?></td>
                            <td><?php echo $row['details'];   ?></td>
                            <td><?php echo $row['date'];   ?></td>
                            <td><?php echo $row['place'];   ?></td>

                            <td class="operation">
                                <a href="say-update.php?updateid=<?php echo $row['id'];   ?>" class="a-oprat">تعديل</a>
                                <a href="say-delete.php?deleteid=<?php echo $row['id'];   ?>" class="a-oprat">حذف</a>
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