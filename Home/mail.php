<?php
$servername = "localhost";
$username = "root";
$password = "";
$db_name = "contact";

$conn = mysqli_connect($servername, $username, $password, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$fullname = $_POST["fullname"];
$email = $_POST["email"];
$message = $_POST["message"];

$sql_check = "SELECT * FROM messages WHERE email='$email'";
$result = $conn->query($sql_check);

if ($result->num_rows > 0) {
    echo "<script>alert('Error: Feedback has already been submitted with this email.');</script>";
} else {
    
    $sql_insert = "INSERT INTO messages (fullname, email, message) VALUES ('$fullname', '$email', '$message')";
    
    if ($conn->query($sql_insert) === TRUE) {
        header("Location: new 1.html");
        exit();
    } else {
        echo "Error: " . $sql_insert . "<br>" . $conn->error;
    }
}

$conn->close();

?>
