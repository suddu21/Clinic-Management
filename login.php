<?php
// // database connection code
// // $con = mysqli_connect('localhost', 'database_user', 'database_password','database');

// $conn = new mysqli('localhost', 'root', 'root','clinic management');

// // get the post records
// $name = $_POST['name'];
// $email = $_POST['email'];
// $password = $_POST['password'];

// // database insert SQL code
// if($conn->connect_error){
// 		echo "$conn->connect_error";
// 		die("Connection Failed : ". $conn->connect_error);
// 	} 
// 	else {
// 		$stmt = $conn->prepare("INSERT INTO `patient_login` (`id`, `full_name`, `email`, `password`) VALUES ('0', '$name','$email','$password')");
// 		$execval = $stmt->execute();
// 		echo $execval;
// 		echo "Login successful";
// 		$stmt->close();
// 		$conn->close();
// 	}
?>

<?php
// Initialize the session
session_start();
 
// Check if the user is already logged in, if yes then redirect him to welcome page
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: welcome.php");
    exit;
}
 
// Include config file
require_once "config.php";
 
// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = $login_err = "";
 
// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
 
    // Check if username is empty
    if(empty(trim($_POST["username"]))){
        $username_err = "Please enter username.";
    } else{
        $username = trim($_POST["username"]);
    }
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter your password.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Validate credentials
    if(empty($username_err) && empty($password_err)){
        // Prepare a select statement
        $sql = "SELECT id, username, password FROM users WHERE username = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            
            // Set parameters
            $param_username = $username;
            
            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Store result
                mysqli_stmt_store_result($stmt);
                
                // Check if username exists, if yes then verify password
                if(mysqli_stmt_num_rows($stmt) == 1){                    
                    // Bind result variables
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
                    if(mysqli_stmt_fetch($stmt)){
                        if(password_verify($password, $hashed_password)){
                            // Password is correct, so start a new session
                            session_start();
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;                            
                            
                            // Redirect user to welcome page
                            header("location: welcome.php");
                        } else{
                            // Password is not valid, display a generic error message
                            $login_err = "Invalid username or password.";
                        }
                    }
                } else{
                    // Username doesn't exist, display a generic error message
                    $login_err = "Invalid username or password.";
                }
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }
    }
    
    // Close connection
    mysqli_close($link);
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset = "UTF-8">
	<title>LOGIN</title>
	<link rel = "stylesheet" href = "login.css">
</head>
<body>
	<div class="title">
		<h1>LOGIN</h1>
    </div>
    <?php 
        if(!empty($login_err)){
            echo '<div class="alert alert-danger">' . $login_err . '</div>';
        }        
    ?>

    <div class="section">
    	<section name="registration">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <table>
                    <tr>
                        <td>
                            <label for="name">USERNAME</label><br>
                            <input type="text" id="name" name="username" placeholder="Username" class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $username; ?>">
                			<span class="invalid-feedback"><?php echo $username_err; ?></span>
<!--                             <input type="text" id="name" name="name" placeholder="Username"/><br> -->
                        </td>
                    </tr>
                    <tr>
                    	<td>
                            <label for="password">PASSWORD</label><br>
                            <input type="password" name="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                			<span class="invalid-feedback"><?php echo $password_err; ?></span>
                            <!-- <input type="password" id="password" placeholder="Password"/><br> -->
                        </td>
                    </tr>
                    <tr>
                        <td><input type="submit" name="login" value="LOGIN"></td>
                    </tr>
                </table>
                <p>Don't have an account? <a href="register.php">Sign up now</a>.</p>
            </form>
        </section>
    </div>
</body>
</html>
