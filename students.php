<?php
session_start();

if(!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

include 'database.php';

$search = "";

if(isset($_GET['search'])) {

    $search = $_GET['search'];

    $query = "SELECT * FROM students
              WHERE first_name LIKE '%$search%'
              OR last_name LIKE '%$search%'
              OR student_number LIKE '%$search%'
              ORDER BY id DESC";

} else {

    $query = "SELECT * FROM students ORDER BY id DESC";

}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>Students List</h2>

        <div>

            <a href="dashboard.php" class="btn btn-dark">
                Dashboard
            </a>

            <a href="add_student.php" class="btn btn-success">
                Add Student
            </a>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>

        </div>

    </div>

    <form method="GET" class="mb-4">

        <div class="row">

            <div class="col-md-10">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search by name or student number..."
                       value="<?php echo $search; ?>">

            </div>

            <div class="col-md-2">

                <button type="submit"
                        class="btn btn-primary w-100">

                    Search

                </button>

            </div>

        </div>

    </form>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

            <tr>

                <th>ID</th>
                <th>Student Number</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Gender</th>
                <th>Actions</th>

            </tr>

        </thead>

        <tbody>

        <?php while($student = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td><?php echo $student['id']; ?></td>

                <td>
                    <?php echo $student['student_number']; ?>
                </td>

                <td>
                    <?php
                    echo $student['first_name'] . ' ' . $student['last_name'];
                    ?>
                </td>

                <td><?php echo $student['email']; ?></td>

                <td><?php echo $student['phone']; ?></td>

                <td><?php echo $student['gender']; ?></td>

                <td>

                    <a href="edit_student.php?id=<?php echo $student['id']; ?>"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <a href="delete_student.php?id=<?php echo $student['id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this student?')">

                        Delete

                    </a>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>