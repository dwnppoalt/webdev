<?php

require_once __DIR__ . "/_lib/repository/student.php";
require_once __DIR__ . "/_lib/auth/auth.php";

$auth = new Authentication();

$is_edit = !empty($_GET["edit"]);

if (!$auth->user) {
    header("Location: /webdev/login.php?logged_in=false");
}

$student_repository = new StudentRepository();
$students = $student_repository->list_students();

$student = null;

if (isset($_GET['id'])) {
    $student = mysqli_fetch_assoc($student_repository->get_student($_GET["id"]));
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
    <title>Student Information System</title>

</head>

<body>
    <div class="container py-12">
        <div class="grid grid-cols-2" style="grid-template-columns: 3fr 1fr">
            <h1>
                Student Information
            </h1>

            <div class="align-content-center text-end">
                <a type="button" class="btn-solid theme-primary" href="/webdev/new.php">Add student</a>
            </div>
        </div>
        <?php if (isset($student)): ?>
            <div class="alert theme-success my-5" role="alert">
                Successfully <?= $is_edit ? "edited" : "added" ?> <?= $student['first_name'] . " " . $student['last_name'] ?>.
            </div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($students) === 0): ?>
            <h4>No student entry yet.</h4>
        <?php endif; ?>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">First name</th>
                    <th scope="col">Middle name</th>
                    <th scope="col">Last name</th>
                    <th scope="col">Birthdate</th>
                    <th scope="col">Email address</th>
                    <th scope="col">Address</th>
                    <th scope="col">College</th>
                    <th scope="col">Program</th>
                    <th scope="col">Created at</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>

                <?php while ($row = mysqli_fetch_array($students)): ?>
                    <tr>
                        <th> <?= $row['id'] ?> </th>
                        <td> <?= $row['first_name'] ?> </td>
                        <td> <?= $row['middle_name'] ?? 'N/A' ?> </td>
                        <td> <?= $row['last_name'] ?> </td>
                        <td> <?= $row['birthdate'] ?> </td>
                        <td> <?= $row['email'] ?> </td>
                        <td> <?= $row['address'] ?> </td>
                        <td> <?= $row['college'] ?> </td>
                        <td> <?= $row['program'] ?> </td>
                        <td> <?= $row['created_at'] ?> </td>
                        <td> <a type="button" class="btn-solid theme-primary"
                                href="/webdev/edit.php?id=<?= $row['id'] ?>">Edit</a> </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <div class="d-flex justify-content-end">
            <a href="/webdev/logout.php" class="btn-solid theme-danger">Log out</a>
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