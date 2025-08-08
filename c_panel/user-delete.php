<?php

include('../conn.php');


if(isset($_GET['deleteid'])){
    $id = $_GET['deleteid'];
    $sql = "delete from `users` where id = $id";
    $res=mysqli_query($connection , $sql);
    if($res){
        header('location:users.php');
    }
    else{
        echo "هناك خطأ في عملية الحذف ";
    }
}



?>