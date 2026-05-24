<?php
include 'database.php';

$id = $_GET['id'];

$query = "DELETE FROM students WHERE id='$id'";

$result = mysqli_query($conn, $query);

if($result) {
    header('Location: students.php');
} else {
    echo "Error deleting student";
}
?>