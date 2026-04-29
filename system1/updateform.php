<?php
session_start();
// Check if the user is already logged in, if yes then redirect him to welcome page
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: welcome.php");
    exit;
}
$pdo=require_once ("config.php");
$sql = "UPDATE DEADLINE
SET `Acknowledged_Date `= :Acknowledged_Date,
    `Extended_Reply_Date `= :Extended_Reply_Date,
    `Final_Reply_Date `= :Final_Reply_Date
WHERE `timeid` = :timeid;";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':Acknowledged_Date', $_POST["AD"]);
$stmt->bindParam(':Extended_Reply_Date', $_POST["ED"]);
$stmt->bindParam(':Final_Reply_Date', $_POST["FD"]);
$stmt->bindParam(':timeid', $_SESSION["timeid"]);
$stmt->execute();
clear($sql);

$sql="UPDATE `case`
SET `Subject` = :Subject,
    `Customer` = :Customer,
    `NOSS` = :NOSS,
    `Channel` = :Channel,
    `CLO` = :CLO,
    `DCLO` = :DCLO,
    `SO` = :SO,
    `Case_status` = :Case_status,
    `Remarks` = :Remarks
WHERE `timeid` = :timeid;";
$stmt->bind_param(':Subject',$_POST["Subject"]);
$stmt->bind_param(':Customer',$_POST["customer"]);
$stmt->bind_param(':NOSS',$_POST["NOSS"]);
$stmt->bind_param(':Channel',$_POST["Channel"]);
$stmt->bind_param(':CLO',$_POST["CLO"]);
$stmt->bind_param(':DCLO',$_POST["DCLO"]);
$stmt->bind_param(':SO',$_POST["SO"]);
$stmt->bind_param(':Case_status',$_POST["Stat"]);
$stmt->bind_param(':Remarks',$_POST["remark"]);
$stmt->bind_param(':caseid',$_SESSION["caseid"]);
$pdo-->execute($sql);






?>

<!DOCTYPE html>
<html>
<head>
<title>form_2</title>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }

    .required::after {
        content: "*";
        color: red;
    }
</style>
</head>
<body>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

<table>
    <tr>
        <td>
            <?php echo "Case Number: C-" . date('Ymd') .$caseid ; ?><br>
        </td>
        <td>
			Subject: <input type="text" name="Subject" readonly><br>
            Case Status: 
			<select Name="Stat" readonly>
				<option value = "C">C-Case Created </option>
				<option value = "I">I-Acknowledged </option>
				<option value = "F">F-Final reply has been issued </option>
				<option value = "X">X-Closed</option>
				<option value = "D">D-Deleted </option>
			</select>
        </td>
    </tr>


    <tr>
        <td>
            <label for="ED"> Extended Reply Date: </label>
            <input type="date" id="ED" name="ED" readonly>
            <input type="file" id="EDF" name="EDF" readonly>
        </td>
        <td>

        </td>
    </tr>

</table>

<hr>

<table>
    <tr>
        <td>
            <label for="AD"> Acknowledged Date: </label>
            <input type="date" id="AD" name="AD" readonly>
        </td>
    </tr>
</table>

<hr>

<table>
    <tr>
        <td>
            <label for="FD"> Final Reply Date: </label>
            <input type="date" id="FD" name="FD" readonly>
        </td>
    </tr>
    <tr>
        <td>
            <input type="file" id="FDF" name="FDF" readonly>
        </td>
    </tr>

    <tr>
        <td>
            <label class="required" for="Nature">Nature of Service Requests: </label>
            <select name="NOSS" id="Nature" readonly>
                <option selected disabled>All</option>
                <option value="study">Feasibility Study</option>
                <option value="RAE">RAE bid</option>
                <option value="SRJ">Special Request Jobs</option>
                <option value="NElse">Other (Please specify in "Remark")</option>
            </select>
        </td>
        <td>
            <label for="Channel">Channel of Service Requests: </label>
            <select name="Channel" id="Channel" readonly>
                <option selected disabled>All</option>
                <option value="Le">Letter</option>
                <option value="Me">Memo</option>
                <option value="Em">Email</option>
                <option value="Ma">Mail</option>
                <option value="Fx">Fax</option>
                <option value="Ve">Verbal</option>
                <option value="CEles">Other (Please specify in "Remark")</option>
            </select>
        </td>
    </tr>

    <td>
        <label class="required" for="subject"> Subject: </label>
        <textarea id="subject" name="subject" rows="3" cols="50" readonly> </textarea>
    </td>
    </tr>

    <tr>
        <td>
            <label for="customer"> Name of Customer: </label>
            <input type="text" id="customer" name="customer" size="50" readonly>
			
        </td>
    </tr>

    <tr>
        <td>
            Division/SBU/Support Unit:  
			<select name="DIVI" id="DIVI" readonly>
			<option value="NULL"> </option>
        </td>
    </tr>

    <tr>
        <td>
            <label for="reference"> File Reference: </label>
            <input type="text" id="reference" name="reference" size="50" readonly>
        </td>
    </tr>

    <tr>
        <td>
            Subject Officer:
			<select Name="SO" readonly>
<option value='All'>ALL</option>
<option></option>
</select>
        </td>
       <td>
            Creating Officer:
			<select Name="CO" readonly>
<option value='All'>ALL</option>
<option></option>
</select>
        </td>
    </tr>

    <tr>
        <td>
            <label for="remark">Remark:</label>
            <textarea id="remark" name="remark" rows="3" cols="50" readonly> </textarea>
        </td>
    </tr>

    <tr>
        <td>
            <input type="submit" name="submit" value="Submit" disabled>
            <input type="reset" name="reset" value="Reset" disabled>
        </td>
    </tr>

</table>

</form>

<script>
  // Get all the fields that have the readonly attribute
  const readonlyFields = document.querySelectorAll('[readonly]');

  // Loop through all the readonly fields
  readonlyFields.forEach(field => {
    // Add an event listener to the field that listens for changes
    field.addEventListener('input', e => {
      // Check if the field is empty
      if (e.target.value === '') {
        // If the field is empty, add the readonly attribute
        e.target.setAttribute('readonly', true);
      } else {
        // If the field is not empty, remove the readonly attribute
        e.target.removeAttribute('readonly');
      }
    });
  });
</script>

</body>
</html>