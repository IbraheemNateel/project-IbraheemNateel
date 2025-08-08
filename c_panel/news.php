<?php include('header.php');   ?>

<div class="main">
    <div class="select">
        <a href="news-insert.php">إضافة خبر</a>
        <table>
            <thead>
                <tr>
                    <th>الرقم التسلسلي</th>
                    <th> صورة الخبر</th>
                    <th>قسم الخبر</th>
                    <th> تاريخ الخبر</th>
                    <th>عنوان الخبر</th>
                    <th>تفاصيل الخبر</th>
                    <th> العمليات</th>
                </tr>

            </thead>
            <tbody>

                <?php
                $sql = "select * from `news`";
                $res = mysqli_query($connection, $sql);
                if ($res) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $image = $row['image'];
                        $section = $row['section'];
                        $date = $row['date'];
                        $title = $row['title'];
                        $details = $row['details'];

                ?>
                        <tr>
                            <th><?php echo $row['id'];   ?></th>
                            <td>
                                <img src="<?php echo "uploads/" . $row['image'];   ?> " alt="" width="70" height="70">
                            </td>
                            <td><?php echo $row['section'];   ?></td>
                            <td><?php echo $row['date'];   ?></td>
                            <td><?php echo $row['title'];   ?></td>
                            <td class="details-td-sections" style="width: 200px;"><?php echo $row['details'];   ?></td>
                            <td class="operation">
                                <a href="news-update.php?updateid=<?php echo $row['id'];   ?>" class="a-oprat">تعديل</a>
                                <a href="news-delete.php?deleteid=<?php echo $row['id'];   ?>" class="a-oprat">حذف</a>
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