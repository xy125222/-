<?php
session_start();
$err = "";
if($_POST){
    $user = trim($_POST['username']);
    $pwd = trim($_POST['password']);
    if($user === "admin" && $pwd === "123456"){
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_name'] = "管理员";
        header("location:index.php");
        exit;
    }else{
        $err = "<div style='color:red;margin-bottom:10px;'>账号或密码错误</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>管理员登录</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center">
                    <h4>管理员登录</h4>
                </div>
                <div class="card-body">
                    <?php echo $err; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label>账号</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>密码</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button class="btn btn-dark w-100" type="submit">登录</button>
                    </form>
                    <div class="mt-3 text-center">
                        <a href="../index.php">← 返回前台首页</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
