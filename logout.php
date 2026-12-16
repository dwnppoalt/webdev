<?php

    require_once __DIR__ . "/_lib/auth/auth.php";

    $auth = new Authentication();

    if ($auth->user) {
        $auth->logout();
    }

    header("Location: /webdev/login.php?");
?>