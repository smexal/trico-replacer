<?php

function write_file($lines) {
    $filename = "CONVERTER_RESULT_".microtime(true).".MIN";
    $file = fopen("results/".$filename, "a");
    foreach ($lines as $line) {
        fwrite($file,$line);
    }
    fclose($file);
    return $filename;
}

?>