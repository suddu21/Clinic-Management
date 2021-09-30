<?php
// database connection code
// $con = mysqli_connect('localhost', 'database_user', 'database_password','database');

$conn = new mysqli('localhost', 'root', '','clinic');

// get the post records
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

// database insert SQL code
if($conn->connect_error){
		echo "$conn->connect_error";
		die("Connection Failed : ". $conn->connect_error);
	} 
	else {
		$stmt = $conn->prepare("INSERT INTO `patient_login` (`id`, `full_name`, `email`, `password`) VALUES ('0', '$name','$email','$password')");
		$execval = $stmt->execute();
		echo $execval;
		echo "Login successful";
		$stmt->close();
		$conn->close();
	}

?>
