<?php
ob_start();
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "Contact";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO messages (fullname, email, message) VALUES ('$full_name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        //echo "Message sent successfully!";
		echo "<a href='index.html'>Go back to main page</a>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
ob_end_flush();
$conn->close();

?>