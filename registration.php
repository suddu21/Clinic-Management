<?php
// database connection code
// $con = mysqli_connect('localhost', 'database_user', 'database_password','database');

$conn = new mysqli('localhost', 'root', 'root','clinic management');

// get the post records
$name = $_POST['name'];
$phone = $_POST['phone'];
$dob = $_POST['dob'];
$dov = $_POST['dov'];
$gender = $_POST['gender'];
$time = $_POST['time'];
$email = $_POST['email'];
$address = $_POST['address'];
$password = $_POST['password'];

// database insert SQL code
if($conn->connect_error){
		echo "$conn->connect_error";
		die("Connection Failed : ". $conn->connect_error);
	} 
	else {
		$stmt = $conn->prepare("INSERT INTO `patient_registration` (`id`, `full_name`, `phone_number`, `dob`, `dov`, `gender`, `time_of_visit`, `email`, `address`, `password`) VALUES ('0', '$name', '$phone', '$dob', '$dov', '$gender', '$time', '$email', '$address', '$password')");
		$execval = $stmt->execute();
		echo $execval;
		echo "Registration successful";
		$stmt->close();
		$conn->close();
	}

?>
