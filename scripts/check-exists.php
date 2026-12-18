<?php
require_once( "../db.inc.php" );
/*
UploadiFive
Copyright (c) 2012 Reactive Apps, Ronnie Garcia
*/

// Define a destination
$validDir=array('pictures','drawings','images');
foreach($config->ParameterArray as $option => $value){
	if(preg_match('/path$/',$option)){
		array_push($validDir,$value);
	}
}
$targetFolder=(isset($_POST['dir']) && in_array($_POST['dir'], $validDir))?$_POST['dir']:'';
$targetFile = basename(str_replace(array(' ', "\0"), array('_', ''), isset($_POST['filename']) ? $_POST['filename'] : ''));
if ($targetFile === '') { echo 0; exit; }

if (file_exists('..'.DIRECTORY_SEPARATOR.$targetFolder.DIRECTORY_SEPARATOR.$targetFile)) {
	echo 1;
} else {
	echo 0;
}
?>
