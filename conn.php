<?php
$host='localhost';
$user='aaa';
$pwd='123456';
$dbname='volunteer_db';

$conn=mysqli_connect($host,$user,$pwd,$dbname);
mysqli_set_charset($conn,"utf8mb4");
if(!$conn){
    die("数据库连接失败：".mysqli_connect_error());
}
?>
