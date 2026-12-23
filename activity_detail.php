<?php
session_start();
if(!isset($_SESSION['stu_id'])){
    header("location:login.php");
    exit;
}
include "conn.php";
$act_id = intval($_GET['act_id']);
//获取活动信息
$actSql = "select * from activity where act_id=$act_id";
$actRes = mysqli_query($conn,$actSql);
$act = mysqli_fetch_assoc($actRes);
if(!$act){
    echo "活动不存在";
    exit;
}

$msg = "";
$canSign = true;
//判断是否已经报名过该活动
$checkSignSql = "select * from sign_up where stu_id=".$_SESSION['stu_id']." and act_id=$act_id";
$checkRes = mysqli_query($conn,$checkSignSql);
$hasSign = mysqli_num_rows($checkRes) > 0;

$now = date('Y-m-d H:i:s');
if($hasSign){
    $canSign = false;
    $msg = "<div class='alert alert-warning'>你已经报名该活动，无需重复报名</div>";
}elseif($now > $act['act_deadline']){
    $canSign = false;
    $msg = "<div class='alert alert-warning'>报名时间已截止！</div>";
}elseif($act['sign_num'] >= $act['need_num']){
    $canSign = false;
    $msg = "<div class='alert alert-warning'>名额已满，无法报名！</div>";
}

//提交报名，给submit按钮加上name="dosign"，用来触发$_POST
if(isset($_POST['dosign']) && $canSign){
    $insertSql = "insert into sign_up(stu_id,act_id,sign_time,sign_status) values(".$_SESSION['stu_id'].",$act_id,NOW(),0)";
    if(mysqli_query($conn,$insertSql)){
        //报名成功，已报名人数+1
        mysqli_query($conn,"update activity set sign_num=sign_num+1 where act_id=$act_id");
        $msg = "<div class='alert alert-success'>报名提交成功，等待管理员审核！</div>";
        $hasSign = true;
    }else{
        $msg = "<div class='alert alert-danger'>报名失败：".mysqli_error($conn)."</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>活动详情</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand">欢迎，<?php echo $_SESSION['stu_name'];?></a>
        <div>
            <a href="activity_list.php" class="btn btn-outline-light">活动列表</a>
            <a href="my_volunteer.php" class="btn btn-outline-light">我的志愿</a>
            <a href="logout.php" class="btn btn-danger">退出登录</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <?php echo $msg; ?>
    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h4><?php echo $act['act_title']; ?></h4>
        </div>
        <div class="card-body">
            <p><strong>活动地点：</strong><?php echo $act['act_address']; ?></p>
            <p><strong>开始时间：</strong><?php echo $act['act_start_time']; ?></p>
            <p><strong>结束时间：</strong><?php echo $act['act_end_time']; ?></p>
            <p><strong>报名截止：</strong><?php echo $act['act_deadline']; ?></p>
            <p><strong>招募情况：</strong><?php echo $act['sign_num']." / ".$act['need_num'] ?> 人</p>
            <hr>
            <p><strong>活动详情：</strong></p>
            <p><?php echo $act['act_content']; ?></p>
            <hr>
            <?php if($canSign): ?>
                <form method="post">
                    <!--重点：按钮加上 name="dosign"，PHP才能捕获提交 -->
                    <button type="submit" name="dosign" class="btn btn-success btn-lg">提交报名</button>
                </form>
            <?php else: ?>
                <button class="btn btn-secondary btn-lg" disabled>不可报名</button>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
