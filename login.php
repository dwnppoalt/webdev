<?php

require_once __DIR__ . "/_lib/auth/auth.php";

session_start();

$auth = new Authentication();

if ($auth->user) {
    header("Location: /webdev/");
    exit;
}

$error = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? '');
    $password = $_POST["password"] ?? '';

    if ($username === '' || $password === '') {

        $_SESSION['login_error'] = "Username and password required.";

    } elseif ($auth->login($username, $password)) {

        header("Location: /webdev/");
        exit;

    } else {

        $_SESSION['login_error'] = "Invalid username / password. Please try again.";

    }

    header("Location: /webdev/login.php");
    exit;
}

$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);

if (($_GET["logged_in"] ?? null) === "false") {
    $error = "You need to login to access the system.";
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");

?>


<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
        crossorigin="anonymous"></script>
    <title>Login | Student Information System</title>

    
</head>

<body>
    <div class="container">
        <div class="d-flex flex-column justify-content-center align-items-center vh-100">

            <div class="d-flex flex-column align-items-center my-3">
                <h1>Login</h1>
                <p>Login to continue to Student Information System</p>
            </div>
            <?php if (isset($error)): ?>
                <div class="alert theme-danger my-5" role="alert">
                    <?= $error ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="d-flex flex-column gap-5 w-full">
                    <div class="">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" class="form-control">
                    </div>

                    <div class="">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="d-flex justify-content-between gap-5 mx-10">
                        <input type="submit" value="Login" class="btn-solid theme-primary">
                        <a class="btn-solid theme-secondary" href="/webdev/register.php">Register</a>

                    </div>
                </div>
            </form>
        </div>
    </div>
</body>

<script>
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>

</html>