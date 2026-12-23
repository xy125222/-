<?php
session_start();
//未登录跳转到登录页
if(!isset($_SESSION['stu_id'])){
    header("location:login.php");
    exit;
}
include "conn.php";

//获取搜索、排序、分页参数
$keyword = isset($_GET['keyword'])?trim($_GET['keyword']):"";
$sort = isset($_GET['sort'])?$_GET['sort']:"desc";

$page = isset($_GET['page'])?intval($_GET['page']):1;
$pageSize = 6;
$offset = ($page-1)*$pageSize;

//统计总记录数，用于分页
$totalSql = "SELECT count(*) total FROM activity WHERE act_title LIKE '%$keyword%'";
$totalResult = mysqli_query($conn,$totalSql);
$totalRow = mysqli_fetch_assoc($totalResult);
$total = $totalRow['total'];
$totalPage = ceil($total / $pageSize);

//查询活动数据
$sql = "SELECT * FROM activity WHERE act_title LIKE '%$keyword%' ORDER BY act_start_time $sort LIMIT $offset,$pageSize";
$result = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>志愿活动列表</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:"Microsoft Yahei",sans-serif;}
        header{background:#222;color:#fff;padding:14px 20px;display:flex;justify-content:space-between;align-items:center;}
        .header-title{font-size:18px;}
        .header-btn a{padding:6px 12px;border:1px solid #ccc;background:#fff;color:#222;border-radius:4px;text-decoration:none;margin-left:8px;}
        .header-btn a.out{background:#dd3333;color:#fff;border-color:#dd3333;}
        .container{width:92%;margin:24px auto;}
        .search-bar{display:flex;gap:12px;align-items:center;margin-bottom:20px;flex-wrap:wrap;}
        .search-bar input{flex:1;min-width:240px;padding:10px;border:1px solid #ddd;border-radius:4px;font-size:15px;}
        .search-bar select{width:220px;padding:10px;border:1px solid #ddd;border-radius:4px;font-size:15px;}
        .search-bar button{padding:10px 30px;background:#2478ff;color:#fff;border:none;border-radius:4px;font-size:15px;cursor:pointer;}
        .card-wrap{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
        .card{border:1px solid #eee;border-radius:6px;padding:18px;}
        .card h4{font-size:17px;margin-bottom:10px;}
        .card p{color:#444;margin:6px 0;font-size:14px;}
        .card .btn{width:100%;margin-top:14px;padding:10px;border:none;border-radius:4px;background:#20c8e8;color:#fff;font-size:15px;cursor:pointer;text-decoration:none;display:block;text-align:center;}
        .page{margin-top:24px;text-align:center;}
        .page a{padding:6px 10px;border:1px solid #ddd;margin:0 3px;text-decoration:none;color:#222;}
    </style>
</head>
<body>
<header>
    <div class="header-title">欢迎，<?php echo $_SESSION['stu_name'];?></div>
    <div class="header-btn">
        <a href="edit_profile.php">个人信息</a>
        <a href="my_volunteer.php">我的志愿</a>
        <a href="logout.php" class="out">退出登录</a>
    </div>
</header>
<div class="container">
    <h2 style="margin-bottom:16px;">志愿活动列表</h2>
    <!--搜索+排序-->
    <div class="search-bar">
        <input type="text" name="keyword" placeholder="输入活动名称搜索" value="<?php echo htmlspecialchars($keyword);?>" id="kw">
        <select id="sort">
            <option value="desc" <?php if($sort=="desc") echo "selected";?>>最新活动优先</option>
            <option value="asc" <?php if($sort=="asc") echo "selected";?>>最早活动优先</option>
        </select>
        <button onclick="search()">搜索</button>
    </div>

    <div class="card-wrap">
        <?php
        if(mysqli_num_rows($result)>0){
            while($row = mysqli_fetch_assoc($result)){
        ?>
        <div class="card">
            <h4><?php echo $row['act_title'];?></h4>
            <p>地点：<?php echo $row['act_address'];?></p>
            <p>时间：<?php echo $row['act_start_time'];?></p>
            <p>招募：<?php echo $row['sign_num']."/".$row['need_num'];?>人</p>
            <a href="activity_detail.php?act_id=<?php echo $row['act_id'];?>" class="btn">查看详情&报名</a>
        </div>
        <?php
            }
        }else{
            echo "<p style='color:#888'>没有找到匹配的志愿活动</p>";
        }
        ?>
    </div>


    <!--分页-->
    <div class="page">
        <?php for($i=1;$i<=$totalPage;$i++){ ?>
        <a href="activity_list.php?keyword=<?php echo urlencode($keyword);?>&sort=<?php echo $sort;?>&page=<?php echo $i;?>"><?php echo $i;?></a>
        <?php } ?>
    </div>
</div>
<script>
function search(){
    let kw = document.getElementById("kw").value;
    let s = document.getElementById("sort").value;
    location.href = "activity_list.php?keyword="+encodeURIComponent(kw)+"&sort="+s;
}
</script>
</body>
</html>
