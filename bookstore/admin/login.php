<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width:350px;">
    <h3 class="text-center mb-3">Login Admin</h3>

    <form method="POST" action="../proses/login_admin.php">
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button class="btn btn-primary w-100">Login</button>
    </form>

    <?php
    if(isset($_SESSION['error'])){
        echo "<p class='text-danger mt-2'>".$_SESSION['error']."</p>";
        unset($_SESSION['error']);
    }
    ?>
</div>

</body>
</html>