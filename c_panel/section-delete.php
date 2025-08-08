<?php

include('../conn.php');


if (isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];
    $sql = "delete from `sections` where id = $id";
    $res = mysqli_query($connection, $sql);
    if ($res) {
        header('location:sections.php');
    } else {
        echo "هناك خطأ في عملية الحذف ";
    }
}
?>