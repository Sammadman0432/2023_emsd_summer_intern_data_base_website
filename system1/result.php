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

if(isset($_GET['search']))
{
$filtervalues = $_GET['search'];
$query = "SELECT * FROM `cases` WHERE `Subject` LIKE '%$filtervalues%' 
OR `Customer` LIKE '%$filtervalues%' 
OR `NOSS` LIKE '%$filtervalues%' 
OR `Channel` LIKE '%$filtervalues%' 
OR `DIV` LIKE '%$filtervalues%' 
OR `CLO` LIKE '%$filtervalues%'  
OR `DCLO` LIKE '%$filtervalues%' 
OR `SO` LIKE '%$filtervalues%' 
OR `OU` LIKE '%$filtervalues%' 
OR `Case_status` LIKE '%$filtervalues%' 
OR `security` LIKE '%$filtervalues%' 
OR `Created_date` LIKE '%$filtervalues%' 
OR `Last_change` LIKE '%$filtervalues%' 
OR `Remarks` LIKE '%$filtervalues%' ";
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
}
?>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>


</table>


</body>
