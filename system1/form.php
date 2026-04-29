<?php session_start();?>
<!DOCTYPE html>
<html>
<head>
<title>form_1</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">

</head>
<body>


<?php 
if(isset($_SESSION['status2']))
{
    echo $_SESSION['status2']; 
}
    else {
    echo "notowrking";
    }?>
<?php 
if(isset($_SESSION['status3']))
{
echo $_SESSION['status3']; 
echo $_SESSION['queryy'];   
}
else {
echo "notowrking";
}?>

<form action="forminput.php" method="post">
<table>
    <tr>
        <td>
            <?php echo $caseid ?>
            <BR>
        </td>
        <td>
			Subject: <input type="text" name="Subject"><br>
            Case Status: 
			<select Name="Stat" >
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
            <input type="date" id="ED" name="ED">
            <input type="file" id="EDF" name="EDF">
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
            <input type="date" id="AD" name="AD">
        </td>
    </tr>
</table>

<hr>

<table>
    <tr>
        <td>
            <label for="FD"> Final Reply Date: </label>
            <input type="date" id="FD" name="FD">
        </td>
    </tr>
    <tr>
        <td>
            <input type="file" id="FDF" name="FDF">
        </td>
    </tr>

    <tr>
        <td>
            <label class="required" for="Nature">Nature of Service Requests: </label>
            <select name="NOSS" id="Nature">
                <option selected disabled>All</option>
                <option value="study">Feasibility Study</option>
                <option value="RAE">RAE bid</option>
                <option value="SRJ">Special Request Jobs</option>
                <option value="NElse">Other (Please specify in "Remark")</option>
            </select>
        </td>
        <td>
            <label for="Channel">Channel of Service Requests: </label>
            <select name="Channel" id="Channel">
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
        <textarea id="subject" name="subject" rows="3" cols="50"> </textarea>
    </td>
    </tr>

    <tr>
        <td>
            <label for="customer"> Name of Customer: </label>
            <input type="text" id="customer" name="customer" size="50">
			
        </td>
    </tr>

    <tr>
        <td>
            DIVsion/SBU/Support Unit:  
			<select name="DIV" id="DIV">
			<option value="NULL"> </option>
        </td>
    </tr>

    <tr>
        <td>
            <label for="reference"> File Reference: </label>
            <input type="text" id="reference" name="reference" size="50">
        </td>
    </tr>

    <tr>
        <td>
            Subject Officer:
			<select Name="SO" >
<option value='All'>ALL</option>
<option></option>
</select>
        </td>
        <td>
            Creater<?php echo $_SESSION["username"] ?>
        </td>
    </tr>

    <tr>
        <td>
            <label for="remark"> Remark: </label>
            <textarea id="remark" name="remark" rows="3" cols="50"> </textarea>
        </td>
    </tr>
	    <tr>
        <td>
            <label for="Attachment">Attachment: </label>
            <input type="file" id="Attachment" name="Attachment">
        </td>
        <td>

        </td>
    </tr>
    <tr>
        <td>
            <input type="submit" value="create">
        </td>
    </tr>
</table>
</form>
<script src="https://code.jquery.com/jquery-3.5.1.js" ></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>