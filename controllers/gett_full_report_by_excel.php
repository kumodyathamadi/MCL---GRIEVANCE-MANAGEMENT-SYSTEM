<?php
error_reporting(E_ALL ^ E_NOTICE);
require_once 'parsecsv.lib.php';
require_once ('system_db.php');
$dataAccess = new system_db();
$csv = new parseCSV();

$id = $_GET['id'];


$ret= $dataAccess->gett_simple_report($id);
$array=$ret[dt];
$cols=$ret[cols];
$csv->data[]=$cols;
foreach ($array as $a)
{
    $csv->data[]=$a;
}
$csv->output('Employee Grievance Info.csv');
?>


