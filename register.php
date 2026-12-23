<?php
include "conn.php";
$msg = "";
if($_POST){
    $stu_username = $_POST['stu_username'];
    $stu_pwd = md5($_POST['stu_pwd']);
    $stu_name = $_POST['stu_name'];
    $stu_class = $_POST['stu_class'];
    $stu_phone = $_POST['stu_phone'];

    $sql = "INSERT INTO student(stu_username,stu_pwd,stu_name,stu_class,stu_phone) VALUES ('$stu_username','$stu_pwd','$stu_name','$stu_class','$stu_phone')";
    if(mysqli_query($conn,$sql)){
        $msg = "<div class='alert alert-success'>注册成功！<a href='login.php'>去登录</a></div>";
    }else{
        $err = mysqli_error($conn);
        $msg = "<div class='alert alert-danger'>注册失败：".$err."</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>学生注册</title>
    <!-- CDN 在线bootstrap，不用本地文件 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center"><h4>学生账号注册</h4></div>
                <div class="card-body">
                    <?php echo $msg; ?>
                    <form method="post" action="">
                        <div class="mb-3">
                            <label>学号(登录账号)</label>
                            <input type="text" name="stu_username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>密码</label>
                            <input type="password" name="stu_pwd" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>姓名</label>
                            <input type="text" name="stu_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>班级</label>
                            <input type="text" name="stu_class" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>手机号</label>
                            <input type="text" name="stu_phone" class="form-control">
                        </div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-success">提交注册</button>
                            <a href="login.php" class="btn btn-light">已有账号，去登录</a>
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
