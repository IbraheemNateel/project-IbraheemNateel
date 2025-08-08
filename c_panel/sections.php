<?php include('header.php');   ?>

<div class="main">
    <div class="select">
        <a href="section-insert.php">إضافة قسم</a>
        <table>
            <thead>
                <tr>
                    <th>الرقم التسلسلي</th>
                    <th>صورة القسم </th>
                    <th>عنوان القسم</th>
                    <th> تفاصيل القسم</th>
                    <th>رقم الصندوق</th>
                    <th> العمليات</th>
                </tr>

            </thead>
            <tbody>

                <?php
                $sql = "select * from `sections`";
                $res = mysqli_query($connection, $sql);
                if ($res) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $image = $row['image'];
                        $title = $row['title'];
                        $details = $row['details'];
                        $classe = $row['class-bg'];
                ?>
                        <tr>
                            <th><?php echo $row['id'];   ?></th>
                            <td>
                                <img src="<?php echo "uploads/" . $row['image'];   ?> " alt="" width="70" height="70">
                            </td>
                            <td><?php echo $row['title'];   ?></td>
                            <td class="details-td-sections" style="width: 200px;"><?php echo $row['details'];   ?></td>
                            <td><?php echo $row['class-bg'];   ?></td>
                            <td class="operation">

                                <a href="section-update.php?updateid=<?php echo $row['id'];   ?>" class="a-oprat">تعديل</a>
                                <a href="section-delete.php?deleteid=<?php echo $row['id'];   ?>" class="a-oprat">حذف</a>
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