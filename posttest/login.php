<?php
    
    //Muhammad Affan Musyaffa' 123240155
    //



    session_start();
    if (isset($_SESSION['login']) && $_SESSION['login'] == true){
        header("Location: home.php");
        exit();
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body{
            background-color: #727272ff;
        }
        .cardd{
            width: 450px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border: 1px;
            border-radius: 10px;
            background-color: #d4d4d4ff;
        }
        h3{
            text-align: center;
            margin-bottom: 10px;
        }
        .teksForm{
            font-size: 20px
        }
    </style>
</head>
<body>
    <div class="align-items-center justify-content-center d-flex vh-100">
        <div class="cardd p-4">
            <h3>Login</h3>
            <form action="cek.php" method="POST">
                <div class="teksForm mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="teksForm mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>