<?php

function trico_replacer($line) {
    //echo $line.'<br />';

    // find Y
    $matches = [];
    preg_match('/^.+(Y)([-]{0,1}[0-9][\.]{0,1}[0-9]+)(.*)$/', $line, $matches);
    if(count($matches) > 0) {
        $original = $matches[1].$matches[2];
        $new = $matches[1].($matches[2]*-1 *2);
        echo 'FROM '.$original.' => '.$new.'<br />';
        $line = str_replace($original, $new, $line);
    }
    
    // find Z
    preg_match('/^.+(Z)([-]{0,1}[0-9][\.]{0,1}[0-9]+)(.*)$/', $line, $matches);
    if(count($matches) > 0) {
        $original = $matches[1].$matches[2];
        $new = $matches[1].($matches[2]*-1);
        echo 'FROM '.$original.' => '.$new.'<br />';
        $line = str_replace($original, $new, $line);
    }

    return $line;
}

?>