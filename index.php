<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("location:admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>管理员后台首页</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">管理员：<?php echo $_SESSION['admin_name'];?></span>
        <div>
            <a href="act_add.php" class="btn btn-outline-light">新增志愿活动</a>
            <a href="act_list.php" class="btn btn-outline-light">活动管理</a>
            <a href="sign_manage.php" class="btn btn-outline-light">报名审核</a>
            <a href="admin_notice.php" class="btn btn-outline-light">公告管理</a>
            <a href="admin_student.php" class="btn btn-outline-light">学生管理</a>
            <a href="admin_logout.php" class="btn btn-danger">退出</a>
        </div>
    </div>
</nav>
<div class="container mt-5 text-center">
    <h2>欢迎进入校园志愿管理平台后台</h2>
    <p class="mt-4 text-muted">请使用上方导航栏进行各项管理操作</p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
