<?php
var_dump($_POST); die;
$name 			= $_POST['name'];
$university 	= $_POST['university'];
$level 			= $_POST['level'];
$date_diplom 	= $_POST['date_diplom'];
$number_diplom 	= $_POST['number_diplom'];
$paid 			= $_POST['paid'];
$group 			= $_POST['group'];
$discipline 	= $_POST['discipline'];
$today 			= date("F j, Y, g:i a");

$file = 'sample.csv';
$tofile = "'$name';семестр;'$level';'$date_diplom' '$number_diplom';'$university';'$paid';статус;примечание;'$group';'$discipline';'$today'\n";
$bom = "\xEF\xBB\xBF";
@file_put_contents($file, $bom . $tofile . file_get_contents($file));
header('Location: index.php');