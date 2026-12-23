<?php
session_start();
if(!isset($_SESSION['stu_id'])){
    header("location:login.php");
    exit;
}
include "conn.php";
$stu_id = $_SESSION['stu_id'];
$sql = "select * from student where stu_id=$stu_id";
$row = mysqli_fetch_assoc(mysqli_query($conn,$sql));
$msg = "";

if($_POST){
    $stu_name = $_POST['stu_name'];
    $stu_class = $_POST['stu_class'];
    $stu_phone = $_POST['stu_phone'];
    $new_pwd = trim($_POST['stu_pwd']);
    if(!empty($new_pwd)){
        $pwd = md5($new_pwd);
        $updateSql = "update student set stu_name='$stu_name',stu_class='$stu_class',stu_phone='$stu_phone',stu_pwd='$pwd' where stu_id=$stu_id";
    }else{
        $updateSql = "update student set stu_name='$stu_name',stu_class='$stu_class',stu_phone='$stu_phone' where stu_id=$stu_id";
    }
    if(mysqli_query($conn,$updateSql)){
        $msg = "<div style='color:green;margin:10px 0'>信息修改成功！</div>";
        $_SESSION['stu_name'] = $stu_name;
        $row = mysqli_fetch_assoc(mysqli_query($conn,"select * from student where stu_id=$stu_id"));
    }else{
        $msg = "<div style='color:red;margin:10px 0'>修改失败：".mysqli_error($conn)."</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>个人信息修改</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:"Microsoft Yahei",sans-serif;}
        header{background:#222;color:#fff;padding:14px 20px;display:flex;justify-content:space-between;align-items:center;}
        .header-title{font-size:18px;}
        .header-btn a{padding:6px 12px;border:1px solid #ccc;background:#fff;color:#222;border-radius:4px;text-decoration:none;margin-left:8px;}
        .header-btn a.out{background:#dd3333;color:#fff;border-color:#dd3333;}
        .container{width:500px;margin:40px auto;}
        .box{border:1px solid #eee;padding:24px;border-radius:6px;}
        .box h3{margin-bottom:18px;}
        .item{margin-bottom:14px;}
        .item label{display:block;margin-bottom:6px;}
        .item input{width:100%;padding:10px;border:1px solid #ddd;border-radius:4px;font-size:15px;}
        .submit{width:100%;padding:11px;background:#2478ff;color:#fff;border:none;border-radius:4px;font-size:15px;cursor:pointer;margin-top:8px;}
        .hour-info{background:#e8f4ff;padding:10px;border-radius:4px;margin-bottom:16px;color:#0055aa;}
    </style>
</head>
<body>
<header>
    <div class="header-title">欢迎，<?php echo $_SESSION['stu_name'];?></div>
    <div class="header-btn">
        <a href="activity_list.php">活动列表</a>
        <a href="my_volunteer.php">我的志愿</a>
        <a href="edit_profile.php">个人信息</a>
        <a href="logout.php" class="out">退出登录</a>
    </div>
</header>
<div class="container">
    <div class="box">
        <h3>修改个人信息</h3>
        <div class="hour-info">
            📌 累计志愿时长：<strong><?php echo $row['total_hour']; ?> 小时</strong>
        </div>
        <?php echo $msg; ?>
        <form method="post">
            <div class="item">
                <label>学号（不可修改）</label>
                <input type="text" value="<?php echo $row['stu_username'];?>" disabled>
            </div>
            <div class="item">
                <label>姓名</label>
                <input type="text" name="stu_name" value="<?php echo $row['stu_name'];?>" required>
            </div>
            <div class="item">
                <label>班级</label>
                <input type="text" name="stu_class" value="<?php echo $row['stu_class'];?>">
            </div>
            <div class="item">
                <label>手机号码</label>
                <input type="text" name="stu_phone" value="<?php echo $row['stu_phone'];?>">
            </div>
            <div class="item">
                <label>新密码（留空则不修改）</label>
                <input type="password" name="stu_pwd" placeholder="不修改密码就空着">
            </div>
            <button class="submit" type="submit">保存修改</button>
        </form>
    </div>
</div>
</body>
</html>
