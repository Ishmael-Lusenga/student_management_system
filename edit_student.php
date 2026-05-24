<?php
include 'database.php';

if(isset($_GET['id'])) {

    $id = $_GET['id'];

} else {

    echo "No student ID found";
    exit();

}

$query = "SELECT * FROM students WHERE id='$id'";
$result = mysqli_query($conn, $query);

$student = mysqli_fetch_assoc($result);

if(isset($_POST['update_student'])) {

    $student_number = $_POST['student_number'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];

    $update_query = "UPDATE students SET
    student_number='$student_number',
    first_name='$first_name',
    last_name='$last_name',
    email='$email',
    phone='$phone',
    gender='$gender',
    address='$address'
    WHERE id='$id'";

    $update_result = mysqli_query($conn, $update_query);

    if($update_result) {
        header('Location: students.php');
    } else {
        echo "Error updating student";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Student</h2>

    <form method="POST">

        <div class="mb-3">
            <label>Student Number</label>

            <input type="text"
                   name="student_number"
                   class="form-control"
                   value="<?php echo $student['student_number']; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>First Name</label>

            <input type="text"
                   name="first_name"
                   class="form-control"
                   value="<?php echo $student['first_name']; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Last Name</label>

            <input type="text"
                   name="last_name"
                   class="form-control"
                   value="<?php echo $student['last_name']; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="<?php echo $student['email']; ?>">
        </div>

        <div class="mb-3">
            <label>Phone</label>

            <input type="text"
                   name="phone"
                   class="form-control"
                   value="<?php echo $student['phone']; ?>">
        </div>

        <div class="mb-3">
            <label>Gender</label>

            <select name="gender" class="form-control">

                <option value="Male"
                    <?php if($student['gender'] == 'Male') echo 'selected'; ?>>
                    Male
                </option>

                <option value="Female"
                    <?php if($student['gender'] == 'Female') echo 'selected'; ?>>
                    Female
                </option>

            </select>
        </div>

        <div class="mb-3">
            <label>Address</label>

            <textarea name="address"
                      class="form-control"><?php echo $student['address']; ?></textarea>
        </div>

        <button type="submit"
                name="update_student"
                class="btn btn-primary">

            Update Student

        </button>

    </form>

</div>

</body>
</html>