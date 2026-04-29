<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">  
<link> </link>
<title> search_page </title>
</head>
<body>
    
<form action="" method="GET">
<input type="text" name="search" required value="<?php if(isset($_GET['search'])){echo $_GET['search']; } ?>" class="form-control" placeholder="Search data">
<input type="submit" value="SEARCH">
</form>                           
<table>
<?php 
  $con = $con = require_once ("config.php");
  $caseid=$_GET['caseNo'];
  $Subject=$_GET['Subject'];
  $customer=$_GET['customer'];
  $SO=$_GET["SO"];
  $CLO=$_GET['CLO'];
  $NOC=$_GET["NOC"];
  $Stat=$_GET['Stat'];
  $DCLO=$_GET['DCLO'];
  $Channel=$_GET['Channel'];
  $query = "SELECT * FROM `cases` WHERE 1=1 ";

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
    $Channel = $_GET['SO'];
    $query .= "AND `SO` LIKE '%$SO%'";
}

if(isset($_GET['CLO'])){
    $Channel = $_GET['CLO'];
    $query .= "AND `CLO` LIKE '%$CLO%'";
}

if(isset($_GET['NOC'])){
    $Channel = $_GET['NOC'];
    $query .= "AND `NOC` LIKE '%$NOC%'";
}

if(isset($_GET['Stat'])){
    $Channel = $_GET['Stat'];
    $query .= "AND `Stat` LIKE '%$Stat%'";
}

if(isset($_GET['DCLO'])){
    $Channel = $_GET['DCLO'];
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
