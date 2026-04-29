<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">  
<link> </link>
<title> search_page </title>
</head>
<body>
    <!-- Jason New Add Code --> 
<h3>Case Search</h3>
  <table>
    <tr><td><label for="caseNo">Case Number:</label></td><td>
    <input type="text" id='caseNo' name='caseNo'></td></tr>
     <tr><td><label for="Subject">Subject:</labe></td><td><input type="text" id='Subject' name='Subject'></td>
     <td><label for="Channel">Channel of Service Requests:</label></td><td>
            <select name="Channel" id="Channel">
                <option selected disabled>All</option>
                <option value="Le">Letter</option>
                <option value="Me">Memo</option>
                <option value="Em">Email</option>
                <option value="Ma">Mail</option>
                <option value="Fx">Fax</option>
                <option value="Ve">Verbal</option>
                <option value="CEles">Other (Please specify in "Remark")</option>
            </select></td></tr>
      <!--3rd row of table-->
       <tr><td><label for="DCLO">Divisional Requests Liason Officer:</label></td><td>
        <select id='DCLO' name='DCLO'>
   		<optgroup label="Heads of SBUs:">
        <option value="">All</option>
     	<option value="CE/AVE">CE/AVE</option>
      	<option value="CE/TSCS">CE/TSCS</option>
      	<option value="CE/P">CE/P</option>
      	<option value="CE/GES">CE/GES</option>
      	<option value="CE/HS">CE/HS</option>
      	<option value="CE/Mun">CE/Mun</option>
      	<option value="CE/BD">CE/BD</option>
   	 	</optgroup>
    	<optgroup label="Heads of Railway Branch / Regulatory Services Divisions:">
        <option value="CE/R1">CE/R1</option>
        <option value="CE/R2">CE/R2</option>
     	<option value="CE/EEA">CE/EEA</option>
      	<option value="CE/EEB">CE/EEB</option>
      	<option value="CEME/EL">CEME/EL</option>
      	<option value="CE/GSA">CE/GSA</option>
      	<option value="CE/GSB">CE/GSB</option>
      	<option value="CEME/GL">CEME/GL</option>
      	<option value="CEME/ET">CEME/ET</option>
    	</optgroup>
    	<optgroup label="Heads of Support Units:">
        <option value="DS">DS</option>
      	<option value="FM">FM</option>
        </optgroup></select></td>
         
        <td><label for="SO">Subject Officer:</label></td><td>
        <select id="SO" name="SO">
      	<option value="">All</option>
        <option value="SE/GES/HK1">SE/GES/HK1</option>
        <option value="SE/GES/HK2">SE/GES/HK2</option>
        <option value="SE/GES/NT">SE/GES/NT</option>
        <option value="SI/GES/HK1A">SI/GES/HK1A</option>
        <option value="SI/GES/HK1C">SI/GES/HK1C</option>
      	<option value="SI/GES/NT2">SI/GES/NT2</option>
      	<option value="E/GES/HK1/1">E/GES/HK1/1</option>
        <option value="E/GES/HK1/3">E/GES/HK1/3</option>
        <option value="E/GES/HK2/1">E/GES/HK2/1</option>
  		<option value="E/GES/HK2/2">E/GES/HK2/2</option>
      	<option value="E/GES/NT4">E/GES/NT4</option>
        <option value="RM/GES/HK2">RM/GES/HK2</option>
  		<option value="ITM/GES/HK2/2">ITM/GES/HK2/2</option>
        <option value="E/S/HK5">E/S/HK5</option>
  		<option value="E/S/CS2">E/S/CS2</option>
         </select>
        </td></tr>
        
        <!--4th row of table-->
        <tr><td><label for="customer">Public/Customer:</label></td><td>
        <select id='customer' name='customer'>
        <option value="">All</option>
     	<option value="Public">Public</option>
        <option value="Customer">Customer</option></td>
        <td><label for="CLO">Division:</td><td>
        <select id='CLO' name='CLO'>
        <option value="">All</option>
     	<option value="Railways Branch">Railways Branch</option>
          <option value="Electricaity and Energy Branch">Electricaity and Energy Branch</option>
          <option value="Gas and General Legislation Branch">Gas and General Legislation Branch</option>
          <option value="Engineering Service Branch 1">Engineering Service Branch 1</option>
          <option value="Engineering Service Branch 2">Engineering Service Branch 2</option>
          <option value="Engineering Service Branch 3">Engineering Service Branch 3</option>
          </td></tr>
          
         <!--5th row-->
          <tr><td><label for="NOC">Nature of Complaint:</label></td><td>
    <select id="NOC" name="NOC" form="requestform">
          	<option value="">All</option>
            <option value="Staff/ contractor��s Attitude">Staff/ contractor��s Attitude</option>
            <option value="Nuisance to Public">Nuisance to Public</option>
            <option value="Unfair / Inappropriate procedure or policy">Unfair / Inappropriate procedure or policy</option>
            <option value="Slow Response">Slow Response</option>
            <option value="Slow Works Progress">Slow Works Progress</option>
   			<option value="Unsatisfactory Works Quality">Unsatisfactory Works Quality</option>
            <option value="Safety issues">Safety issues</option>
    	 	<option value="Bid challenge">Bid challenge</option>
            <option value="Environmental pollution">Environmental pollution</option>
            <option value="Equipment breakdown">Equipment breakdown</option>
            <option value="Other (Please specify in ��Remark��)">Other (Please specify in ��Remark��)			</option></select></td>
    
           <td><label for="Stat">Status:</label></td><td>
    <select id='Stat' name='Stat' form="requestform">
          	<option value="">All</option>
            <option value="Case Created">C - Case Created</option>
            <option value="Acknowledged">I - Acknowledged</option>
            <option value="Final reply has been issued">F - Final reply has been issued</option>
            <option value="Closed">X - Closed</option>
            <option value="Deleted">D - Deleted</option>
              </select></td><tr>
            </table> 
           	<form action="" method="GET">
	<button value="search">Search</button>
    <input type="reset" value="Reset"> <hr>
    
