<?php
session_start();
if(!isset($_SESSION['stu_id'])){
    header("location:login.php");
    exit;
}
include "conn.php";
$stu_id = $_SESSION['stu_id'];
//关联查询：报名表+活动表，读取本人所有报名记录
$sql = "select s.*,a.act_title,a.act_address from sign_up s left join activity a on s.act_id=a.act_id where s.stu_id=$stu_id order by s.sign_time desc";
$res = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>我的志愿</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand">欢迎，<?php echo $_SESSION['stu_name'];?></a>
        <div>
            <a href="activity_list.php" class="btn btn-outline-light">活动列表</a>
            <a href="logout.php" class="btn btn-danger">退出登录</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <h3>我的志愿报名记录</h3>
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>活动名称</th>
                <th>活动地点</th>
                <th>报名时间</th>
                <th>报名状态</th>
                <th>服务时长(h)</th>
            </tr>
        </thead>
        <tbody>
        <?php if(mysqli_num_rows($res)>0): ?>
            <?php while($row=mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?php echo $row['act_title']; ?></td>
                <td><?php echo $row['act_address']; ?></td>
                <td><?php echo $row['sign_time']; ?></td>
                <td>
                    <?php
                    if($row['sign_status']==0) echo "待审核";
                    elseif($row['sign_status']==1) echo "审核通过";
                    elseif($row['sign_status']==2) echo "审核拒绝";
                    ?>
                </td>
                <td><?php echo $row['service_hour']; ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">暂无报名记录</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
