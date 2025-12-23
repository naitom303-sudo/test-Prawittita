<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body{
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    font-family: Arial, sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.login-box{
    background:#111;
    padding:40px;
    width:320px;
    border-radius:15px;
    box-shadow:0 0 20px rgba(0,0,0,.6);
    color:#fff;
    text-align:center;
}
.logo{
    width:90px;
    margin-bottom:15px;
}
.login-box h2{
    margin-bottom:25px;
}
.login-box input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:none;
    border-radius:8px;
}
.login-box button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#00c6ff;
    color:#000;
    font-weight:bold;
    cursor:pointer;
}
.login-box button:hover{
    background:#00aaff;
}
</style>
</head>
<body>

<div class="login-box">
    <!-- โลโก้ -->
    <img src="https://img5.pic.in.th/file/secure-sv1/logocolor.gif" class="logo">

    <h2>LOGIN</h2>

    <form action="check_login.php" method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">เข้าสู่ระบบ</button>
    </form>
</div>

</body>
</html>