<table>
<?php 
  /*$con = $con = require_once ("config.php");
  $caseid=$_GET['caseNo'];
  $Subject=$_GET['Subject'];
  $customer=$_GET['customer']; /*Public/Customer*/
 /* $SO=$_GET["SO"];
  $CLO=$_GET['CLO']; /*Division?*/
  /*$NOC=$_GET["NOC"];
  $Stat=$_GET['Stat']; 
  $DCLO=$_GET['DCLO']; 
  $Channel=$_GET['Channel'];
  $query = "SELECT * FROM `cases` WHERE 1=1 ";*/

  if(isset($_GET['Subject'])){
      $Subject = $_GET['Subject'];
      $query .= "AND `Subject` LIKE '%$Subject%'";
  }
  
  if(isset($_GET['customer'])){
      $customer = $_GET['customer'];
      $query .= "AND `Customer` LIKE '%$customer%'";
  }
  
  if(isset($_GET['Channel'])){
      $Channel = $_GET['Channel'];
      $query .= "AND `Channel` LIKE '%$Channel%'";
  }
 
  if(isset($_GET['SO'])){
    $SO = $_GET['SO'];
    $query .= "AND `SO` LIKE '%$SO%'";
}

if(isset($_GET['CLO'])){
    $CLO = $_GET['CLO'];
    $query .= "AND `CLO` LIKE '%$CLO%'";
}

if(isset($_GET['NOC'])){
    $NOC = $_GET['NOC'];
    $query .= "AND `NOC` LIKE '%$NOC%'";
}

if(isset($_GET['Stat'])){
    $Stat = $_GET['Stat'];
    $query .= "AND `Stat` LIKE '%$Stat%'";
}

if(isset($_GET['DCLO'])){
    $DCLO = $_GET['DCLO'];
    $query .= "AND `DCLO` LIKE '%$DCLO%'";
}
  
  // Add more conditions for other fields as needed
$query_run = mysqli_query($con, $query);
If(mysqli_num_rows($query_run) > 0)
{
foreach($query_run as $items)
{
 ?>
<tr>
<td><?= $items['caseid']; ?></td>
<td><?= $items['Subject']; ?></td>
<td><?= $items['Customer']; ?></td>
<td><?= $items['NOSS']; ?></td>
<td><?= $items['Channel']; ?></td>
<td><?= $items['DIV']; ?></td>
<td><?= $items['CLO']; ?></td>
<td><?= $items['DCLO']; ?></td>
<td><?= $items['OU']; ?></td>
<td><?= $items['SO']; ?></td>
<td><?= $items['Case_status']; ?></td>
<td><?= $items['Created_date']; ?></td>
<td><?= $items['Remarks']; ?></td>
</tr>
            <?php
        }
    }
    else
    {
        ?>
            <tr>
                <td colspan="4">No Record Found</td>
            </tr>
        <?php
    }
?>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>


</table>


</body>
</html>