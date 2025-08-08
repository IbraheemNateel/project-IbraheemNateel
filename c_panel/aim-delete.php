<?php

include('../conn.php');


if (isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];
    $sql = "delete from `aims` where id = $id";
    $res = mysqli_query($connection, $sql);
    if ($res) {
        header('location:aims.php');
    } else {
        echo "هناك خطأ في عملية الحذف ";
    }
}
