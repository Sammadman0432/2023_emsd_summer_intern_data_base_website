<?php //buged, unable to show error + didnt redirect to other pages
session_start();
// Check if the user is already logged in, if yes then redirect him to welcome page
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: welcome.php");
    exit;
}

// Include config file
$pdo=require_once ("config.php");

// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = $login_err = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if username is empty
    if (empty(trim($_POST["username"]))) {
        $username_err = "Please enter username.";
    } else {
        $username = trim($_POST["username"]);
    }

    // Check if password is empty
    if (trim($_POST["pw"])) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["pw"]);
    }
}

    // Validate credentials
    if (($username_err=="") && ($password_err=="") ){
       $sql = "SELECT `userid`, `username`, `pw` FROM `user` WHERE `username` = ?";
	$statement = $pdo->prepare($sql);
	$statement->bind_param("s", $username);
	$statement->execute();

        if(mysqli_stmt_num_rows($statement) == 1) {
            $row = $statement->fetch();
            $id = $row['userid'];
            $hashed_password = $row['pw'];
            if(password_verify($password, $hashed_password)) {
                // Password is correct, so start a new session
                session_start();
              	  // Store data in session variables
                $_SESSION["loggedin"] = true ;
                $_SESSION["userid"] = $id ;
                $_SESSION["username"] = $username ;
				$sql = "SELECT `premissionid` FROM `user` WHERE `username` = ?";
				$statement = $pdo->prepare($sql);
				$statement->bind_param("s", $username);
				$statement->execute();
				$result = $statement->get_result();
					if ($result->num_rows > 0) {
						$row = $result->fetch_assoc();
						$_SESSION["premission"] = $row["premissionid"];
					}
                // Redirect user to welcome page
                header("location: welcome.php");
            } else {
                $login_err = "Invalid username or password.";
            }
        } else {
            $login_err = "InvalidS username or password.";
        }
    }


// Close connection
$pdo = null;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login_page</title>
</head>
<body>
<h2>Login Page</h2>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

<label for="username">User Name:</label>
<input type="text" id="username" name="username" required><br><br>
<div><?php echo $username_err; ?></div>

<label for="pw">Password:</label>
<input type="password" id="pw" name="pw" required><br><br>
<div><?php echo $password_err; ?></div>

<div><?php echo $login_err; ?></div>


<input type="submit" value="Submit">
</form>
</body>
</html>