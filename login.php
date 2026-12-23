<?php
session_start();
include "conn.php";
$msg = "";
if($_POST){
    $username = $_POST['stu_username'];
    $pwd = md5($_POST['stu_pwd']);
    $sql = "select * from student where stu_username='$username' and stu_pwd='$pwd'";
    $res = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($res);
    if($row){
        //登录成功，保存session
        $_SESSION['stu_id'] = $row['stu_id'];
        $_SESSION['stu_name'] = $row['stu_name'];
        header("location:activity_list.php");
        exit;
    }else{
        $msg = "<div class='alert alert-danger'>学号或者密码错误！</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>学生登录</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4>学生登录</h4>
                </div>
                <div class="card-body">
                    <?php echo $msg; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label>学号</label>
                            <input type="text" name="stu_username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>密码</label>
                            <input type="password" name="stu_pwd" class="form-control" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary">登录</button>
                            <a href="register.php" class="btn btn-light">没有账号，去注册</a>
                            <a href="index.php" class="btn btn-light">返回首页</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
