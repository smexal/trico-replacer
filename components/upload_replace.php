<?php

require_once('replacer.php');
require_once('write_file.php');

function upload_replace() {
    ?>
    <div class="results">
    <?php
    if(array_key_exists('_trico_file', $_FILES) && $_FILES['_trico_file']['tmp_name']) {
        $handle = fopen($_FILES['_trico_file']['tmp_name'], "r");
        if ($handle) {
            $lines = [];
            while (($line = fgets($handle)) !== false) {
                $lines[] = trico_replacer($line);
            }
            fclose($handle);

            $filename = write_file($lines);
            ?>
            <meta http-equiv="refresh" content="0; url=download.php?filename=<?php echo $filename ?>" />
            <?php
        }
    }
    ?>
    </div>
    <?php
}

?>