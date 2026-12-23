<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("location:admin_login.php");
    exit;
}
include "../conn.php";

//删除学生
if(isset($_GET['del'])){
    $delId=intval($_GET['del']);
    mysqli_query($conn,"delete from student where stu_id=$delId");
    header("location:admin_student.php");
    exit;
}

$sql="select * from student order by stu_id desc";
$res=mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>学生管理</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">学生管理</span>
        <div>
            <a href="index.php" class="btn btn-outline-light">后台首页</a>
            <a href="act_list.php" class="btn btn-outline-light">活动管理</a>
            <a href="act_add.php" class="btn btn-outline-light">新增活动</a>
            <a href="sign_manage.php" class="btn btn-outline-light">报名审核</a>
            <a href="admin_notice.php" class="btn btn-outline-light">公告管理</a>
            <a href="admin_logout.php" class="btn btn-danger">退出</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <h4>全部学生列表</h4>
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>学生ID</th>
                <th>学号</th>
                <th>姓名</th>
                <th>班级</th>
                <th>手机号</th>
                <th>累计志愿时长</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row=mysqli_fetch_assoc($res)){ ?>
        <tr>
            <td><?php echo $row['stu_id'];?></td>
            <td><?php echo $row['stu_username'];?></td>
            <td><?php echo $row['stu_name'];?></td>
            <td><?php echo $row['stu_class'];?></td>
            <td><?php echo $row['stu_phone'];?></td>
            <td><?php echo $row['total_hour'];?></td>
            <td>
                <a href="" onclick="return confirm('确认删除该学生账号？')" class="btn btn-sm btn-danger">删除</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
