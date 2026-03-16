<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "imperialbento";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$date = $_POST['date'];
$time = $_POST['time'];
$persons = $_POST['persons'];
$email = $_POST['email'];

$sql = "INSERT INTO reservation (date,time,persons,email)
VALUES ('$date','$time','$persons','$email')";

if ($conn->query($sql) === TRUE) {

    header("Location: thankyou.html");
    exit();

} else {

    echo "Error: " . $conn->error;

}

$conn->close();

?>