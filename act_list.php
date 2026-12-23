<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("location:admin_login.php");
    exit;
}
include "../conn.php";
//删除活动
if(isset($_GET['del'])){
    $delId=intval($_GET['del']);
    mysqli_query($conn,"delete from activity where act_id=$delId");
    header("location:act_list.php");
    exit;
}
$sql="select * from activity order by act_start_time desc";
$res=mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>活动管理</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">活动管理</span>
        <div>
            <a href="index.php" class="btn btn-outline-light">后台首页</a>
            <a href="act_add.php" class="btn btn-outline-light">新增活动</a>
            <a href="sign_manage.php" class="btn btn-outline-light">报名审核</a>
            <a href="admin_notice.php" class="btn btn-outline-light">公告管理</a>
            <a href="admin_student.php" class="btn btn-outline-light">学生管理</a>
            <a href="admin_logout.php" class="btn btn-danger">退出</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <h4>全部志愿活动列表</h4>
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>活动标题</th>
                <th>地点</th>
                <th>招募/已报</th>
                <th>报名截止</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row=mysqli_fetch_assoc($res)){ ?>
        <tr>
            <td><?php echo $row['act_id'];?></td>
            <td><?php echo $row['act_title'];?></td>
            <td><?php echo $row['act_address'];?></td>
            <td><?php echo $row['need_num']." / ".$row['sign_num'];?></td>
            <td><?php echo $row['act_deadline'];?></td>
            <td>
				<a href="act_edit.php?act_id=<?php echo $row['act_id'];?>" class="btn btn-sm btn-warning text-white me-1">修改</a>
                <a href="?del=<?php echo $row['act_id'];?>" onclick="return confirm('确认删除该活动？')" class="btn btn-sm btn-danger">删除</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
