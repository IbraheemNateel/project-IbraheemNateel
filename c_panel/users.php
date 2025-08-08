<?php include('header.php');   ?>

<div class="main">
    <div class="select">
        <a href="user-insert.php">إضافة مستخدم</a>
        <table>
            <thead>
                <tr>
                    <th>الرقم التسلسلي</th>
                    <th>اسم المستخدم</th>
                    <th>الإيميل</th>
                    <th>كلمة المرور</th>
                    <th>العمليات</th>
                </tr>

            </thead>
            <tbody>
                <?php
                $sql = "select * from `users`";
                $res = mysqli_query($connection, $sql);
                if ($res) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $username = $row['username'];
                        $email = $row['email'];
                        $password = $row['password'];

                        echo '
                        <tr>
                            <th>' . $id . '</th>
                            <td>' . $username . '</td>
                            <td>' . $email . '</td>
                            <td>' . $password . '</td>
                            <td class="operation">
                                <a href="user-update.php?updateid=' . $id . '" class="a-oprat">تعديل</a>
                                <a href="user-delete.php?deleteid=' . $id . '" class="a-oprat">حذف</a>
                            </td>
                        </tr>
                        
                        ';
                    }
                }
                ?>





            </tbody>
        </table>

    </div>

</div>



<?php include('footer.php');   ?>