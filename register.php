<?php

include 'config/koneksi.php';

if(isset($_POST['register'])){

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $cek = mysqli_query($conn,"
    
    SELECT * FROM users
    WHERE email='$email'
    
    ");

    if(mysqli_num_rows($cek) > 0){

        echo "

        <script>

        alert('Email sudah digunakan!');

        window.location='register.php';

        </script>

        ";

    }else{

        mysqli_query($conn,"
        
        INSERT INTO users
        (
            nama,
            email,
            password,
            role
        )

        VALUES

        (
            '$nama',
            '$email',
            '$password',
            'member'
        )
        
        ");

        echo "

        <script>

        alert('Register berhasil!');

        window.location='login.php';

        </script>

        ";

    }

}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Register ePerpustakaan</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
    font-family:'Poppins',sans-serif;
}

body{

    background:
    linear-gradient(
    135deg,
    #4e73df,
    #6c63ff
    );

    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;
}

.register-box{

    width:430px;

    background:white;

    padding:40px;

    border-radius:30px;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.1);

}

.logo{

    font-size:35px;
    font-weight:700;
    color:#4e73df;
}

.sub{

    color:gray;
    margin-bottom:30px;
}

.form-control{

    border-radius:12px;
    padding:12px;
}

.btn-register{

    background:#4e73df;
    color:white;

    border:none;

    border-radius:12px;

    padding:12px;

    font-weight:600;
}

.btn-register:hover{

    background:#355ccc;
    color:white;
}

.login-text{

    margin-top:20px;
    text-align:center;
}

.login-text a{

    text-decoration:none;
    font-weight:600;
}

.password-box{
    position:relative;
}

.password-box i{

    position:absolute;
    right:15px;
    top:15px;

    cursor:pointer;
    color:gray;
}

</style>

</head>
<body>

<div class="register-box">

    <div class="text-center">

        <div class="logo">

            📚 ePerpustakaan

        </div>

        <div class="sub">

            Buat akun member baru

        </div>

    </div>

    <form method="POST">

        <div class="mb-3">

            <label class="mb-2">

                Nama Lengkap

            </label>

            <input
            type="text"
            name="nama"
            class="form-control"
            required>

        </div>

        <div class="mb-3">

            <label class="mb-2">

                Email

            </label>

            <input
            type="email"
            name="email"
            class="form-control"
            required>

        </div>

        <div class="mb-4">

            <label class="mb-2">

                Password

            </label>

            <div class="password-box">

                <input
                type="password"
                name="password"
                id="password"
                class="form-control"
                required>

                <i
                class="fa-solid fa-eye"
                onclick="showPassword()"></i>

            </div>

        </div>

        <button
        type="submit"
        name="register"
        class="btn btn-register w-100">

            Register

        </button>

    </form>

    <div class="login-text">

        Sudah punya akun?

        <a href="login.php">

            Login

        </a>

    </div>

</div>

<script>

function showPassword(){

    var x =
    document.getElementById('password');

    if(x.type === 'password'){

        x.type = 'text';

    }else{

        x.type = 'password';

    }

}

</script>

</body>
</html>