<?php
$pdo = require_once "config.php";
if(isset($_POST['Search'])){
    $caseid=$_POST['caseNo'];
    $Subject=$_POST['Subject'];
    $SO=$_POST["SO"];
    $PC=$_POST["P/C"];
    $CLO=$_POST['CLO'];
    $NOC=$_POST["NOC"];
    $Stat=$_POST['Stat'];
    $DCLO=$_POST['DCLO'];
    
    $K = "SELECT *
      FROM `cases`
      WHERE `caseid` = :caseid
      AND `Subject` = :Subject
      AND `Name_of_Customer` = :PC
      AND `NOC` = :NOC
      AND `Channel` = :CLO
      AND `DCLO` = :DCLO
      AND `CLO` = :CLO
      AND `SO` = :SO
      AND `Case_status` = :Stat";

    // Prepare the SQL query
    $stmt->prepare($K);

    // Bind the variables to the placeholders in the SQL query using bindParam()
    $stmt->bindParam(':caseid', $caseid, PDO::PARAM_INT);
    $stmt->bindParam(':Subject', $Subject, PDO::PARAM_STR);
    $stmt->bindParam(':SO', $SO, PDO::PARAM_INT);
    $stmt->bindParam(':PC', $PC, PDO::PARAM_STR);
    $stmt->bindParam(':NOC', $NOC, PDO::PARAM_STR);
    $stmt->bindParam(':CLO', $CLO, PDO::PARAM_STR);
    $stmt->bindParam(':Stat', $Stat, PDO::PARAM_STR);
    $stmt->bindParam(':DCLO', $DCLO, PDO::PARAM_STR);
    $stmt->execute();
    // Fetch the result set as an associative array
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Output the data as a table
    echo '<table>';
    echo '<thead>';
    echo '<tr><th>Case ID</th><th>Subject</th><th>SO</th><th>Username</th><th>DIV</th><th>P/C</th><th>NOC</th><th>Status</th><th>DCLO</th><th>Timestamp</th></tr>';
    echo '</thead>';
    echo '<tbody>';
    foreach ($result as $row) {
        echo '<tr>';
        echo '<td>' . $row['caseid'] . '</td>';
        echo '<td>' . $row['Subject'] . '</td>';
        echo '<td>' . $row['SO'] . '</td>';
        echo '<td>' . $row['username'] . '</td>';
        echo '<td>' . $row['DIV'] . '</td>';
        echo '<td>' . $row['Name_of_Customer'] . '</td>';
        echo '<td>' . $row['NOC'] . '</td>';
        echo '<td>' . $row['Case_status'] . '</td>';
        echo '<td>' . $row['DCLO'] . '</td>';
        echo '<td>' . $row['Created_date'] . '</td>';
        echo '</tr>';
    }
    echo '</tbody>';
}
?>
<html>
<head>
 <meta charset="UTF-8">
<title>Search_page</title>
</head>
<body>
<H2>CASE_SEARCH</H2>
<form action="" method="post" name="CASE_SEARCH">
Case Number: <input type="text" name="caseNo"><br>
Subject: <input type="text" name="Subject"><br>
Divisional Complaints Liaison Officer: 
<select Name="DCLO" >
<option value='All'>ALL</option>
<option Value="CE/AVE">CE/AVE</option>
<option Value="CE/TSCS">CE/TSCS</option>
<option Value="CE/P">CE/P</option>
<option Value="CE/GES">CE/GES</option>
<option Value="CE/HS">CE/HS</option>
<option Value="CE/Mun">CE/Mun</option>
<option Value="CE/BD">CE/BD</option>
<option Value="CE/R1">CE/R1</option> 
<option Value="CE/R2">CE/R2</option>
<option Value="CE/EEA">CE/EEA</option>
<option Value="CE/EEB">CE/EEB</option>
<option Value="CEME/EL">CEME/EL</option>
<option Value="CE/GSA">CE/GSA</option>
<option Value="CE/GSB">CE/GSB</option>
<option Value="CEME/GL">CEME/GL</option>
<option Value="CEME/ET">CEME/ET</option>
<option Value="DS">DS</option>
<option Value="FM">FM</option>
</select>
Subject officer: <select Name="SO" >
<option value='All'>ALL</option>
<option></option>
</select>
<BR>
Public/Customer:<select Name="P/C" >
<option value='All'>ALL</option>
<option></option>
</select>
Division:<select Name="DIV" >
<option value='All'>ALL</option>
<option></option>
</select>
<BR>
Nature of Complaint:<select Name="NOC" >
<option value='All'>ALL</option>
</select>
Status:<select Name="Stat" >
<option value='All'>ALL</option>
<option value = "C">C-Case Created </option>
<option value = "I">I-Acknowledged </option>
<option value = "F">F-Final reply has been issued </option>
<option value = "X">X-Closed</option>
<option value = "D">D-Deleted </option>
</select>
<BR>
<input Type="submit" name="Search">
<input Type="reset" name="Reset">
</form>
</body>
</html>