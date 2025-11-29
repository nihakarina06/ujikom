<?php
session_start();
require("function.php");

$error = "";
$success = "";

if(isset($_POST['tombol_register'])){
    $hasil = register($_POST);

    if($hasil === true){
        $success = "Register berhasil! Silakan login.";
    } else {
        $error = $hasil;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Page</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-image: url(wall.jpg);
        }
        .login-card {
            margin: 20px;
            padding: 30px;
            border-radius: 10px;
            background: white;
            box-shadow: 0 4px 18px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="login-card">
                <h3 class="text-center mb-4">Register</h3>
                
                <?php if($error) : ?>
                <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <?php if($success) : ?>
                <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" name="tombol_register" class="btn btn-primary w-100">
                        Register
                    </button>

                    <p class="mt-2">Sudah punya akun? <a href="login.php">Login</a></p>
                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>
