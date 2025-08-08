<?php include('header.php');   ?>

<div class="main">
    <div class="select">
        <a href="aim-insert.php">إضافة هدف</a>
        <table>
            <thead>
                <tr>
                    <th>الرقم التسلسلي</th>
                    <th> صورة الهدف</th>
                    <th>الرقم الخاص بالهدف</th>
                    <th> عنوان الهدف</th>
                    <th>العمليات</th>
                </tr>

            </thead>
            <tbody>

                <?php
                $sql = "select * from `aims`";
                $res = mysqli_query($connection, $sql);
                if ($res) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $image = $row['image'];
                        $number = $row['num'];
                        $title = $row['title'];

                ?>
                        <tr>
                            <th><?php echo $row['id'];   ?></th>
                            <td>
                                <img src="<?php echo "uploads/" . $row['image'];   ?> " alt="" width="70" height="70">
                            </td>
                            <td><?php echo $row['num'];   ?></td>
                            <td><?php echo $row['title'];   ?></td>
                            <td class="operation">
                                <a href="aim-update.php?updateid=<?php echo $row['id'];   ?>" class="a-oprat">تعديل</a>
                                <a href="aim-delete.php?deleteid=<?php echo $row['id'];   ?>" class="a-oprat">حذف</a>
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