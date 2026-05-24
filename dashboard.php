<?php
session_start();

if(!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

include 'database.php';

$students_query = "SELECT * FROM students";
$students_result = mysqli_query($conn, $students_query);

$total_students = mysqli_num_rows($students_result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>Student Management Dashboard</h2>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>

    <div class="row">

        <div class="col-md-4">

            <div class="card text-center shadow">

                <div class="card-body">

                    <h5>Total Students</h5>

                    <h1>
                        <?php echo $total_students; ?>
                    </h1>

                </div>

            </div>

        </div>

    </div>

    <div class="mt-5">

        <a href="students.php" class="btn btn-primary">
            Manage Students
        </a>

        <a href="add_student.php" class="btn btn-success">
            Add Student
        </a>

    </div>

</div>

</body>
</html>