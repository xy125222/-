<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("location:admin_login.php");
    exit;
}
include "../conn.php";
//审核操作：通过/拒绝，录入志愿时长；通过自动累加学生累计时长
if($_POST){
    $sign_id=intval($_POST['sign_id']);
    $sign_status=intval($_POST['sign_status']);
    $service_hour=floatval($_POST['service_hour']);

    //获取这条报名记录的学生id
    $getRow = mysqli_fetch_assoc(mysqli_query($conn,"SELECT stu_id FROM sign_up WHERE sign_id=$sign_id"));
    $stuId = $getRow['stu_id'];

    if($sign_status == 1){
        //审核通过，给学生加上时长
        mysqli_query($conn,"UPDATE student SET total_hour=total_hour+$service_hour WHERE stu_id=$stuId");
    }
    $sql="update sign_up set sign_status=$sign_status,service_hour=$service_hour where sign_id=$sign_id";
    mysqli_query($conn,$sql);
    header("location:sign_manage.php");
    exit;
}
//关联查询报名表、学生表、活动表
$sql="select s.*,stu.stu_name,a.act_title from sign_up s 
left join student stu on s.stu_id=stu.stu_id 
left join activity a on s.act_id=a.act_id 
order by s.sign_time desc";
$res=mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>报名审核管理</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">报名审核</span>
        <div>
            <a href="index.php" class="btn btn-outline-light">后台首页</a>
            <a href="act_list.php" class="btn btn-outline-light">活动管理</a>
            <a href="act_add.php" class="btn btn-outline-light">新增活动</a>
            <a href="admin_notice.php" class="btn btn-outline-light">公告管理</a>
            <a href="admin_student.php" class="btn btn-outline-light">学生管理</a>
            <a href="admin_logout.php" class="btn btn-danger">退出</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <h4>学生报名审核列表</h4>
    <div class="alert alert-info">提示：设置为【审核通过】会自动将志愿时长累加到该学生个人累计时长</div>
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>报名ID</th>
                <th>学生姓名</th>
                <th>活动名称</th>
                <th>报名状态</th>
                <th>志愿时长</th>
                <th>审核操作</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row=mysqli_fetch_assoc($res)){ ?>
        <tr>
            <td><?php echo $row['sign_id'];?></td>
            <td><?php echo $row['stu_name'];?></td>
            <td><?php echo $row['act_title'];?></td>
            <td>
                <?php
                if($row['sign_status']==0) echo "待审核";
                elseif($row['sign_status']==1) echo "审核通过";
                elseif($row['sign_status']==2) echo "审核拒绝";
                ?>
            </td>
            <td><?php echo $row['service_hour'];?></td>
            <td>
                <form method="post" class="row g-1">
                    <input type="hidden" name="sign_id" value="<?php echo $row['sign_id'];?>">
                    <div class="col">
                        <select name="sign_status" class="form-select form-select-sm">
                            <option value="0" <?php if($row['sign_status']==0) echo 'selected';?>>待审核</option>
                            <option value="1" <?php if($row['sign_status']==1) echo 'selected';?>>通过</option>
                            <option value="2" <?php if($row['sign_status']==2) echo 'selected';?>>拒绝</option>
                        </select>
                    </div>
                    <div class="col">
                        <input type="number" step="0.5" name="service_hour" value="<?php echo $row['service_hour'];?>" class="form-control form-control-sm" placeholder="时长">
                    </div>
                    <div class="col">
                        <button class="btn btn-sm btn-primary">保存</button>
                    </div>
                </form>
            </td>
        </tr>

        <?php } ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
