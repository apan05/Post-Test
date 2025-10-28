<?php 
    session_start();
    if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
        header("location: login.php");
        exit();
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Homepage</title>
    <style>
        body { 
            padding: 20px;             
        }
        .container { 
            background: #e9f5ff; 
            border: 1px solid #b3d7ff; 
            padding: 30px; 
            border-radius: 8px; 
        }
        a { 
            padding: 10px 15px; 
            background-color: #dc3545;
            color: white; 
            text-decoration: none; 
            border-radius: 4px; 
        }
        a:hover { 
            background-color: #cc1e2fff; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-5">Sugeng Rawuh, Mas <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1> 
        <a href="logout.php">Logout </a>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>