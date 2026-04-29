<?php
$pdo = require_once "config.php";
$K="SELECT * FROM `cases` WHERE `caseid`=:caseid ;";
$stmt = $pdo->prepare($K);
$stmt->bindParam(':caseid',$_SESSION["caseid"]);
$stmt->execute();
$stmt->bindColumn('id', $id);
$stmt->bindColumn('Subject', $subject);
$stmt->bindColumn('Customer', $customer);
$stmt->bindColumn('NOSS', $noss);
$stmt->bindColumn('Channel', $channel);
$stmt->bindColumn('CLO', $clo);
$stmt->bindColumn('DCLO', $dclo);
$stmt->bindColumn('SO', $so);
$stmt->bindColumn('Case_status', $case_status);
$stmt->bindColumn('Remarks', $remarks);
$stmt->bindColumn('timeid', $timeid);
$stmt->bindColumn('DIVI', $divi);
$stmt = null;
$pdo = null;
?>