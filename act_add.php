<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("location:admin_login.php");
    exit;
}
include "../conn.php";
$msg = "";
if($_POST){
    $act_title = $_POST['act_title'];
    $act_content = $_POST['act_content'];
    $act_address = $_POST['act_address'];
    $act_start_time = $_POST['act_start_time'];
    $act_end_time = $_POST['act_end_time'];
    $act_deadline = $_POST['act_deadline'];
    $need_num = $_POST['need_num'];
    $sql = "insert into activity(act_title,act_content,act_address,act_start_time,act_end_time,act_deadline,need_num,sign_num)
    values('$act_title','$act_content','$act_address','$act_start_time','$act_end_time','$act_deadline',$need_num,0)";
    if(mysqli_query($conn,$sql)){
        $msg = "<div class='alert alert-success'>活动添加成功！<a href='act_list.php'>去查看活动列表</a></div>";
    }else{
        $msg = "<div class='alert alert-danger'>添加失败：".mysqli_error($conn)."</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>新增志愿活动</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">新增志愿活动</span>
        <div>
            <a href="index.php" class="btn btn-outline-light">后台首页</a>
            <a href="act_list.php" class="btn btn-outline-light">活动列表</a>
            <a href="sign_manage.php" class="btn btn-outline-light">报名审核</a>
            <a href="admin_notice.php" class="btn btn-outline-light">公告管理</a>
            <a href="admin_student.php" class="btn btn-outline-light">学生管理</a>
            <a href="admin_logout.php" class="btn btn-danger">退出</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white"><h5>填写志愿活动信息</h5></div>
                <div class="card-body">
                    <?php echo $msg;?>
                    <form method="post">
                        <div class="mb-3">
                            <label>活动标题</label>
                            <input type="text" name="act_title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>活动地点</label>
                            <input type="text" name="act_address" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>活动详情描述</label>
                            <textarea name="act_content" rows="4" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>活动开始时间</label>
                            <input type="datetime-local" name="act_start_time" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>活动结束时间</label>
                            <input type="datetime-local" name="act_end_time" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>报名截止时间</label>
                            <input type="datetime-local" name="act_deadline" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>招募人数</label>
                            <input type="number" min="1" name="need_num" class="form-control" required>
                        </div>
                        <button class="btn btn-primary">提交新增活动</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
