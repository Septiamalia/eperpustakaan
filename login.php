<?php

session_start();

include 'config/koneksi.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,

        "SELECT * FROM users

        WHERE email='$email'

        AND password='$password'"

    );

    $cek = mysqli_num_rows($query);

    if($cek > 0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        if($data['role'] == 'admin'){

            header("Location: admin/dashboard.php");

        }else{

            header("Location: member/dashboard.php");

        }

    }else{

        echo "

        <script>

        alert('Email atau Password salah!');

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

<title>Login ePerpustakaan</title>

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

.login-box{

    width:420px;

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

.btn-login{

    background:#4e73df;
    color:white;

    border:none;

    border-radius:12px;

    padding:12px;

    font-weight:600;
}

.btn-login:hover{

    background:#355ccc;
    color:white;
}

.register-text{

    margin-top:20px;
    text-align:center;
}

.register-text a{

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

<div class="login-box">

    <div class="text-center">

        <div class="logo">

            📚 ePerpustakaan

        </div>

        <div class="sub">

            Login untuk melanjutkan

        </div>

    </div>

    <form method="POST">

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
        name="login"
        class="btn btn-login w-100">

            Login

        </button>

    </form>

    <div class="register-text">

        Belum punya akun?

        <a href="register.php">

            Register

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