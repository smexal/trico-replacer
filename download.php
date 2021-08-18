<?php

$file_url = $_GET['filename'];
header('Content-Type: application/octet-stream');
header("Content-disposition: attachment; filename=\"" . basename($file_url) . "\""); 
readfile("results/".$file_url);

?>