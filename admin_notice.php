<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("location:admin_login.php");
    exit;
}
include "../conn.php";
$msg = "";
// 新增公告
if($_POST && isset($_POST['title'])){
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $is_show = isset($_POST['is_show']) ? 1 : 0;
    if($title == ""){
        $msg = "<div class='alert alert-danger'>标题不能为空</div>";
    }else{
        $sql = "INSERT INTO notice(title,content,is_show,create_time) VALUES ('$title','$content',$is_show,NOW())";
        if(mysqli_query($conn,$sql)){
            $msg = "<div class='alert alert-success'>公告发布成功</div>";
        }else{
            $msg = "<div class='alert alert-danger'>发布失败：".mysqli_error($conn)."</div>";
        }
    }
}
// 删除公告
if(isset($_GET['del'])){
    $id = intval($_GET['del']);
    mysqli_query($conn,"DELETE FROM notice WHERE id=$id");
    header("location:admin_notice.php");
    exit;
}
// 切换显示/隐藏
if(isset($_GET['toggle'])){
    $id = intval($_GET['toggle']);
    mysqli_query($conn,"UPDATE notice SET is_show=1-is_show WHERE id=$id");
    header("location:admin_notice.php");
    exit;
}

$list = mysqli_query($conn,"SELECT * FROM notice ORDER BY create_time DESC");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>公告管理</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">公告管理</span>
        <div>
            <a href="index.php" class="btn btn-outline-light">后台首页</a>
            <a href="act_list.php" class="btn btn-outline-light">活动管理</a>
            <a href="act_add.php" class="btn btn-outline-light">新增活动</a>
            <a href="sign_manage.php" class="btn btn-outline-light">报名审核</a>
            <a href="admin_student.php" class="btn btn-outline-light">学生管理</a>
            <a href="admin_logout.php" class="btn btn-danger">退出</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <?php echo $msg; ?>
    <div class="card mb-4 shadow">
        <div class="card-header bg-primary text-white"><h5>新增公告</h5></div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label>公告标题</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>公告内容</label>
                    <textarea name="content" class="form-control" rows="4"></textarea>
                </div>
                <div class="mb-3 form-check">
                    <input class="form-check-input" type="checkbox" name="is_show" id="chkshow" checked>
                    <label class="form-check-label" for="chkshow">立即对外展示</label>
                </div>
                <button type="submit" class="btn btn-primary">发布公告</button>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-secondary text-white"><h5>公告列表</h5></div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>标题</th>
                        <th>发布时间</th>
                        <th>状态</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($r = mysqli_fetch_assoc($list)){ ?>
                <tr>
                    <td><?php echo $r['id']; ?></td>
                    <td><?php echo $r['title']; ?></td>
                    <td><?php echo $r['create_time']; ?></td>
                    <td><?php echo $r['is_show'] ? '已展示' : '已隐藏'; ?></td>
                    <td>
                        <a href="?toggle=<?php echo $r['id']; ?>" class="btn btn-sm btn-warning">切换显示</a>
                        &nbsp;&nbsp;
                        <a href="?del=<?php echo $r['id']; ?>" onclick="return confirm('确定删除？')" class="btn btn-sm btn-danger">删除</a>
                    </td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
