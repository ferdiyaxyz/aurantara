<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Aurantara</title>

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
        padding:30px;
    }

    .container{
        width:500px;
        background:white;
        padding:40px;
        border-radius:15px;
        box-shadow:0 5px 20px rgba(0,0,0,0.1);
    }

    .logo{
        text-align:center;
        margin-bottom:25px;
    }

    .logo h1{
        color:#0d3b2e;
        font-size:32px;
    }

    .logo p{
        color:#b8860b;
    }

    .input-group{
        margin-bottom:15px;
    }

    .input-group label{
        display:block;
        margin-bottom:8px;
    }

    .input-group input,
    .input-group textarea{
        width:100%;
        padding:12px;
        border:1px solid #ddd;
        border-radius:8px;
    }

    textarea{
        resize:none;
        height:80px;
    }

    .btn{
        width:100%;
        padding:12px;
        background:#0d3b2e;
        color:white;
        border:none;
        border-radius:8px;
        cursor:pointer;
        margin-top:10px;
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
    <p>Create Your Account</p>
</div>

<form action="/register" method="POST">
    @csrf

    <div class="input-group">
        <label>Nama Lengkap</label>
        <input type="text" name="name" required>
    </div>

    <div class="input-group">
        <label>Email</label>
        <input type="email" name="email" required>
    </div>

    <div class="input-group">
        <label>No HP</label>
        <input type="text" name="no_hp" required>
    </div>

    <div class="input-group">
        <label>Alamat</label>
        <textarea name="alamat" required></textarea>
    </div>

    <div class="input-group">
        <label>Password</label>
        <input type="password" name="password" required>
    </div>

    <div class="input-group">
        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required>
    </div>

    <button type="submit" class="btn">
        Register
    </button>

</form>

<div class="link">
    Sudah punya akun?
    <a href="/login">Login</a>
</div>

</div>

</body>
</html>
