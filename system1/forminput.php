<?php 
session_start();
//Check if the user is already logged in, if yes then redirect him to welcome page
/*if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: welcome.php");
    exit;
}*/
$con = require_once ("config.php");


$Acknowledged_Date= mysqli_real_escape_string($con, $_POST["AD"]);
$Extended_Reply_Date= mysqli_real_escape_string($con, $_POST["ED"]);
$Final_Reply_Date= mysqli_real_escape_string($con, $_POST["FD"]);
$Subject = mysqli_real_escape_string($con, $_POST["Subject"]);
$Customer = mysqli_real_escape_string($con, $_POST["Customer"]);
$NOSS = mysqli_real_escape_string($con, $_POST["NOSS"]);
$Channel = mysqli_real_escape_string($con, $_POST["Channel"]);
$CLO = mysqli_real_escape_string($con, $_POST["CLO"]);
$DCLO = mysqli_real_escape_string($con, $_POST["DCLO"]);
$SO = mysqli_real_escape_string($con, $_POST["SO"]);
$OU = mysqli_real_escape_string($con, $_POST["OU"]);
$Case_status = mysqli_real_escape_string($con, $_POST["Case_status"]);
$security = mysqli_real_escape_string($con, $_POST["security"]);
$Created_date = mysqli_real_escape_string($con, $_POST["Created_date"]);
$Last_change = mysqli_real_escape_string($con, $_POST["Last_change"]);
$Remarks = mysqli_real_escape_string($con, $_POST["Remarks"]);
$DIV = mysqli_real_escape_string($con, $_POST["DIV"]);
$query = "INSERT INTO `cases`(`Subject`, `Customer`, `NOSS`, `Channel`, `DIV`, `CLO`, `DCLO`, `SO`, `OU`, `Case_status`,
    `security`, `Created_date`, `Acknowledged_Date`, `Extended_Reply_Date`, `Final_Reply_Date`, `Last_change`, `Remarks`)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "sssssssssssssssss", $Subject, $Customer, $NOSS, $Channel, $DIV, $CLO, $DCLO, $SO, $OU,
    $Case_status, $security, $Created_date, $Acknowledged_Date, $Extended_Reply_Date, $Final_Reply_Date, $Last_change, $Remarks);
$query_run = mysqli_stmt_execute($stmt);

if ($query_run) {
    $_SESSION['status2'] = "Data k Inserted Successfully";
} else {
    $_SESSION['status2'] = "Data k Not Inserted";
}

$caseid = mysqli_insert_id($con); 

$queryy =  "INSERT INTO `log`(`content`) VALUES (?)";
$stmt = mysqli_prepare($con, $queryy);
mysqli_stmt_bind_param($stmt, "s", $query);
$queryy_run = mysqli_stmt_execute($stmt);

if ($queryy_run) {
    $_SESSION['status3'] = "Data T Inserted Successfully";
} else {
    $_SESSION['status3'] = "Data T Not Inserted";
}

$_SESSION['queryy'] = $query;
mysqli_close($con);
    header("Location: form.php");
   
?>