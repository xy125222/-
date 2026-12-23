<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("location:admin_login.php");
    exit;
}
include "../conn.php";

$act_id = intval($_GET['act_id'] ?? 0);
if($act_id <= 0){
    echo "活动ID无效";
    exit;
}

// 获取原活动信息
$act = mysqli_fetch_assoc(mysqli_query($conn,"select * from activity where act_id=$act_id"));
if(!$act){
    echo "活动不存在";
    exit;
}

$msg = "";

// 保存修改
if($_POST && isset($_POST['dosave'])){
    $act_title = trim($_POST['act_title']);
    $act_address = trim($_POST['act_address']);
    $act_content = trim($_POST['act_content']);
    $act_start_time = $_POST['act_start_time'];
    $act_end_time = $_POST['act_end_time'];
    $act_deadline = $_POST['act_deadline'];
    $need_num = intval($_POST['need_num']);

    if($act_title == "" || $act_address == ""){
        $msg = "<div class='alert alert-danger'>标题和地点不能为空</div>";
    }else{
        $sql = "update activity set
            act_title='$act_title',
            act_address='$act_address',
            act_content='$act_content',
            act_start_time='$act_start_time',
            act_end_time='$act_end_time',
            act_deadline='$act_deadline',
            need_num=$need_num
            where act_id=$act_id";

        if(mysqli_query($conn,$sql)){
            $msg = "<div class='alert alert-success'>修改成功！<a href='act_list.php'>返回列表</a></div>";
            // 重新读取最新信息
            $act = mysqli_fetch_assoc(mysqli_query($conn,"select * from activity where act_id=$act_id"));
        }else{
            $msg = "<div class='alert alert-danger'>修改失败：".mysqli_error($conn)."</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>修改活动</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">修改志愿活动</span>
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
                <div class="card-header bg-primary text-white">
                    <h5>修改活动信息</h5>
                </div>
                <div class="card-body">
                    <?php echo $msg; ?>
                    <form method="post">
                        <input type="hidden" name="dosave" value="1">

                        <div class="mb-3">
                            <label>活动标题</label>
                            <input type="text" name="act_title" class="form-control"
                                   value="<?php echo htmlspecialchars($act['act_title']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>活动地点</label>
                            <input type="text" name="act_address" class="form-control"
                                   value="<?php echo htmlspecialchars($act['act_address']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>活动详情</label>
                            <textarea name="act_content" rows="4" class="form-control"><?php
                                echo htmlspecialchars($act['act_content']);
                            ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label>活动开始时间</label>
                            <input type="datetime-local" name="act_start_time" class="form-control"
                                   value="<?php echo str_replace(' ', 'T', $act['act_start_time']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>活动结束时间</label>
                            <input type="datetime-local" name="act_end_time" class="form-control"
                                   value="<?php echo str_replace(' ', 'T', $act['act_end_time']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>报名截止时间</label>
                            <input type="datetime-local" name="act_deadline" class="form-control"
                                   value="<?php echo str_replace(' ', 'T', $act['act_deadline']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>招募人数</label>
                            <input type="number" min="1" name="need_num" class="form-control"
                                   value="<?php echo $act['need_num']; ?>" required>
                        </div>

                        <button type="submit" class="btn btn-primary">保存修改</button>
                        <a href="act_list.php" class="btn btn-secondary">取消</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
