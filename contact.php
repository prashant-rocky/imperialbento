<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "imperialbento";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$sql = "INSERT INTO contact (name,email,subject,message)
VALUES ('$name','$email','$subject','$message')";

if ($conn->query($sql) === TRUE) {

    header("Location: thankyou.html");
    exit();

} else {

    echo "Error: " . $conn->error;

}

$conn->close();

?>