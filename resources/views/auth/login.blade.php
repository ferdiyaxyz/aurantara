<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aurantara</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Poppins', sans-serif;
    }

    body{
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        background:#f8f6f1;
    }

    .container{
        width:400px;
        background:white;
        padding:40px;
        border-radius:15px;
        box-shadow:0 5px 20px rgba(0,0,0,0.1);
    }

    .logo{
        text-align:center;
        margin-bottom:30px;
    }

    .logo h1{
        color:#0d3b2e;
        font-size:32px;
    }

    .logo p{
        color:#b8860b;
        margin-top:5px;
    }

    .input-group{
        margin-bottom:20px;
    }

    .input-group label{
        display:block;
        margin-bottom:8px;
        color:#333;
    }

    .input-group input{
        width:100%;
        padding:12px;
        border:1px solid #ddd;
        border-radius:8px;
    }

    .btn{
        width:100%;
        padding:12px;
        background:#0d3b2e;
        color:white;
        border:none;
        border-radius:8px;
        cursor:pointer;
        font-size:16px;
    }

    .btn:hover{
        background:#145240;
    }

    .link{
        text-align:center;
        margin-top:20px;
    }

    .link a{
        color:#b8860b;
        text-decoration:none;
    }
</style>

</head>
<body>

<div class="container">

<div class="logo">
    <h1>AURANTARA</h1>
    <p>Luxury Perfume</p>
</div>

<form action="/login" method="POST">
    @csrf

    <div class="input-group">
        <label>Email</label>
        <input type="email" name="email" required>
    </div>

    <div class="input-group">
        <label>Password</label>
        <input type="password" name="password" required>
    </div>

    <button type="submit" class="btn">
        Login
    </button>
</form>

<div class="link">
    Belum punya akun?
    <a href="/register">Daftar</a>
</div>

</div>

</body>
</html>
