<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Profile</title>
<style>
body{
    background:#0d0d0d;
    font-family:Arial, sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    color:#fff;
}
.profile-card{
    background:#111;
    width:700px;
    display:flex;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 0 25px rgba(0,0,0,.7);
}
.profile-left{
    background:#1a1a1a;
    width:40%;
    display:flex;
    justify-content:center;
    align-items:center;
}
.profile-left img{
    width:90%;
    border-radius:15px;
}
.profile-right{
    padding:30px;
    width:60%;
}
.profile-right h1{
    font-size:48px;
    margin-bottom:20px;
}
.profile-right h3{
    margin:10px 0;
    color:#00c6ff;
}
.profile-right p{
    line-height:1.6;
    margin-top:10px;
}
.logout{
    margin-top:25px;
    display:inline-block;
    padding:10px 20px;
    background:#ff4b4b;
    color:#fff;
    border-radius:8px;
    text-decoration:none;
}
.logout:hover{
    background:#ff0000;
}
</style>
</head>
<body>

<div class="profile-card">
    <div class="profile-left">
        <!-- เปลี่ยนรูปตามต้องการ -->
        <img src="https://img2.pic.in.th/pic/20240909_160145.jpg">
    </div>
    <div class="profile-right">
        <h1>IT501</h1>
        <h3>ชื่อ</h3>
        <p>ปราวิทธิตา นิกรตา</p>

        <h3>ประวัติ</h3>
        <p>
            นักศึกษาสาขาเทคโนโลยีสารสนเทศ  
            สนใจด้านการพัฒนาเว็บไซต์ ระบบฐานข้อมูล  
            และการออกแบบ UI/UX
        </p>

    </div>
</div>

</body>
</html>
