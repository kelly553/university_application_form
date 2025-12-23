<?php
$host="localhost";
$username="root";
$password="";
$database="university_db";

$conn = new mysqli($host, $username, $password, $database);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

$fullname = $_POST['fullname'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$nationality = $_POST['nationality'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$previous_school = $_POST['previous_school'];
$gpa = $_POST['gpa'];
$program = $_POST['program'];

$sql = "INSERT INTO users 
(fullname, dob, gender, nationality, email, phone, address, previous_school, gpa, program) 
VALUES 
('$fullname','$dob','$gender','$nationality','$email','$phone','$address','$previous_school','$gpa','$program')";

if ($conn->query($sql) === TRUE) {
    echo "Form submitted successfully";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
