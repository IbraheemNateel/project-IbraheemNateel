<?php
// إعدادات الاتصال
$host     = 'localhost';    
$username = 'root';     
$password = '';      
$dbname   = 'school';      

// إنشاء اتصال
$connection = mysqli_connect($host, $username, $password, $dbname);

// التحقق من الاتصال
if ($connection) {
    // echo"تم الاتصال بقاعدة البيانات بنجاح";
}else{
    die($connection);
}
