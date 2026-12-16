<?php

require_once __DIR__ . "/_lib/repository/student.php";
require_once __DIR__ . "/_lib/auth/auth.php";

$auth = new Authentication();

if (!$auth->user) {
    header("Location: /webdev/login.php?logged_in=false");
}

$student_repository = new StudentRepository();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first_name = trim($_POST['first_name'] ?? '');
    $middle_name = trim($_POST['middle_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $birthdate = trim($_POST['birthdate']);
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $program = trim($_POST['program'] ?? '');
    $college = trim($_POST['college'] ?? '');

    if ($first_name === '' || $last_name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please provide valid student information.";
    } else {
        if (
            $new = $student_repository->add_student(
                $first_name,
                $middle_name,
                $last_name,
                $birthdate,
                $email,
                $address,
                $college,
                $program
            )
        ) {
            header("Location: /webdev/index.php?id=" . urlencode((string) $new));
            exit;
        } else {
            $error = "Failed to update student information.";
        }
    }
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
    <title>Add student | Student Information System</title>

</head>

<body>
    <div class="container py-12">
        <h1 class="mb-10">
            Add student
        </h1>
        <?php if (isset($error)): ?>
            <div class="alert theme-warning my-5" role="alert">
                <?= $error ?>
            </div>
        <?php endif; ?>
        <form method="post">
            <div class="d-flex flex-column gap-5">
                <h4>Personal Information</h4>

                <div class="d-flex flex-row gap-5 justify-content-between">
                    <div class="form-field flex-fill">
                        <label for="first_name" class="form-label">First name <span class="fg-danger">*</span></label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                    <div class="form-field flex-fill">
                        <label class="form-label">Middle Name </label>
                        <input type="text" name="middle_name" class="form-control">
                    </div>
                    <div class="form-field flex-fill">
                        <label class="form-label">Last name <span class="fg-danger">*</span></label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                </div>
                <div class="d-flex flex-row gap-5 justify-content-between">
                    <div class="form-field flex-fill">
                        <label class="form-label">Birthdate <span class="fg-danger">*</span></label>
                        <input type="date" name="birthdate" class="form-control" required>
                    </div>
                    <div class="form-field flex-fill">
                        <label class="form-label">Address <span class="fg-danger">*</span></label>
                        <input type="text" name="address" class="form-control" required>
                    </div>
                    <div class="form-field flex-fill">
                    <label class="form-label">Email <span class="fg-danger">*</span></label>
                    <input type="text" name="email" class="form-control" required>
                </div>
                </div>
                
                <h4>Academic Information</h4>
                <div class="d-flex flex-row gap-5 justify-content-between">
                    <div class="form-field flex-fill">
                        <label class="form-label">College <span class="fg-danger">*</span></label>
                        <input type="text" name="college" class="form-control" required>
                    </div>
                    <div class="form-field flex-fill">
                        <label class="form-label">Program <span class="fg-danger">*</span></label>
                        <input type="text" name="program" class="form-control" required>
                    </div>
                </div>
                <div class="d-flex flex-row justify-content-center gap-5">
                    <input type="submit" value="Add information" class="btn-solid theme-primary">
                    <a href="/webdev" class="btn-solid theme-secondary">Back to home</a>
                </div>
            </div>
        </form>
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