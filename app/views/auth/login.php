<!DOCTYPE html>
<html>
<head>
    <title>Login Parkir</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/login.css">
</head>
<body>

<div class="container">

    <div class="left-panel">
        <h2>Log In Sistem Parkir</h2>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="error"><?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/AuthController/login">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>

            <div class="login-row">
                <button type="submit">LOGIN</button>
            </div>
        </form>
    </div>

    <div class="right-panel">
        <h1>Halo, Sobat Parkir!</h1>
        
    </div>

</div>

</body>
</html>
